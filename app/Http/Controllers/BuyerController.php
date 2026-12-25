<?php

namespace App\Http\Controllers;

use App\Services\SiteConfigService;
use Illuminate\Http\Request;

class BuyerController extends Controller
{
    /**
     * Resolve active buyer identity (registered account session or verified lookup session).
     */
    public static function resolveActiveBuyer(Request $request): ?array
    {
        $buyerEmail = $request->session()->get('buyer_email');
        if (is_string($buyerEmail) && $buyerEmail !== '') {
            $buyer = SiteConfigService::findBuyerByEmail($buyerEmail);
            if ($buyer) {
                $buyer['is_registered_account'] = true;
                return $buyer;
            }
            $request->session()->forget('buyer_email');
        }

        $verified = $request->session()->get('buyer_verified_contact');
        if (is_array($verified) && (!empty($verified['email']) || !empty($verified['phone']))) {
            return [
                'is_registered_account' => false,
                'first_name' => $verified['first_name'] ?? 'Valued Customer',
                'last_name' => $verified['last_name'] ?? '',
                'email' => $verified['email'] ?? '',
                'phone' => $verified['phone'] ?? '',
                'address' => $verified['address'] ?? '',
                'city' => $verified['city'] ?? '',
                'state' => $verified['state'] ?? '',
                'pincode' => $verified['pincode'] ?? '',
            ];
        }

        return null;
    }

    /**
     * Buyer Account & Order / Warranty History Dashboard
     */
    public function index(Request $request)
    {
        $buyer = self::resolveActiveBuyer($request);
        $orders = [];
        $warranties = [];
        $allWarranties = [];
        $stats = [
            'total_orders' => 0,
            'delivered_orders' => 0,
            'active_warranties' => 0,
            'total_spent' => 0,
        ];

        $statusFilter = trim((string) $request->query('status', ''));
        $searchQuery = trim((string) $request->query('q', ''));
        $activeTab = $request->query('tab', 'orders');
        if (!in_array($activeTab, ['orders', 'warranties', 'profile'], true)) {
            $activeTab = 'orders';
        }

        if ($buyer) {
            $allOrders = SiteConfigService::getOrdersForBuyer($buyer['email'] ?? null, $buyer['phone'] ?? null);
            $allWarranties = SiteConfigService::getWarrantiesForBuyer($buyer['email'] ?? null, $buyer['phone'] ?? null);

            $stats['total_orders'] = count($allOrders);
            $stats['delivered_orders'] = count(array_filter($allOrders, fn ($o) => strtolower((string) ($o['status'] ?? '')) === 'delivered'));
            $stats['active_warranties'] = count($allWarranties);
            $stats['total_spent'] = array_sum(array_map(fn ($o) => (float) ($o['total'] ?? 0), $allOrders));

            // Backfill customer profile snippet if guest lookup had minimal details
            if (empty($buyer['first_name']) || $buyer['first_name'] === 'Valued Customer') {
                if (!empty($allOrders[0]['customer'])) {
                    $c = $allOrders[0]['customer'];
                    $buyer['first_name'] = $c['first_name'] ?? $buyer['first_name'];
                    $buyer['last_name'] = $c['last_name'] ?? '';
                    $buyer['address'] = $c['address'] ?? '';
                    $buyer['city'] = $c['city'] ?? '';
                    $buyer['state'] = $c['state'] ?? '';
                    $buyer['pincode'] = $c['pincode'] ?? '';
                    $buyer['phone'] = $buyer['phone'] ?: ($c['phone'] ?? '');
                } elseif (!empty($allWarranties[0]['customer_name'])) {
                    $buyer['first_name'] = $allWarranties[0]['customer_name'];
                }
            }

            $orders = $allOrders;
            if ($statusFilter !== '') {
                $orders = array_values(array_filter($orders, fn ($o) => strtolower((string) ($o['status'] ?? 'pending')) === strtolower($statusFilter)));
            }
            if ($searchQuery !== '') {
                $qLower = strtolower($searchQuery);
                $orders = array_values(array_filter($orders, function ($o) use ($qLower) {
                    if (str_contains(strtolower((string) ($o['order_number'] ?? '')), $qLower)) {
                        return true;
                    }
                    foreach (($o['items'] ?? []) as $item) {
                        if (str_contains(strtolower((string) ($item['name'] ?? '')), $qLower)) {
                            return true;
                        }
                    }
                    return false;
                }));
            }

            $warranties = $allWarranties;
            if ($searchQuery !== '' && $activeTab === 'warranties') {
                $qLower = strtolower($searchQuery);
                $warranties = array_values(array_filter($warranties, function ($w) use ($qLower) {
                    return str_contains(strtolower((string) ($w['serial_number'] ?? '')), $qLower)
                        || str_contains(strtolower((string) ($w['product_name'] ?? '')), $qLower)
                        || str_contains(strtolower((string) ($w['order_id'] ?? '')), $qLower);
                }));
            }
        }

        // Map order_id -> list of warranty certs for prefix-aware item matching
        $warrantiesByOrder = [];
        foreach ($allWarranties as $w) {
            $oid = strtoupper(trim((string) ($w['order_id'] ?? '')));
            if ($oid !== '') {
                $warrantiesByOrder[$oid][] = $w;
            }
        }

        return view('buyer.account', compact('buyer', 'orders', 'warranties', 'stats', 'activeTab', 'statusFilter', 'searchQuery', 'warrantiesByOrder'));
    }

