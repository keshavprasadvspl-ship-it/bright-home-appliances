<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SiteConfigService;

class CookwareController extends Controller
{
    /**
     * Product catalog definition (dynamically sourced from SiteConfigService)
     */
    public static function getProducts()
    {
        return SiteConfigService::getProducts();
    }

    /**
     * Homepage
     */
    public function index()
    {
        $defaultHomeProduct = SiteConfigService::getDefaultHomeProduct();
        $defaultModelKey = $defaultHomeProduct['model_key'] ?? 'frypan';
        $homeProducts = SiteConfigService::filterAndSearchProducts(['home_only' => true]);

        // Place the default home screen product first in the showcase grid
        if ($defaultHomeProduct) {
            $homeProducts = array_values(array_merge(
                [$defaultHomeProduct],
                array_filter($homeProducts, fn($p) => ($p['id'] ?? null) !== ($defaultHomeProduct['id'] ?? null))
            ));
        }

        $heroProduct = $defaultHomeProduct ?? ($homeProducts[0] ?? null);
        $triplyProduct = $homeProducts[1] ?? ($homeProducts[0] ?? null);

        $nonStickProducts = SiteConfigService::filterAndSearchProducts(['category' => 'non-stick', 'home_only' => true]);
        $hardAnodisedProducts = SiteConfigService::filterAndSearchProducts(['category' => 'hard-anodised', 'home_only' => true]);
        $triPlyProducts = SiteConfigService::filterAndSearchProducts(['category' => 'tri-ply', 'home_only' => true]);

        return view('home', [
            'products' => $homeProducts,
            'heroProduct' => $heroProduct,
            'triplyProduct' => $triplyProduct,
            'defaultHomeProduct' => $defaultHomeProduct,
            'defaultModelKey' => $defaultModelKey,
            'nonStickProducts' => $nonStickProducts,
            'hardAnodisedProducts' => $hardAnodisedProducts,
            'triPlyProducts' => $triPlyProducts,
        ]);
    }

    /**
     * Catalog with Category Sidebar, Multi-Series Filtering, Global Search & Pagination
     */
    public function catalog(Request $request)
    {
        $allProducts = self::getProducts();
        $selectedCategory = trim((string) $request->query('category', 'all'));
        $selectedSubcategory = trim((string) $request->query('subcategory', 'all'));
        $selectedSeries = trim((string) $request->query('series', 'all'));
        $selectedProductType = trim((string) $request->query('product_type', 'all'));
        $selectedMaterial = trim((string) $request->query('material', 'all'));
        $inductionOnly = $request->boolean('induction', false);
        $searchQuery = trim((string) $request->query('q', $request->query('search', '')));
        $sortBy = trim((string) $request->query('sort', $searchQuery !== '' ? 'relevance' : 'featured'));

        // Legacy URL compatibility: ?category=induction-base maps to induction feature filter
        $legacyInductionRedirectNotice = false;
        if ($selectedCategory === 'induction-base') {
            $selectedCategory = 'all';
            $inductionOnly = true;
            $legacyInductionRedirectNotice = true;
        } elseif ($selectedCategory === 'sas-cookware') {
            $selectedCategory = 'tri-ply';
        } elseif ($selectedCategory === 'kadai-deep') {
            $selectedCategory = 'kadhai';
        }

        $filtered = SiteConfigService::filterAndSearchProducts([
            'category' => $selectedCategory,
            'subcategory' => $selectedSubcategory,
            'series' => $selectedSeries,
            'product_type' => $selectedProductType,
            'material' => $selectedMaterial,
            'induction' => $inductionOnly,
            'q' => $searchQuery,
            'sort' => $sortBy,
        ]);

        // Compute series & product-type facets for the active category (or entire catalog)
        $facetPool = SiteConfigService::filterAndSearchProducts([
            'category' => $selectedCategory,
            'subcategory' => $selectedSubcategory,
            'q' => $searchQuery,
        ]);

        $seriesCounts = [];
        $productTypeCounts = [];
        $inductionCount = 0;
        foreach ($facetPool as $item) {
            $s = $item['series'] ?? 'Classic Series';
            $seriesCounts[$s] = ($seriesCounts[$s] ?? 0) + 1;
            $pt = $item['product_type'] ?? 'Cookware';
            $productTypeCounts[$pt] = ($productTypeCounts[$pt] ?? 0) + 1;
            if (!empty($item['induction_compatible'])) {
                $inductionCount++;
            }
        }
        ksort($seriesCounts);
        ksort($productTypeCounts);

        // Group results by Series for multi-series clarity (especially in search & main category views)
        $groupedBySeries = [];
        foreach ($filtered as $item) {
            $s = $item['series'] ?? 'Classic Series';
            $groupedBySeries[$s][] = $item;
        }

        // Paginate cleanly (12 per page) while preserving query parameters
        $perPage = max(6, min(48, (int) $request->query('per_page', 12)));
        $currentPage = max(1, (int) $request->query('page', 1));
        $totalFiltered = count($filtered);
        $pagedItems = array_slice($filtered, ($currentPage - 1) * $perPage, $perPage);
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $pagedItems,
            $totalFiltered,
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('catalog', [
            'products' => $pagedItems,
            'paginator' => $paginator,
            'totalFiltered' => $totalFiltered,
            'groupedBySeries' => $groupedBySeries,
            'selectedCategory' => $selectedCategory,
            'selectedSubcategory' => $selectedSubcategory,
            'selectedSeries' => $selectedSeries,
            'selectedProductType' => $selectedProductType,
            'selectedMaterial' => $selectedMaterial,
            'inductionOnly' => $inductionOnly,
            'legacyInductionRedirectNotice' => $legacyInductionRedirectNotice,
            'searchQuery' => $searchQuery,
            'sortBy' => $sortBy,
            'seriesCounts' => $seriesCounts,
            'productTypeCounts' => $productTypeCounts,
            'inductionCount' => $inductionCount,
            'allProductsCount' => count($allProducts),
        ]);
    }

