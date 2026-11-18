<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Get or initialize session cart
     */
    private function getCart(Request $request)
    {
        return $request->session()->get('cart', [
            'items' => [],
            'subtotal' => 0,
            'discount' => 0,
            'coupon' => null,
            'shipping' => 0,
            'total' => 0,
            'free_shipping_threshold' => 3000,
            'free_shipping_remaining' => 3000,
            'item_count' => 0,
        ]);
    }

    /**
     * Recalculate cart totals
     */
    private function calculateCart(&$cart)
    {
        $subtotal = 0;
        $count = 0;

        foreach ($cart['items'] as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $count += $item['quantity'];
        }

        $cart['subtotal'] = $subtotal;
        $cart['item_count'] = $count;

        // Discount logic
        $discount = 0;
        if (!empty($cart['coupon'])) {
            if ($cart['coupon'] === 'FIRSTROTI' || $cart['coupon'] === 'HEIRLOOM10') {
                $discount = round($subtotal * 0.10); // 10% off
            } elseif ($cart['coupon'] === 'CHEF500' && $subtotal >= 4000) {
                $discount = 500;
            }
        }
        $cart['discount'] = $discount;

        // Shipping logic
        $threshold = $cart['free_shipping_threshold'];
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
        $quantity = max(1, (int) $request->input('quantity', 1));

        $products = CookwareController::getProducts();
        $product = collect($products)->firstWhere('id', $productId);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Cookware not found'], 404);
        }

        $cart = $this->getCart($request);

        if (isset($cart['items'][$productId])) {
            $cart['items'][$productId]['quantity'] += $quantity;
        } else {
            $cart['items'][$productId] = [
                'id' => $product['id'],
                'slug' => $product['slug'],
                'name' => $product['name'],
                'category' => $product['category_name'],
                'price' => $product['price'],
                'original_price' => $product['original_price'],
                'image' => $product['image'],
                'quantity' => $quantity,
                'weight' => $product['weight'],
            ];
        }

        $this->calculateCart($cart);
        $request->session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => "{$product['name']} added to your bag",
            'cart' => $cart
        ]);
    }

    /**
     * Update quantity
     */
    public function update(Request $request)
    {
        $productId = (int) $request->input('product_id');
        $quantity = (int) $request->input('quantity');

        $cart = $this->getCart($request);

        if ($quantity <= 0) {
            unset($cart['items'][$productId]);
        } elseif (isset($cart['items'][$productId])) {
            $cart['items'][$productId]['quantity'] = $quantity;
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
        $productId = (int) $request->input('product_id');
        $cart = $this->getCart($request);

        if (isset($cart['items'][$productId])) {
            unset($cart['items'][$productId]);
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
        $validCodes = ['FIRSTROTI', 'HEIRLOOM10', 'CHEF500'];

        $cart = $this->getCart($request);

        if (in_array($code, $validCodes)) {
            $cart['coupon'] = $code;
            $this->calculateCart($cart);
            $request->session()->put('cart', $cart);

            return response()->json([
                'success' => true,
                'message' => "Coupon {$code} applied successfully!",
                'cart' => $cart
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid or expired promo code. Try "FIRSTROTI" for 10% off.'
        ], 422);
    }
}