    /**
     * Sign in with registered Buyer Email + Password
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|max:120',
            'password' => 'required|string|min:4|max:100',
        ]);

        $buyer = SiteConfigService::verifyBuyerPassword($data['email'], $data['password']);
        if (!$buyer) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['login' => 'Invalid email or password. If you checked out as a guest, use Quick Order Lookup or Create Account.']);
        }

        $request->session()->forget('buyer_verified_contact');
        $request->session()->put('buyer_email', $buyer['email']);

        return redirect()->route('buyer.account')->with('success', 'Welcome back, ' . ($buyer['first_name'] ?: 'Customer') . '!');
    }

    /**
     * Register a Buyer Account (also links all prior orders & warranties with same email/phone)
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'nullable|string|max:50',
            'email' => 'required|email|max:120',
            'phone' => 'required|string|max:30',
            'address' => 'nullable|string|max:250',
            'city' => 'nullable|string|max:80',
            'state' => 'nullable|string|max:80',
            'pincode' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|max:100|confirmed',
        ]);

        if (SiteConfigService::findBuyerByEmail($data['email'])) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['register' => 'An account with this email already exists. Please sign in instead.']);
        }

        // Auto-carry forward most recent shipping address if none provided on register
        if (empty($data['address'])) {
            $pastOrders = SiteConfigService::getOrdersForBuyer($data['email'], $data['phone']);
            if (!empty($pastOrders[0]['customer'])) {
                $c = $pastOrders[0]['customer'];
                $data['address'] = $c['address'] ?? '';
                $data['city'] = $c['city'] ?? '';
                $data['state'] = $c['state'] ?? '';
                $data['pincode'] = $c['pincode'] ?? '';
            }
        }

        $buyer = SiteConfigService::saveBuyerAccount($data);
        $request->session()->forget('buyer_verified_contact');
        $request->session()->put('buyer_email', $buyer['email']);

        return redirect()->route('buyer.account')->with('success', 'Buyer account created! All orders and warranties matching your email/phone are linked below.');
    }

    /**
     * Quick Passwordless Lookup (Email + Phone or Order ID)
     */
    public function lookup(Request $request)
    {
        $data = $request->validate([
            'lookup_email' => 'required|email|max:120',
            'lookup_secret' => 'required|string|max:80',
        ], [
            'lookup_email.required' => 'Please enter the email used during checkout or warranty registration.',
            'lookup_secret.required' => 'Please enter your Phone Number or Order ID (e.g. BRIGHT-XXXXXX).',
        ]);

        $email = strtolower(trim($data['lookup_email']));
        $secret = trim($data['lookup_secret']);
        $secretNormPhone = SiteConfigService::normalizePhoneDigits($secret);
        $secretUpper = strtoupper($secret);

        $ordersByEmail = SiteConfigService::getOrdersForBuyer($email, null);
        $warrantiesByEmail = SiteConfigService::getWarrantiesForBuyer($email, null);

        $verified = false;
        $matchedPhone = '';

        foreach ($ordersByEmail as $order) {
            $orderNo = strtoupper(trim((string) ($order['order_number'] ?? '')));
            $oPhone = SiteConfigService::normalizePhoneDigits($order['customer']['phone'] ?? '');
            if ($orderNo === $secretUpper || ($secretNormPhone !== '' && strlen($secretNormPhone) >= 7 && $oPhone === $secretNormPhone)) {
                $verified = true;
                $matchedPhone = (string) ($order['customer']['phone'] ?? '');
                break;
            }
        }

        if (!$verified) {
            foreach ($warrantiesByEmail as $w) {
                $wOrder = strtoupper(trim((string) ($w['order_id'] ?? '')));
                $wSerial = strtoupper(trim((string) ($w['serial_number'] ?? '')));
                $wPhone = SiteConfigService::normalizePhoneDigits($w['phone'] ?? '');
                if ($wOrder === $secretUpper || $wSerial === $secretUpper || ($secretNormPhone !== '' && strlen($secretNormPhone) >= 7 && $wPhone === $secretNormPhone)) {
                    $verified = true;
                    $matchedPhone = (string) ($w['phone'] ?? '');
                    break;
                }
            }
        }

        if (!$verified) {
            $buyerRec = SiteConfigService::findBuyerByEmail($email);
            if ($buyerRec && $secretNormPhone !== '' && strlen($secretNormPhone) >= 7 && SiteConfigService::normalizePhoneDigits($buyerRec['phone'] ?? '') === $secretNormPhone) {
                $verified = true;
                $matchedPhone = (string) ($buyerRec['phone'] ?? '');
            }
        }

        if (!$verified) {
            return back()
                ->withInput($request->only('lookup_email'))
                ->withErrors(['lookup' => 'No order or warranty record matched that Email and Phone/Order ID combination. Please double-check your details.']);
        }

        $request->session()->put('buyer_verified_contact', [
            'email' => $email,
            'phone' => $matchedPhone !== '' ? $matchedPhone : (strlen($secretNormPhone) >= 7 ? $secret : ''),
        ]);

        return redirect()->route('buyer.account')->with('success', 'Verified! Showing all orders and warranties linked to ' . $email . '.');
    }

