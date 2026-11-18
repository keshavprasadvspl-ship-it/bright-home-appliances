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
        $products = self::getProducts();
        $heroProduct = $products[0] ?? null;
        $triplyProduct = $products[1] ?? ($products[0] ?? null);
        
        return view('home', compact('products', 'heroProduct', 'triplyProduct'));
    }

    /**
     * Catalog
     */
    public function catalog(Request $request)
    {
        $allProducts = self::getProducts();
        $selectedCategory = $request->query('category', 'all');
        $selectedMaterial = $request->query('material', 'all');

        $products = array_filter($allProducts, function ($p) use ($selectedCategory, $selectedMaterial) {
            $matchCat = ($selectedCategory === 'all' || ($p['category'] ?? '') === $selectedCategory);
            $matchMat = ($selectedMaterial === 'all' || strtolower($p['material'] ?? '') === strtolower($selectedMaterial));
            return $matchCat && $matchMat;
        });

        return view('catalog', [
            'products' => array_values($products),
            'selectedCategory' => $selectedCategory,
            'selectedMaterial' => $selectedMaterial,
            'allProductsCount' => count($allProducts),
        ]);
    }

    /**
     * Product Details
     */
    public function show($slug)
    {
        $products = self::getProducts();
        $product = collect($products)->firstWhere('slug', $slug);

        if (!$product) {
            abort(404, 'Cookware not found');
        }

        $related = array_filter($products, function ($p) use ($product) {
            return ($p['id'] ?? null) !== ($product['id'] ?? null);
        });

        return view('product', compact('product', 'related'));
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
        $recipes = [
            [
                'title' => 'The 60-Second Crispy Paper Roast Dosa',
                'cookware' => 'Bright Concave Dosa & Roti Tawa (Induction Base)',
                'prep_time' => '12 hrs fermentation',
                'cook_time' => '3 mins',
                'difficulty' => 'Master Technique',
                'image' => '/images/cast_iron_tawa.jpg',
                'description' => 'The definitive guide to achieving hotel-grade golden, paper-crisp dosas on heavy gauge induction tawa with pure gingelly oil.',
                'ingredients' => [
                    '3 cups Idli Rice (parboiled)',
                    '1 cup Whole Urad Dal (white)',
                    '1 tbsp Fenugreek seeds (methi)',
                    'Rock salt to taste',
                    'A2 Desi Cow Ghee or Cold-pressed Gingelly Oil'
                ],
                'steps' => [
                    'Heat your Bright Induction Tawa on medium-high flame until a drop of water sizzles and dances.',
                    'Rub the tawa lightly with half a cut onion dipped in cold-pressed oil.',
                    'Pour a ladle of smooth fermented batter in the center. In swift, continuous spiral circles, spread outwards.',
                    'Drizzle 1 tsp of pure cow ghee around the rim and across the surface.',
                    'Watch the batter turn amber gold. Roll into a crisp restaurant-style golden cone.'
                ]
            ],
            [
                'title' => 'Slow-Simmered Kadai Paneer in S.A.S Tri-Ply',
                'cookware' => 'Bright S.A.S Tri-Ply Deep Kadai with Glass Lid',
                'prep_time' => '15 mins',
                'cook_time' => '20 mins',
                'difficulty' => 'Classic Indian',
                'image' => '/images/bright_kadai.jpg',
                'description' => 'Experience the rich, aromatic depth of slow-roasted spices and paneer cubes cooked evenly without scorching in edge-to-edge tri-ply clad.',
                'ingredients' => [
                    '250g Malai Paneer cubes',
                    '2 Large Tomatoes pureed',
                    '1 Bell Pepper & Onion cubed',
                    '2 tbsp Fresh Kadai Masala (coriander, cumin, red chilies)',
                    '1 tbsp Kasuri Methi and fresh cream'
                ],
                'steps' => [
                    'Heat 2 tbsp oil in the Bright S.A.S Tri-Ply Kadai on medium flame.',
                    'Roast coarsely crushed whole spices until deeply aromatic; the aluminium core prevents spices from burning.',
                    'Add tomato puree and ginger-garlic paste. Cook until glossy oil separates naturally.',
                    'Toss in crunchy capsicum and soft paneer cubes. Simmer covered with the glass lid for 5 minutes.',
                    'Finish with crushed kasuri methi and ginger juliennes.'
                ]
            ],
            [
                'title' => 'Fragrant Awadhi Dum Biryani in Tri-Ply Pressure Cooker',
                'cookware' => 'Bright Tri-Ply Stainless Steel Pressure Cooker 3L',
                'prep_time' => '30 mins marination',
                'cook_time' => '15 mins cooker time',
                'difficulty' => 'Celebration Feast',
                'image' => '/images/bright_banner_anodized.jpg',
                'description' => 'Cook succulent basmati rice and marinated vegetables under sealed pressure with zero burning thanks to the 3-layer encapsulated thermal bottom.',
                'ingredients' => [
                    '2 cups Aged Basmati Rice (soaked 30 mins)',
                    '1.5 cups Diced Mixed Vegetables & Fried Onions (Birista)',
                    '1/2 cup Hung Curd & Biryani Masala',
                    'A pinch of Saffron steeped in warm milk',
                    '2 tbsp Pure Cow Ghee & Mint leaves'
                ],
                'steps' => [
                    'Heat ghee in the Bright Tri-Ply Cooker, temper with whole cinnamon, cardamom, and cloves.',
                    'Layer the spiced marinated vegetables, topped with half-cooked basmati rice and saffron milk.',
                    'Lock the outer lid securely with the precision whistle weight in place.',
                    'Cook on high flame for 1 whistle, then reduce to lowest simmer for 6 minutes.',
                    'Allow natural steam release. Open to reveal perfectly separated, aromatic grains.'
                ]
            ]
        ];

        return view('recipes', compact('recipes'));
    }

    /**
     * Warranty Registration & Certificate of Authenticity
     */
    public function warranty(Request $request)
    {
        $registered = false;
        $certificate = null;

        if ($request->isMethod('post')) {
            $data = $request->validate([
                'customer_name' => 'required|string|max:100',
                'email' => 'required|email',
                'phone' => 'required|string',
                'product_name' => 'required|string',
                'purchase_date' => 'required|date',
                'order_id' => 'required|string',
            ]);

            $registered = true;
            $certificate = [
                'serial_number' => 'BRIGHT-' . strtoupper(substr(md5($data['order_id'] . time()), 0, 8)),
                'customer_name' => $data['customer_name'],
                'product_name' => $data['product_name'],
                'purchase_date' => $data['purchase_date'],
                'order_id' => $data['order_id'],
                'warranty_period' => '5 Years Comprehensive Replacement Warranty',
                'issued_at' => date('d M Y'),
                'foundry_signature' => 'Quality Assurance Officer, Bright Home Appliances',
            ];
        }

        return view('warranty', compact('registered', 'certificate'));
    }

    /**
     * Checkout Page
     */
    public function checkout(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        if (empty($cart['items'])) {
            return redirect()->route('cart.index');
        }

        return view('checkout', compact('cart'));
    }

    /**
     * Process Checkout & Order Confirmation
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
            'payment_method' => 'required|string',
        ]);

        $cart = $request->session()->get('cart', []);
        if (empty($cart['items'])) {
            return redirect()->route('cart.index');
        }

        // Generate Order Details
        $orderNumber = 'BRIGHT-' . strtoupper(substr(uniqid(), 7, 6));
        $order = [
            'order_number' => $orderNumber,
            'customer' => $data,
            'items' => $cart['items'],
            'subtotal' => $cart['subtotal'],
            'discount' => $cart['discount'],
            'shipping' => $cart['shipping'],
            'total' => $cart['total'],
            'date' => date('d M Y, h:i A'),
            'estimated_delivery' => date('d M Y', strtotime('+3 days')),
            'payment_method' => $data['payment_method'],
        ];

        // Clear cart
        $request->session()->forget('cart');
        $request->session()->put('last_order', $order);

        return redirect()->route('order.confirmation');
    }

    /**
     * Order Confirmation Screen
     */
    public function orderConfirmation(Request $request)
    {
        $order = $request->session()->get('last_order');
        if (!$order) {
            return redirect()->route('home');
        }

        return view('order-confirmation', compact('order'));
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
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:100',
            'message' => 'required|string',
        ]);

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
        $request->validate([
            'company' => 'required|string|max:100',
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:100',
            'quantity' => 'required|string',
        ]);

        return redirect()->route('bulk.order')->with('success', 'Thank you for your bulk inquiry! Our institutional sales team will prepare a tailored quotation within 24 hours.');
    }
}