    /**
     * JSON Product Listing & Global Search API
     */
    public function apiProducts(Request $request)
    {
        $category = trim((string) $request->query('category', 'all'));
        $inductionOnly = $request->boolean('induction', false);
        if ($category === 'induction-base') {
            $category = 'all';
            $inductionOnly = true;
        } elseif ($category === 'sas-cookware') {
            $category = 'tri-ply';
        } elseif ($category === 'kadai-deep') {
            $category = 'kadhai';
        }

        $q = trim((string) $request->query('q', $request->query('search', '')));
        $subcategory = (string) $request->query('subcategory', 'all');
        $filtered = SiteConfigService::filterAndSearchProducts([
            'category' => $category,
            'subcategory' => $subcategory,
            'series' => $request->query('series', 'all'),
            'product_type' => $request->query('product_type', 'all'),
            'material' => $request->query('material', 'all'),
            'induction' => $inductionOnly,
            'q' => $q,
            'sort' => $request->query('sort', $q !== '' ? 'relevance' : 'featured'),
        ]);

        // Facet pool for the active category/search so all Series & Product Type options remain visible
        $facetPool = SiteConfigService::filterAndSearchProducts([
            'category' => $category,
            'subcategory' => $subcategory,
            'q' => $q,
        ]);

        $perPage = max(1, min(50, (int) $request->query('per_page', 12)));
        $page = max(1, (int) $request->query('page', 1));
        $total = count($filtered);
        $items = array_slice($filtered, ($page - 1) * $perPage, $perPage);

        $seriesCounts = [];
        $productTypeCounts = [];
        $inductionCount = 0;
        foreach ($facetPool as $item) {
            $s = $item['series'] ?? 'Classic Series';
            $seriesCounts[$s] = ($seriesCounts[$s] ?? 0) + 1;
            $pt = $item['product_type'] ?? 'Cookware';
            $productTypeCounts[$pt] = ($productTypeCounts[$pt] ?? 0) + 1;
            if (!empty($item['induction_compatible'])) {
                $inductionCount++;
            }
        }
        ksort($seriesCounts);
        ksort($productTypeCounts);

        $catName = 'All Cookware & Appliances';
        if ($category !== 'all' && $category !== '') {
            $catObj = collect(SiteConfigService::getCategories(false))->firstWhere('slug', $category);
            $catName = $catObj['name'] ?? ucwords(str_replace('-', ' ', $category));
        }

        return response()->json([
            'success' => true,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => max(1, (int) ceil($total / $perPage)),
            'category' => $category,
            'category_name' => $catName,
            'series_counts' => $seriesCounts,
            'product_type_counts' => $productTypeCounts,
            'induction_count' => $inductionCount,
            'products' => array_values($items),
        ]);
    }

