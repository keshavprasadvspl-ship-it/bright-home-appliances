<?php

namespace App\Http\Controllers;

use App\Services\SiteConfigService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Get or initialize session cart
     */
    private function getCart(Request $request)
    {
        $settings = SiteConfigService::getSettings();
        $threshold = (int) ($settings['free_shipping_min'] ?? 999);

        $cart = $request->session()->get('cart', [
            'items' => [],
            'subtotal' => 0,
            'discount' => 0,
            'coupon' => null,
            'shipping' => 0,
            'total' => 0,
            'free_shipping_threshold' => $threshold,
            'free_shipping_remaining' => $threshold,
            'item_count' => 0,
        ]);

        $cart['free_shipping_threshold'] = $threshold;

        return $cart;
    }

    /**
     * Recalculate cart totals
     */
    private function calculateCart(&$cart)
    {
        $settings = SiteConfigService::getSettings();
        $threshold = (int) ($settings['free_shipping_min'] ?? 999);
        $cart['free_shipping_threshold'] = $threshold;

        $subtotal = 0;
        $count = 0;

        foreach ($cart['items'] as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $count += $item['quantity'];
        }

        $cart['subtotal'] = $subtotal;
        $cart['item_count'] = $count;

        // Discount logic backed by SiteConfigService coupons
        $discount = 0;
        if (!empty($cart['coupon'])) {
            $coupon = SiteConfigService::findActiveCoupon((string) $cart['coupon']);
            if ($coupon && $subtotal >= (float) ($coupon['min_order'] ?? 0)) {
                if (($coupon['type'] ?? 'percent') === 'percent') {
                    $discount = round($subtotal * ((float) ($coupon['value'] ?? 0) / 100));
                } else {
                    $discount = min($subtotal, (float) ($coupon['value'] ?? 0));
                }
            }
        }
        $cart['discount'] = $discount;

        // Shipping logic
        $remaining = max(0, $threshold - ($subtotal - $discount));
        $cart['free_shipping_remaining'] = $remaining;

        if ($subtotal === 0) {
            $cart['shipping'] = 0;
        } else {
            $cart['shipping'] = ($remaining === 0) ? 0 : 199;
        }

        $cart['total'] = max(0, $subtotal - $discount + $cart['shipping']);
    }

    /**
     * Display cart page
     */
    public function index(Request $request)
    {
        $cart = $this->getCart($request);
        $this->calculateCart($cart);
        $request->session()->put('cart', $cart);

        return view('cart', compact('cart'));
    }

    /**
     * Get cart JSON
     */
    public function getJson(Request $request)
    {
        $cart = $this->getCart($request);
        $this->calculateCart($cart);
        $request->session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'cart' => $cart
        ]);
    }

    /**
     * Add to cart
     */
    public function add(Request $request)
    {
        $productId = (int) $request->input('product_id');
        $variantId = trim((string) $request->input('variant_id', ''));
        $selectedSize = trim((string) $request->input('size', ''));
        $quantity = max(1, (int) $request->input('quantity', 1));

        $products = CookwareController::getProducts();
        $product = collect($products)->firstWhere('id', $productId);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Cookware not found'], 404);
        }

        // Resolve selected variant (or default first variant)
        $variants = $product['variants'] ?? [];
        $matchedVariant = null;
        if (!empty($variants)) {
            foreach ($variants as $v) {
                if ($variantId !== '' && ($v['id'] ?? '') === $variantId) {
                    $matchedVariant = $v;
                    break;
                }
                if ($selectedSize !== '' && strcasecmp((string) ($v['size'] ?? ''), $selectedSize) === 0) {
                    $matchedVariant = $v;
                    break;
                }
            }
            if (!$matchedVariant) {
                $matchedVariant = $variants[0];
            }
        }

        $resolvedVariantId = $matchedVariant['id'] ?? ($variantId ?: 'default');
        $resolvedSize = $matchedVariant['size'] ?? ($selectedSize ?: ($product['diameter'] ?? 'Standard'));
        $resolvedSku = $matchedVariant['sku'] ?? ($product['sku'] ?? '');
        $resolvedPrice = (float) ($matchedVariant['price'] ?? $product['price'] ?? 0);
        $resolvedOrigPrice = (float) ($matchedVariant['original_price'] ?? $product['original_price'] ?? 0);
        $resolvedImage = $matchedVariant['image'] ?? ($product['image'] ?? '/images/bright_kadai.jpg');
        $resolvedWeight = $matchedVariant['weight'] ?? ($product['weight'] ?? '');

        $cartKey = $productId . ':' . $resolvedVariantId;
        $cart = $this->getCart($request);

        if (isset($cart['items'][$cartKey])) {
            $cart['items'][$cartKey]['quantity'] += $quantity;
        } else {
            $cart['items'][$cartKey] = [
                'cart_key' => $cartKey,
                'id' => $product['id'],
                'variant_id' => $resolvedVariantId,
                'size' => $resolvedSize,
                'sku' => $resolvedSku,
                'series' => $product['series'] ?? '',
                'slug' => $product['slug'],
                'name' => $product['name'],
                'category' => $product['category_name'],
                'price' => $resolvedPrice,
                'original_price' => $resolvedOrigPrice,
                'image' => $resolvedImage,
                'quantity' => $quantity,
                'weight' => $resolvedWeight,
            ];
        }

        $this->calculateCart($cart);
        $request->session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => "{$product['name']} ({$resolvedSize}) added to your bag",
            'cart' => $cart
        ]);
    }

    /**
     * Update quantity
     */
    public function update(Request $request)
    {
        $cartKey = trim((string) $request->input('cart_key', ''));
        $productId = (int) $request->input('product_id');
        $quantity = (int) $request->input('quantity');

        $cart = $this->getCart($request);
        $targetKey = $cartKey;

        if ($targetKey === '' || !isset($cart['items'][$targetKey])) {
            foreach ($cart['items'] as $k => $item) {
                if ((string) $k === (string) $productId || (int) ($item['id'] ?? 0) === $productId) {
                    $targetKey = (string) $k;
                    break;
                }
            }
        }

        if ($targetKey !== '' && isset($cart['items'][$targetKey])) {
            if ($quantity <= 0) {
                unset($cart['items'][$targetKey]);
            } else {
                $cart['items'][$targetKey]['quantity'] = $quantity;
            }
        }

        $this->calculateCart($cart);
        $request->session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'cart' => $cart
        ]);
    }

    /**
     * Remove item
     */
    public function remove(Request $request)
    {
        $cartKey = trim((string) $request->input('cart_key', ''));
        $productId = (int) $request->input('product_id');
        $cart = $this->getCart($request);

        $targetKey = $cartKey;
        if ($targetKey === '' || !isset($cart['items'][$targetKey])) {
            foreach ($cart['items'] as $k => $item) {
                if ((string) $k === (string) $productId || (int) ($item['id'] ?? 0) === $productId) {
                    $targetKey = (string) $k;
                    break;
                }
            }
        }

        if ($targetKey !== '' && isset($cart['items'][$targetKey])) {
            unset($cart['items'][$targetKey]);
        }

        $this->calculateCart($cart);
        $request->session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'cart' => $cart
        ]);
    }

    /**
     * Apply coupon
     */
    public function applyCoupon(Request $request)
    {
        $code = strtoupper(trim($request->input('code', '')));
        $coupon = SiteConfigService::findActiveCoupon($code);

        $cart = $this->getCart($request);
        $this->calculateCart($cart);

        if ($coupon) {
            $minOrder = (float) ($coupon['min_order'] ?? 0);
            if ($cart['subtotal'] < $minOrder) {
                return response()->json([
                    'success' => false,
                    'message' => "Coupon {$code} requires a minimum order of Rs. " . number_format($minOrder) . '.'
                ], 422);
            }

            $cart['coupon'] = $coupon['code'];
            $this->calculateCart($cart);
            $request->session()->put('cart', $cart);

            return response()->json([
                'success' => true,
                'message' => "Coupon {$coupon['code']} applied successfully!",
                'cart' => $cart
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid or expired promo code. Try "FIRSTROTI" for 10% off.'
        ], 422);
    }
}