    /**
     * Update Logged-In Buyer Profile & Default Shipping Address
     */
    public function updateProfile(Request $request)
    {
        $buyerEmail = $request->session()->get('buyer_email');
        if (!$buyerEmail || !SiteConfigService::findBuyerByEmail($buyerEmail)) {
            return redirect()->route('buyer.account')->withErrors(['profile' => 'Please sign in with a Buyer Account to save profile preferences.']);
        }

        $data = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'nullable|string|max:50',
            'phone' => 'required|string|max:30',
            'address' => 'nullable|string|max:250',
            'city' => 'nullable|string|max:80',
            'state' => 'nullable|string|max:80',
            'pincode' => 'nullable|string|max:20',
            'new_password' => 'nullable|string|min:6|max:100|confirmed',
        ]);

        $savePayload = array_merge($data, ['email' => $buyerEmail]);
        if (!empty($data['new_password'])) {
            $savePayload['password'] = $data['new_password'];
        }
        unset($savePayload['new_password'], $savePayload['new_password_confirmation']);

        SiteConfigService::saveBuyerAccount($savePayload);

        return redirect()->route('buyer.account', ['tab' => 'profile'])->with('success', 'Profile & default shipping address updated!');
    }

    /**
     * One-Click Warranty Registration directly from a Buyer's Past Order Item
     */
    public function activateOrderWarranty(Request $request, string $orderNumber)
    {
        $buyer = self::resolveActiveBuyer($request);
        if (!$buyer) {
            return redirect()->route('buyer.account');
        }

        $order = SiteConfigService::findOrder($orderNumber);
        if (!$order || !SiteConfigService::doesOrderBelongToBuyer($order, $buyer['email'] ?? null, $buyer['phone'] ?? null)) {
            abort(403, 'You do not have access to register warranty for this order.');
        }

        $data = $request->validate([
            'product_name' => 'required|string|max:200',
        ]);

        // Prevent duplicate certificate for exact same order_id + product_name
        $existing = array_values(array_filter(SiteConfigService::getWarrantiesForBuyer($buyer['email'] ?? null, $buyer['phone'] ?? null), function ($w) use ($orderNumber, $data) {
            return strtoupper(trim((string) ($w['order_id'] ?? ''))) === strtoupper($orderNumber)
                && strtolower(trim((string) ($w['product_name'] ?? ''))) === strtolower(trim($data['product_name']));
        }));

        if (!empty($existing)) {
            return redirect()->route('buyer.account', ['tab' => 'warranties'])->with('success', 'Warranty certificate ' . $existing[0]['serial_number'] . ' is already active for this item.');
        }

        $settings = SiteConfigService::getSettings();
        $years = max(1, (int) ($settings['warranty_years'] ?? 5));
        $purchaseTs = strtotime((string) ($order['created_at'] ?? 'now')) ?: time();
        $customerEmail = trim((string) ($order['customer']['email'] ?? ($buyer['email'] ?? '')));
        $customerName = trim(((string) ($order['customer']['first_name'] ?? ($buyer['first_name'] ?? 'Customer'))) . ' ' . ((string) ($order['customer']['last_name'] ?? ($buyer['last_name'] ?? ''))));

        $certificate = [
            'serial_number' => 'BRIGHT-' . strtoupper(substr(md5($orderNumber . $data['product_name'] . $customerEmail . time()), 0, 8)),
            'customer_name' => $customerName !== '' ? $customerName : 'Registered Owner',
            'email' => $customerEmail,
            'phone' => trim((string) ($order['customer']['phone'] ?? ($buyer['phone'] ?? ''))),
            'product_name' => trim($data['product_name']),
            'purchase_date' => date('d M Y', $purchaseTs),
            'valid_until' => date('d M Y', strtotime("+{$years} years", $purchaseTs)),
            'order_id' => $orderNumber,
            'warranty_period' => $years . ' Years',
            'issued_at' => date('d M Y'),
            'foundry_signature' => 'Quality Assurance Officer, Bright Home Appliances',
        ];

        SiteConfigService::saveWarranty($certificate);

        return redirect()->route('buyer.account', ['tab' => 'warranties'])
            ->with('success', 'Warranty activated! Certificate Serial: ' . $certificate['serial_number']);
    }

    /**
     * 1-Click Reorder / Buy Again from Order History
     */
    public function reorderOrder(Request $request, string $orderNumber)
    {
        $buyer = self::resolveActiveBuyer($request);
        if (!$buyer) {
            return redirect()->route('buyer.account');
        }

        $order = SiteConfigService::findOrder($orderNumber);
        if (!$order || !SiteConfigService::doesOrderBelongToBuyer($order, $buyer['email'] ?? null, $buyer['phone'] ?? null)) {
            abort(403, 'You do not have access to reorder this order.');
        }

        $products = CookwareController::getProducts();
        $addedCount = 0;

        foreach (($order['items'] ?? []) as $item) {
            $itemId = (int) ($item['id'] ?? 0);
            $itemName = strtolower(trim((string) ($item['name'] ?? '')));
            $matchedProduct = null;

            if ($itemId > 0) {
                $matchedProduct = collect($products)->firstWhere('id', $itemId);
            }
            if (!$matchedProduct && $itemName !== '') {
                $matchedProduct = collect($products)->first(fn ($p) => strtolower(trim((string) ($p['name'] ?? ''))) === $itemName);
            }

            if ($matchedProduct) {
                $qty = max(1, (int) ($item['quantity'] ?? $item['qty'] ?? 1));
                CartController::addProductToCart(
                    $request,
                    $matchedProduct,
                    (string) ($item['variant_id'] ?? ''),
                    (string) ($item['size'] ?? ''),
                    $qty
                );
                $addedCount++;
            }
        }

        if ($addedCount === 0) {
            return redirect()->route('catalog')->with('success', 'Those older items are currently unavailable — browse our latest catalog below.');
        }

        return redirect()->route('cart.index')->with('success', "Added {$addedCount} item(s) from Order #{$orderNumber} back to your bag!");
    }

    /**
     * Self-Serve Cancel Order (only before Shipped/Delivered/Cancelled)
     */
    public function cancelOrder(Request $request, string $orderNumber)
    {
        $buyer = self::resolveActiveBuyer($request);
        if (!$buyer) {
            return redirect()->route('buyer.account');
        }

        $order = SiteConfigService::findOrder($orderNumber);
        if (!$order || !SiteConfigService::doesOrderBelongToBuyer($order, $buyer['email'] ?? null, $buyer['phone'] ?? null)) {
            abort(403, 'You do not have access to cancel this order.');
        }

        $currentStatus = strtolower((string) ($order['status'] ?? 'pending'));
        if (!in_array($currentStatus, ['pending', 'confirmed', 'processing'], true)) {
            return redirect()->route('buyer.account')->withErrors(['order' => "Order #{$orderNumber} cannot be cancelled because its status is already " . strtoupper($currentStatus) . '.']);
        }

        SiteConfigService::updateOrderStatus($orderNumber, 'cancelled');

        return redirect()->route('buyer.account')->with('success', "Order #{$orderNumber} has been cancelled.");
    }

    /**
     * Sign out of Buyer Panel (leaves Admin session & Cart untouched)
     */
    public function logout(Request $request)
    {
        $request->session()->forget(['buyer_email', 'buyer_verified_contact']);
        return redirect()->route('buyer.account')->with('success', 'You have been signed out of the Buyer Portal.');
    }
}