    /**
     * JSON Single Product Detail & Variants API
     */
    public function apiProductShow($slug)
    {
        $product = SiteConfigService::findProduct($slug);
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Cookware not found'], 404);
        }

        return response()->json([
            'success' => true,
            'product' => $product,
        ]);
    }

    /**
     * Persist User UI Theme Preference (Day, Night, Bright, Light)
     */
    public function setTheme(Request $request)
    {
        $validated = $request->validate([
            'theme' => 'required|string|in:day,night,bright,light',
        ]);

        $theme = $validated['theme'];
        $request->session()->put('ui_theme', $theme);

        return response()->json([
            'success' => true,
            'theme' => $theme,
        ])->cookie('bright_theme', $theme, 60 * 24 * 365);
    }

    /**
     * Product Details
     */
    public function show(Request $request, $slug)
    {
        $products = self::getProducts();
        $product = collect($products)->firstWhere('slug', $slug);

        if (!$product) {
            abort(404, 'Cookware not found');
        }

        // Complementary products prioritizing same category or subcategory
        $related = array_values(array_filter($products, function ($p) use ($product) {
            return ($p['id'] ?? null) !== ($product['id'] ?? null)
                && (($p['category'] ?? '') === ($product['category'] ?? '') || ($p['subcategory'] ?? '') === ($product['subcategory'] ?? ''));
        }));
        if (count($related) < 3) {
            $fallback = array_values(array_filter($products, fn($p) => ($p['id'] ?? null) !== ($product['id'] ?? null)));
            foreach ($fallback as $fb) {
                if (!collect($related)->contains('id', $fb['id'])) {
                    $related[] = $fb;
                }
                if (count($related) >= 6) {
                    break;
                }
            }
        }
        $related = array_slice($related, 0, 6);

        // Other products of similar type across different series for comparison
        $seriesAlternatives = array_values(array_filter($products, function ($p) use ($product) {
            return ($p['id'] ?? null) !== ($product['id'] ?? null)
                && ($p['subcategory'] ?? '') === ($product['subcategory'] ?? '')
                && ($p['series'] ?? '') !== ($product['series'] ?? '');
        }));

        // Verified-Buyer-Only Reviews & Purchase Eligibility
        $buyer = BuyerController::resolveActiveBuyer($request);
        $verifiedPurchaseOrder = $buyer
            ? SiteConfigService::findVerifiedPurchaseOrderForProduct($product, $buyer['email'] ?? null, $buyer['phone'] ?? null)
            : null;
        $verifiedReviews = SiteConfigService::getReviews((int) $product['id']);
        $ratingSummary = SiteConfigService::getProductRatingSummary((int) $product['id']);

        return view('product', compact('product', 'related', 'seriesAlternatives', 'buyer', 'verifiedPurchaseOrder', 'verifiedReviews', 'ratingSummary'));
    }

    /**
     * Submit Verified-Buyer-Only Product Rating & Review
     */
    public function submitReview(Request $request, $slug)
    {
        $product = SiteConfigService::findProduct($slug);
        if (!$product) {
            abort(404, 'Cookware not found');
        }

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:120',
            'comment' => 'required|string|min:5|max:1000',
            'reviewer_email' => 'nullable|email|max:120',
            'order_number' => 'nullable|string|max:60',
        ]);

        $buyer = BuyerController::resolveActiveBuyer($request);
        $email = $buyer['email'] ?? ($data['reviewer_email'] ?? null);
        $phone = $buyer['phone'] ?? null;
        $orderNo = $data['order_number'] ?? null;

        $verifiedOrder = SiteConfigService::findVerifiedPurchaseOrderForProduct($product, $email, $phone, $orderNo);

        if (!$verifiedOrder) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Only verified buyers who purchased this product can submit a rating and review.',
                ], 403);
            }

            return redirect()->to(route('product.show', $product['slug']) . '#verified-reviews')
                ->withInput()
                ->withErrors(['review' => 'Only verified buyers who purchased "' . $product['name'] . '" can submit a rating and review. Please enter a valid Order ID & Email from your purchase or sign in to My Account.']);
        }

        // Persist buyer verified contact if verified inline via Order ID + Email
        if (!$buyer && !empty($data['reviewer_email'])) {
            $request->session()->put('buyer_verified_contact', [
                'email' => strtolower(trim($data['reviewer_email'])),
                'phone' => (string) ($verifiedOrder['customer']['phone'] ?? ''),
            ]);
        }

        $reviewerName = trim(((string) ($verifiedOrder['customer']['first_name'] ?? 'Verified')) . ' ' . substr((string) ($verifiedOrder['customer']['last_name'] ?? ''), 0, 1));
        if ($reviewerName === '') {
            $reviewerName = 'Verified Buyer';
        } elseif (!empty($verifiedOrder['customer']['last_name'])) {
            $reviewerName .= '.';
        }

        SiteConfigService::saveVerifiedReview([
            'product_id' => (int) $product['id'],
            'product_slug' => $product['slug'],
            'product_name' => $product['name'],
            'order_number' => $verifiedOrder['order_number'],
            'reviewer_name' => $reviewerName,
            'reviewer_city' => trim((string) ($verifiedOrder['customer']['city'] ?? '')),
            'reviewer_email' => strtolower(trim((string) ($verifiedOrder['customer']['email'] ?? $email))),
            'rating' => (int) $data['rating'],
            'title' => trim((string) ($data['title'] ?? '')),
            'comment' => trim((string) $data['comment']),
            'verified_purchase' => true,
        ]);

        return redirect()->to(route('product.show', $product['slug']) . '#verified-reviews')
            ->with('success', 'Thank you! Your verified buyer review has been published.');
    }

    /**
     * Human-Readable Site Map Page
     */
    public function sitemapHtml()
    {
        $products = self::getProducts();
        $categories = SiteConfigService::getCategories(true);
        $seriesList = SiteConfigService::getSeries();

        return view('pages.sitemap', compact('products', 'categories', 'seriesList'));
    }

    /**
     * Artisan Story
     */
    public function story()
    {
        return view('story');
    }

    /**
     * Seasoning Guide
     */
    public function seasoning()
    {
        return view('seasoning');
    }

    /**
     * Heirloom Recipes & Masterclass
     */
    public function recipes()
    {
        $recipes = SiteConfigService::getRecipes();

        return view('recipes', compact('recipes'));
    }

    /**
     * Warranty Registration & Certificate of Authenticity
     */
    public function warranty(Request $request)
    {
        $registered = false;
        $certificate = null;
        $products = self::getProducts();
        $buyer = BuyerController::resolveActiveBuyer($request);

        // Allow Buyer Portal / recent registrant to view/print an existing warranty certificate by serial
        $serialQuery = trim((string) $request->query('serial', ''));
        if ($serialQuery !== '' && $request->isMethod('get')) {
            $foundCert = SiteConfigService::findWarrantyBySerial($serialQuery);
            $lastSerial = $request->session()->get('last_warranty_serial');
            if ($foundCert && (
                ($lastSerial && strtoupper($lastSerial) === strtoupper($serialQuery))
                || \Illuminate\Support\Facades\Auth::check()
                || ($buyer && SiteConfigService::doesWarrantyBelongToBuyer($foundCert, $buyer['email'] ?? null, $buyer['phone'] ?? null))
            )) {
                $registered = true;
                $certificate = $foundCert;
            }
        }

        if ($request->isMethod('post')) {
            $data = $request->validate([
                'customer_name' => 'required|string|max:100',
                'email' => 'required|email|max:120',
                'phone' => 'required|string|max:30',
                'product_name' => 'required|string|max:200',
                'purchase_date' => 'required|date',
                'order_id' => 'required|string|max:80',
            ]);

            $purchaseTs = strtotime($data['purchase_date']) ?: time();
            $settings = SiteConfigService::getSettings();
            $years = max(1, (int) ($settings['warranty_years'] ?? 5));

            $registered = true;
            $certificate = [
                'serial_number' => 'BRIGHT-' . strtoupper(substr(md5($data['order_id'] . $data['email'] . time()), 0, 8)),
                'customer_name' => trim($data['customer_name']),
                'email' => trim($data['email']),
                'phone' => trim($data['phone']),
                'product_name' => trim($data['product_name']),
                'purchase_date' => date('d M Y', $purchaseTs),
                'valid_until' => date('d M Y', strtotime("+{$years} years", $purchaseTs)),
                'order_id' => trim($data['order_id']),
                'warranty_period' => $years . ' Years',
                'issued_at' => date('d M Y'),
                'foundry_signature' => 'Quality Assurance Officer, Bright Home Appliances',
            ];
            SiteConfigService::saveWarranty($certificate);
            $request->session()->put('last_warranty_serial', $certificate['serial_number']);
        }

        return view('warranty', compact('registered', 'certificate', 'products', 'buyer'));
    }

    /**
     * Checkout Page
     */
    public function checkout(Request $request)
    {
        $cart = CartController::syncSessionCart($request);
        if (empty($cart['items'])) {
            return redirect()->route('cart.index');
        }

        $gateways = SiteConfigService::getEnabledPaymentGateways();
        $buyer = BuyerController::resolveActiveBuyer($request);

        return view('checkout', compact('cart', 'gateways', 'buyer'));
    }

    /**
     * Process Checkout -> Route to Payment Gateway or Direct COD Confirmation
     */
    public function processCheckout(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'pincode' => 'required|string',
            'payment_gateway' => 'nullable|string',
            'payment_method' => 'nullable|string',
        ]);

        $cart = CartController::syncSessionCart($request);
        if (empty($cart['items'])) {
            return redirect()->route('cart.index');
        }

        $gatewayKey = trim((string) ($data['payment_gateway'] ?? ''));
        $gateway = $gatewayKey !== '' ? SiteConfigService::findPaymentGateway($gatewayKey) : null;

        if (!$gateway) {
            $methodLabel = (string) ($data['payment_method'] ?? '');
            if (stripos($methodLabel, 'COD') !== false || stripos($methodLabel, 'Cash') !== false) {
                $gateway = SiteConfigService::findPaymentGateway('cod');
            } elseif (stripos($methodLabel, 'PhonePe') !== false || stripos($methodLabel, 'UPI') !== false) {
                $gateway = SiteConfigService::findPaymentGateway('phonepe');
            }
        }

        $gatewayKey = $gateway['key'] ?? 'phonepe';
        $paymentLabel = $gateway['label'] ?? ($data['payment_method'] ?: 'PhonePe (UPI, Wallets, Cards)');
        $codFee = ($gatewayKey === 'cod') ? (float) ($gateway['fields']['extra_fee'] ?? 0) : 0;

        $orderNumber = 'BRIGHT-' . strtoupper(substr(uniqid(), 7, 6));
        $order = [
            'order_number' => $orderNumber,
            'customer' => $data,
            'items' => $cart['items'],
            'subtotal' => $cart['subtotal'],
            'discount' => $cart['discount'] ?? 0,
            'gst_mode' => $cart['gst_mode'] ?? 'inclusive',
            'taxable_amount' => $cart['taxable_amount'] ?? $cart['subtotal'],
            'gst_total' => $cart['gst_total'] ?? 0,
            'gst_breakdown' => $cart['gst_breakdown'] ?? [],
            'shipping' => ($cart['shipping'] ?? 0) + $codFee,
            'total' => ($cart['total'] ?? 0) + $codFee,
            'date' => date('d M Y, h:i A'),
            'estimated_delivery' => date('d M Y', strtotime('+3 days')),
            'payment_gateway' => $gatewayKey,
            'payment_method' => $paymentLabel,
            'payment_mode' => $gateway['mode'] ?? 'dummy',
            'payment_status' => 'pending',
            'transaction_id' => null,
            'failure_reason' => null,
            'status' => 'pending',
        ];

        // Online gateways route to interactive PhonePe / Gateway Simulator first
        if ($gateway && !empty($gateway['is_online'])) {
            $request->session()->put('pending_payment_order', $order);
            return redirect()->route('payment.gateway');
        }

        // Offline / Cash on Delivery completes directly
        $order['payment_status'] = 'cod_pending';
        SiteConfigService::saveOrder($order);
        $request->session()->forget('cart');
        $request->session()->put('last_order', $order);
        if (!$request->session()->has('buyer_email')) {
            $request->session()->put('buyer_verified_contact', [
                'email' => strtolower(trim((string) ($data['email'] ?? ''))),
                'phone' => trim((string) ($data['phone'] ?? '')),
            ]);
        }

        return redirect()->route('order.confirmation', ['status' => 'success']);
    }

    /**
     * Interactive Payment Gateway Simulator (PhonePe Dummy / Configured Gateway)
     */
    public function paymentGateway(Request $request)
    {
        $order = $request->session()->get('pending_payment_order');
        if (!$order) {
            return redirect()->route('checkout')->with('error', 'No active checkout session found.');
        }

        $gateway = SiteConfigService::findPaymentGateway($order['payment_gateway'] ?? 'phonepe')
            ?? SiteConfigService::findPaymentGateway('phonepe');

        return view('payment-gateway', compact('order', 'gateway'));
    }

    /**
     * Complete Payment Callback (Success / Failed Simulation)
     */
    public function completePayment(Request $request)
    {
        $order = $request->session()->get('pending_payment_order');
        if (!$order) {
            return redirect()->route('checkout');
        }

        $outcome = $request->input('status') === 'failed' ? 'failed' : 'success';
        $gwPrefix = strtoupper(substr((string) ($order['payment_gateway'] ?? 'PAY'), 0, 3));

        if ($outcome === 'success') {
            $order['payment_status'] = 'paid';
            $order['status'] = 'confirmed';
            $order['transaction_id'] = $gwPrefix . date('YmdHis') . rand(100, 999);
            $order['failure_reason'] = null;

            SiteConfigService::saveOrder($order);
            $request->session()->forget('cart');
            $request->session()->forget('pending_payment_order');
            $request->session()->put('last_order', $order);
            if (!$request->session()->has('buyer_email')) {
                $request->session()->put('buyer_verified_contact', [
                    'email' => strtolower(trim((string) ($order['customer']['email'] ?? ''))),
                    'phone' => trim((string) ($order['customer']['phone'] ?? '')),
                ]);
            }

            return redirect()->route('order.confirmation', ['status' => 'success']);
        }

        // Failed payment keeps cart & pending_payment_order intact so user can retry immediately
        $order['payment_status'] = 'failed';
        $order['status'] = 'payment_failed';
        $order['transaction_id'] = $gwPrefix . '-FAIL-' . rand(1000, 9999);
        $order['failure_reason'] = trim((string) $request->input('failure_reason', 'Payment authorization declined or cancelled by user.'));

        $request->session()->put('last_order', $order);

        return redirect()->route('order.confirmation', ['status' => 'failed']);
    }

    /**
     * Order Confirmation / Animated Payment Result Screen
     */
    public function orderConfirmation(Request $request)
    {
        $order = $request->session()->get('last_order');
        if (!$order) {
            return redirect()->route('home');
        }

        $paymentOutcome = ($order['payment_status'] ?? 'paid') === 'failed' || $request->query('status') === 'failed'
            ? 'failed'
            : 'success';

        return view('order-confirmation', compact('order', 'paymentOutcome'));
    }

    /**
     * Standalone Print-Ready A4 GST Tax Invoice
     */
    public function orderInvoice(Request $request, ?string $orderNumber = null)
    {
        $sessionOrder = $request->session()->get('last_order');
        $order = null;

        if ($sessionOrder && ($orderNumber === null || ($sessionOrder['order_number'] ?? '') === $orderNumber)) {
            $order = $sessionOrder;
        } elseif ($orderNumber && \Illuminate\Support\Facades\Auth::check()) {
            $order = SiteConfigService::findOrder($orderNumber);
        } elseif ($orderNumber) {
            $buyer = BuyerController::resolveActiveBuyer($request);
            if ($buyer) {
                $candidate = SiteConfigService::findOrder($orderNumber);
                if ($candidate && SiteConfigService::doesOrderBelongToBuyer($candidate, $buyer['email'] ?? null, $buyer['phone'] ?? null)) {
                    $order = $candidate;
                }
            }
        }

        if (!$order) {
            return redirect()->route('home');
        }

        $settings = SiteConfigService::getSettings();
        $invoice = SiteConfigService::prepareInvoiceData($order, $settings);
        $isAdmin = false;

        return view('invoice', compact('order', 'invoice', 'settings', 'isAdmin'));
    }

    /**
     * About Us - Company Profile
     */
    public function aboutUs()
    {
        $page = SiteConfigService::getPage('about-us');
        return view('pages.about', compact('page'));
    }

    /**
     * Quality & R&D
     */
    public function qualityRd()
    {
        $page = SiteConfigService::getPage('quality-rd');
        return view('pages.about', compact('page'));
    }

    /**
     * Our Team
     */
    public function ourTeam()
    {
        $page = SiteConfigService::getPage('our-team');
        return view('pages.team', compact('page'));
    }

    /**
     * Product Portfolio
     */
    public function productPortfolio()
    {
        $page = SiteConfigService::getPage('product-portfolio');
        return view('pages.about', compact('page'));
    }

    /**
     * Contact Us Page
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Process Contact Submission
     */
    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:100',
            'message' => 'required|string',
        ]);
        SiteConfigService::saveContact($data);

        return redirect()->route('contact')->with('success', 'Thank you! Your message has been received. Our team will contact you shortly.');
    }

    /**
     * Bulk Order Page
     */
    public function bulkOrder()
    {
        return view('pages.bulk-order');
    }

    /**
     * Process Bulk Order Submission
     */
    public function submitBulkOrder(Request $request)
    {
        $data = $request->validate([
            'company' => 'required|string|max:100',
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:100',
            'quantity' => 'required|string',
        ]);
        $data['notes'] = trim((string) $request->input('message', $request->input('notes', '')));
        SiteConfigService::saveBulkInquiry($data);

        return redirect()->route('bulk.order')->with('success', 'Thank you for your bulk inquiry! Our institutional sales team will prepare a tailored quotation within 24 hours.');
    }

    /**
     * Dynamic XML Sitemap (Homepage, Categories, Series, Informational Pages & All Visible Products)
     */
    public function sitemap()
    {
        $products = self::getProducts();
        $categories = SiteConfigService::getCategories(true);
        $seriesList = SiteConfigService::getSeries();
        $today = date('Y-m-d');

        $xml = [];
        $xml[] = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">';

        $addUrl = function (string $loc, string $changefreq, string $priority, ?string $image = null, ?string $title = null) use (&$xml, $today) {
            $xml[] = '  <url>';
            $xml[] = '    <loc>' . e($loc) . '</loc>';
            $xml[] = '    <lastmod>' . $today . '</lastmod>';
            $xml[] = '    <changefreq>' . $changefreq . '</changefreq>';
            $xml[] = '    <priority>' . $priority . '</priority>';
            if ($image) {
                $xml[] = '    <image:image>';
                $xml[] = '      <image:loc>' . e($image) . '</image:loc>';
                if ($title) {
                    $xml[] = '      <image:title>' . e($title) . '</image:title>';
                }
                $xml[] = '    </image:image>';
            }
            $xml[] = '  </url>';
        };

        $addUrl(route('home'), 'daily', '1.0');
        $addUrl(route('catalog'), 'daily', '0.95');
        $addUrl(route('sitemap.html'), 'weekly', '0.75');

        foreach ($categories as $cat) {
            if (!empty($cat['slug']) && $cat['slug'] !== 'induction-base') {
                $addUrl(route('catalog', ['category' => $cat['slug']]), 'weekly', '0.85');
            }
        }
        foreach ($seriesList as $ser) {
            if (!empty($ser['name']) && ($ser['product_count'] ?? 0) > 0) {
                $addUrl(route('catalog', ['series' => $ser['name']]), 'weekly', '0.80');
            }
        }

        foreach (['about.profile', 'about.quality', 'about.team', 'about.portfolio', 'story', 'warranty', 'buyer.account', 'contact', 'bulk.order', 'seasoning', 'recipes'] as $infoRoute) {
            $addUrl(route($infoRoute), 'monthly', '0.70');
        }

        foreach ($products as $product) {
            if (empty($product['slug'])) {
                continue;
            }
            $imgUrl = !empty($product['image']) ? asset($product['image']) : null;
            $addUrl(route('product.show', $product['slug']), 'weekly', '0.85', $imgUrl, $product['name'] ?? null);
        }

        $xml[] = '</urlset>';

        return response(implode("\n", $xml), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}

