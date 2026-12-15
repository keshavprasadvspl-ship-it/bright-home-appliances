<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

class SiteConfigService
{
    protected static $settingsFile = 'settings.json';
    protected static $productsFile = 'products.json';
    protected static $categoriesFile = 'categories.json';
    protected static $pagesFile = 'pages.json';
    protected static $seriesFile = 'series.json';
    protected static $productTypesFile = 'product_types.json';

    /** @var array<string, mixed> Per-request static memoization cache */
    protected static array $memoryCache = [];
    protected static int $cacheVersion = 0;

    public static function getCacheVersion(): int
    {
        return self::$cacheVersion;
    }

    public static function clearMemoryCache(?string $key = null): void
    {
        self::$cacheVersion++;
        if ($key === null) {
            self::$memoryCache = [];
            return;
        }
        unset(self::$memoryCache[$key]);
    }

    public static function getSettingsPath(): string
    {
        return storage_path('app/' . self::$settingsFile);
    }

    public static function getProductsPath(): string
    {
        return storage_path('app/' . self::$productsFile);
    }

    public static function getCategoriesPath(): string
    {
        return storage_path('app/' . self::$categoriesFile);
    }

    public static function getPagesPath(): string
    {
        return storage_path('app/' . self::$pagesFile);
    }

    public static function getSeriesPath(): string
    {
        return storage_path('app/' . self::$seriesFile);
    }

    public static function getProductTypesPath(): string
    {
        return storage_path('app/' . self::$productTypesFile);
    }

    /**
     * Get default settings tailored for Bright Home Appliances
     */
    public static function getDefaultSettings(): array
    {
        return [
            // Brand & Identity
            'brand_name' => 'Bright Home Appliances',
            'brand_tagline' => 'Be Right Buy Bright. Quality Cookware. Thoughtful Design. Better Everyday Living.',
            'logo_url' => '/images/bright_logo.png',
            'emblem_url' => '/images/bright_emblem.png',

            // Dynamic Palette (Balanced Premium Ecommerce)
            'primary_color' => '#E4000F',      // Brand Red
            'secondary_color' => '#252525',    // Deep Charcoal
            'accent_color' => '#C4A16A',       // Champagne Gold Accent (Collections/Badges only)
            'bg_color' => '#FFFFFF',           // Pure White main background
            'text_color' => '#252525',         // Deep Charcoal text

            // Typography
            'font_heading' => 'Poppins',       // Main Display & Headings
            'font_body' => 'Inter',            // Body & Descriptions

            // 3D Engine Parameters
            'model_scale' => 0.78,             // Sizing factor
            'transition_smoothness' => 0.055,  // Silky smooth lerping

            // Contact & Head Office
            'phone' => '+91 9322233356',
            'email' => 'marketing.brighthomeappliances@gmail.com',
            'address' => '1/6, Road No. 09, Old Siddharth Nagar, Goregaon (West), Mumbai-400104, Maharashtra, India',

            // Announcement & Commercial
            'announcement' => 'Free Express Shipping Across India on Orders Above ₹999 | 5-Year Replacement Warranty',
            'free_shipping_min' => 999,
            'coupon_code' => 'BRIGHT10',
            'coupon_discount' => 10,
            'warranty_years' => 5,

            // GST & Tax Rules (Product & Category Specific)
            'gst_mode' => 'inclusive', // 'inclusive' (India MRP incl. GST) | 'exclusive' (added on top at checkout)
            'gst_default_rate' => 12,
            'gst_category_rates' => [
                'non-stick' => 5,
                'tawa' => 5,
                'frypan' => 5,
                'kadhai' => 5,
                'hexa' => 5,
                'appam' => 5,
                'toaster' => 5,
                'hard-anodised' => 12,
                'tri-ply' => 12,
                'cooker' => 12,
                'gift-set' => 12,
                'mixers' => 18,
                'blenders' => 18,
            ],
            'company_legal_name' => 'Bright Home Appliances',
            'company_gstin' => '27AABCB1234F1Z5',
            'company_state' => 'Maharashtra',
            'company_state_code' => '27',
            'invoice_terms' => 'Goods once sold are covered under manufacturer replacement warranty terms. Subject to Mumbai jurisdiction.',

            // Section 1: Hero Banner
            'banner_title' => 'BRING QUALITY TO EVERY KITCHEN.',
            'banner_subtitle' => 'Discover thoughtfully designed cookware and appliances for everyday cooking.',
            'hero_bullet_1' => 'Food Grade SS 304 cooking surface — 100% reaction-free',
            'hero_bullet_2' => '99.5% pure aluminium thermal core — 25% faster heat, zero hotspots',
            'hero_bullet_3' => 'Magnetic induction base — Gas, Induction & Dishwasher ready',

            // Section 2: Orbiting Benefits Badges
            'benefits_title' => 'PRECISION CRAFTED FOR INDIAN KITCHENS',
            'benefits_subtitle' => 'Bonded under 1000-tonne hydraulic pressure to eliminate hotspots, cut fuel consumption, and protect authentic regional flavors.',
            'badge_1_val' => '5YR',
            'badge_1_label' => 'Warranty',
            'badge_1_desc' => 'Full replacement',
            'badge_2_val' => '2.5MM',
            'badge_2_label' => 'S.A.S Cladding',
            'badge_2_desc' => 'Zero hotspots',
            'badge_3_val' => '100%',
            'badge_3_label' => 'Food Grade',
            'badge_3_desc' => 'Surgical 304 safe',
            'badge_4_val' => '25%',
            'badge_4_label' => 'Fuel Saved',
            'badge_4_desc' => 'Rapid conduction',

            // Section 3: 3D Sequence & Dissection Layers
            'layer_1_title' => 'LAYER 1: INDUCTION 430 ARMOR',
            'layer_1_desc' => 'Magnetic 430 stainless steel armor',
            'layer_2_title' => 'LAYER 2: 99.5% PURE AL CORE',
            'layer_2_desc' => 'Orange aluminum thermal core',
            'layer_3_title' => 'LAYER 3: FOOD GRADE 304',
            'layer_3_desc' => 'Hygienic, zero-reaction steel',

            // Section 4: Brand Vision & Mission
            'about_vision' => 'The word Bright is synonymous with trust and quality. Providing value on the basis of robust, inclusive business practices.',
            'about_mission' => 'To manufacture products that bring high utility and value to our customers in pursuit of nutritious and wholesome Indian cooking.',

            // Section 5: Signature Products Catalog
            'catalog_tagline' => 'CERTIFIED COOKWARE & APPLIANCES',
            'catalog_title' => 'SIGNATURE BRIGHT PRODUCTS',

            // Section 6: Why S.A.S Tri-Ply
            'why_tagline' => 'HEALTHIER COOKING',
            'why_title' => 'WHY S.A.S TRI-PLY REPLACES TRADITIONAL NON-STICK PANS',
            'why_desc1' => 'Conventional non-stick pans utilize thin synthetic sprays that scratch and degrade at high temperatures. Bright Home Appliances S.A.S Tri-Ply bonds surgical 304 stainless steel with a high-conductivity aluminium core under extreme hydraulic pressure.',
            'why_desc2' => 'The result is a low-stick, indestructible cooking surface that will never peel or leach toxic fumes, backed by an authentic 5-year manufacturer replacement guarantee.',
            'why_bullet1' => 'Zero Toxic PFAS / PFOA',
            'why_bullet2' => 'Metal Spoon Safe',
            'why_bullet3' => 'Induction & Gas Friendly',

            // Git Deploy & Webhook Settings
            'git_branch' => 'main',
            'git_remote' => 'origin',
            'deploy_webhook_secret' => '',

            // Theme & Appearance Defaults
            'default_theme' => 'day',
            'default_home_product_id' => 9, // Bright Hexa-Grid Honeycomb Fry Pan (24cm)

            // Homepage Section Visibility Controls (Show / Hide)
            'show_hero_showcase' => false,
            'show_3d_sequence' => true,
            'show_nonstick_section' => true,
            'show_anodised_section' => true,
            'show_triply_section' => true,
            'show_layer_section' => true,
            'show_iso_section' => true,
            'show_vision_section' => true,
            'show_catalog_section' => true,

            // Hero Product Showcase & Positioning Controls
            'hero_layout_position' => 'right',
            'hero_showcase_image' => '/images/bright_banner_gold.jpg',
            'hero_gallery_images' => [
                '/images/bright_banner_gold.jpg',
                '/images/bright_kadai.jpg',
                '/images/triply_kadhai.jpg',
                '/images/cast_iron_tawa.jpg',
            ],
            'hero_auto_rotate' => true,
            'hero_rotation_speed' => 4,
            'hero_image_offset_x' => 0,
            'hero_image_offset_y' => 0,

            // ISO Certification & Quality Section
            'iso_number' => 'ISO 9001:2015',
            'iso_title' => 'ISO 9001:2015 Certified Manufacturing & Food-Grade Metallurgy',
            'iso_description' => 'Every Bright Home cookware vessel is manufactured under certified quality management controls for raw metal purity, hydraulic cladding bond strength, and safe culinary contact.',

            // Homepage Category Showcase Banners
            'cat_nonstick_title' => 'Non-Stick Cookware',
            'cat_nonstick_subtitle' => 'Classic, Gold, Hexa, Unique & Classique series built for effortless low-oil release and everyday Indian cooking.',
            'cat_nonstick_banner' => '/images/cast_iron_tawa.jpg',
            'cat_anodised_title' => 'Hard Anodised Cookware',
            'cat_anodised_subtitle' => 'Thermal-hardened 3.25mm–3.5mm virgin aluminium vessels and pressure cookers engineered for high-flame endurance.',
            'cat_anodised_banner' => '/images/bright_banner_anodized.jpg',
            'cat_triply_title' => 'S.A.S Tri-Ply Cookware',
            'cat_triply_subtitle' => 'Surgical SS 304 interior bonded to a 99.5% pure aluminium core and magnetic SS 430 induction armor.',
            'cat_triply_banner' => '/images/triply_kadhai.jpg',
        ];
    }

    /**
     * Get active settings with fallback to defaults
     */
    public static function getSettings(): array
    {
        if (isset(self::$memoryCache['settings'])) {
            return self::$memoryCache['settings'];
        }

        $result = self::getDefaultSettings();
        $path = self::getSettingsPath();
        if (File::exists($path)) {
            $data = json_decode(File::get($path), true);
            if (is_array($data)) {
                $result = array_merge($result, $data);
            }
        }

        return self::$memoryCache['settings'] = $result;
    }

    /**
     * Save settings to storage
     */
    public static function saveSettings(array $newSettings): bool
    {
        $path = self::getSettingsPath();
        $merged = array_merge(self::getSettings(), $newSettings);
        if (!File::isDirectory(dirname($path))) {
            File::makeDirectory(dirname($path), 0755, true);
        }
        self::clearMemoryCache('settings');
        self::clearMemoryCache('products');
        self::clearMemoryCache('categories:0');
        self::clearMemoryCache('categories:1');
        return File::put($path, json_encode($merged, JSON_PRETTY_PRINT)) !== false;
    }

    /**
     * Default products extracted from brighthomeappliances.in
     */
    public static function getDefaultProducts(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'bright-sas-triply-deep-kadai',
                'name' => 'Bright S.A.S Tri-Ply Deep Kadai (with Glass Lid)',
                'subtitle' => '2.5mm Stainless-Aluminium-Stainless Tri-Ply with Stay-Cool Cast Handles',
                'category' => 'sas-cookware',
                'category_name' => 'S.A.S Cookware',
                'material' => 'S.A.S Tri-Ply Steel (SS304 / Al / SS430)',
                'price' => 2690,
                'original_price' => 3450,
                'badge' => 'Bestseller',
                'accent_color' => '#ED1C24',
                'accent_tag' => '2.5mm S.A.S Clad',
                'image' => '/images/bright_kadai.jpg',
                'images' => [
                    '/images/bright_kadai.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/deep-kadai-3.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/DEEP-KADAI-2.jpg'
                ],
                'model_key' => 'kadhai',
                'diameter' => '24 cm (2.6 Litre)',
                'weight' => '1.07 kg',
                'thickness' => '2.5 mm S.A.S Tri-Ply',
                'compatibility' => 'Gas, Induction, Ceramic, Electric, Dishwasher Safe',
                'description' => 'Engineered with Stainless-Aluminium-Stainless (S.A.S) Tri-Ply technology. Food-grade 304 stainless steel interior is 100% non-reactive with acidic curries, while the pure aluminium core conducts heat seamlessly to the flared rim. Requires 25% less fuel and minimal oil.',
                'benefits' => [
                    'Food Grade 304 Surgical Stainless Steel inner cooking layer',
                    '99.5% Pure Aluminium thermal core guarantees zero hotspot burning',
                    'Magnetic SS 430 outer armor provides full induction compatibility',
                    'Naturally low-stick interior makes cleaning effortless',
                    '5 Years Comprehensive Bright Home Manufacturer Warranty'
                ],
                'layers' => [
                    ['title' => 'Induction 430 Stainless Base', 'desc' => 'Durable magnetic outer layer engineered for induction cooktops and gas flames.'],
                    ['title' => '99.5% Pure Aluminium Core', 'desc' => 'Conducts heat 300% faster than cast iron, spreading warmth right to the rim.'],
                    ['title' => 'Surgical 304 Stainless Steel', 'desc' => 'Ultra-hygienic non-reactive cooking surface. No harmful chemical coatings.']
                ],
                'rating' => 4.96,
                'reviews_count' => 482,
                'in_stock' => true,
            ],
            [
                'id' => 2,
                'slug' => 'bright-concave-dosa-tawa-induction-base',
                'name' => 'Bright Concave Dosa & Roti Tawa (Induction Base)',
                'subtitle' => '4mm Heavy Gauge with Superior Thermal Distribution & Ergonomic Grip',
                'category' => 'tawa',
                'category_name' => 'Tawas and Griddles',
                'material' => '4mm Heavy Gauge Multi-Clad',
                'price' => 1450,
                'original_price' => 1890,
                'badge' => 'Kitchen Essential',
                'accent_color' => '#4C5462',
                'accent_tag' => '4mm Heavy Base',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/08/induction-base-concave-tawa-with-ss-rode.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/induction-base-concave-tawa-with-ss-rode.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/concave-tawa-2.jpg',
                    '/images/cast_iron_tawa.jpg'
                ],
                'model_key' => 'tawa',
                'diameter' => '280 mm (11 Inch)',
                'weight' => '1.45 kg',
                'thickness' => '4.0 mm Heavy Base',
                'compatibility' => 'Gas, Induction, Glass Top, Hot Plate',
                'description' => 'Meticulously lathe-machined for the crispiest paper dosas, rotis, parathas, and cheelas. The 4mm induction base distributes heat evenly without center bulging or edge burning, paired with a reinforced stay-cool Bakelite handle.',
                'benefits' => [
                    'Heavy 4mm thick base prevents oil pooling and center warping',
                    'Induction base with high-density magnetic dots for instant response',
                    'Smooth concave curvature makes batter spreading completely effortless',
                    'Triple-riveted ergonomic stay-cool handle with stainless steel bracket',
                    '3-layer scratch-resistant low-stick coating for guilt-free cooking'
                ],
                'layers' => [
                    ['title' => 'Magnetic Contact Disc', 'desc' => 'Precision patterned stainless induction plate firmly bonded to bottom.'],
                    ['title' => 'Heavy 4mm Thermal Body', 'desc' => 'High-mass thermal alloy provides sustained uniform radiant heat.'],
                    ['title' => 'Low-Stick Mineral Surface', 'desc' => 'Durable low-stick matrix allows sliding dosas with just drops of oil.']
                ],
                'rating' => 4.93,
                'reviews_count' => 319,
                'in_stock' => true,
            ],
            [
                'id' => 3,
                'slug' => 'concave-tawa-with-ss-rod-3mm',
                'name' => 'Concave Tawa With SS Rod - 3mm Heavy Gauge',
                'subtitle' => 'Traditional Concave Shape with Stainless Steel Stay-Cool Support Rod',
                'category' => 'tawa',
                'category_name' => 'Tawas and Griddles',
                'material' => '3mm Extra Heavy Virgin Aluminium',
                'price' => 1290,
                'original_price' => 1650,
                'badge' => 'Heavy Gauge',
                'accent_color' => '#ED1C24',
                'accent_tag' => '3mm Heavy Base',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/08/concave-tawa-with-ss-rcd.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/concave-tawa-with-ss-rcd.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/concave-tawa-2.jpg'
                ],
                'model_key' => 'tawa',
                'diameter' => '260 mm',
                'weight' => '1.15 kg',
                'thickness' => '3.0 mm',
                'compatibility' => 'Gas Stoves & Ceramic Tops',
                'description' => 'Bright heavy gauge concave tawa designed for making puffed rotis, fulkas, and chapatis. Fitted with sturdy stainless steel rod reinforcement for extra durability.',
                'benefits' => [
                    'Heavy 3mm virgin aluminium construction prevents warping',
                    'Ergonomic stainless steel bracket with heat-resistant handle',
                    'Even thermal conduction ensures rotis cook evenly across the surface'
                ],
                'layers' => [
                    ['title' => 'Virgin Aluminium Body', 'desc' => 'High purity aluminium for quick and uniform heating.'],
                    ['title' => 'Hardened Coating', 'desc' => 'Multi-layer durable non-stick coating for effortless sliding.']
                ],
                'rating' => 4.90,
                'reviews_count' => 210,
                'in_stock' => true,
            ],
            [
                'id' => 4,
                'slug' => 'dosa-tawa-gold-series',
                'name' => 'Bright Dosa Tawa - Gold Series',
                'subtitle' => 'Premium Multi-Coated Flat Dosa Tawa with Superior Release',
                'category' => 'tawa',
                'category_name' => 'Tawas and Griddles',
                'material' => 'Premium Heavy Base Mineral Non-Stick',
                'price' => 1590,
                'original_price' => 1990,
                'badge' => 'Gold Series',
                'accent_color' => '#FFB900',
                'accent_tag' => 'Gold Edition',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/08/dosa-tawa-a.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/dosa-tawa-a.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/super-flat-tawa.jpg'
                ],
                'model_key' => 'tawa',
                'diameter' => '280 mm',
                'weight' => '1.30 kg',
                'thickness' => '3.25 mm',
                'compatibility' => 'Gas & Hot Plate Friendly',
                'description' => 'Gold Series high-durability dosa tawa offering flawless non-stick performance for dosas, uttapams, and crepes with negligible oil requirement.',
                'benefits' => [
                    'Gold Series ultra-smooth non-stick surface',
                    'Wide flat cooking base for large crisp dosas',
                    'Scratch-resistant matrix for extended lifespan'
                ],
                'layers' => [
                    ['title' => 'Heavy Gauge Base', 'desc' => 'Prevents thermal shock and keeps tawa flat over high flame.'],
                    ['title' => 'Gold Non-Stick Coating', 'desc' => 'Engineered for smooth release and easy clean up.']
                ],
                'rating' => 4.92,
                'reviews_count' => 175,
                'in_stock' => true,
            ],
            [
                'id' => 5,
                'slug' => 'super-flat-tawa-gold-series',
                'name' => 'Super Flat Tawa - Gold Series',
                'subtitle' => 'Rimless Design for Easy Flipping of Dosas & Crepes',
                'category' => 'tawa',
                'category_name' => 'Tawas and Griddles',
                'material' => 'Heavy Non-Stick Flat Griddle',
                'price' => 1490,
                'original_price' => 1890,
                'badge' => 'Chef Favorite',
                'accent_color' => '#FFB900',
                'accent_tag' => 'Super Flat',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/08/super-flat-tawa.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/super-flat-tawa.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/flat-tawa.jpg'
                ],
                'model_key' => 'tawa',
                'diameter' => '300 mm (12 Inch)',
                'weight' => '1.40 kg',
                'thickness' => '3.5 mm',
                'compatibility' => 'Gas, Glass Top, Electric',
                'description' => 'Rimless flat surface allows spatulas to slide effortlessly underneath dosas, pancakes, and parathas without damaging edges.',
                'benefits' => [
                    'Edge-free flat griddle design allows 360-degree spatula access',
                    'High thermal retention for uniform golden browning',
                    'Heavy-duty handle with stainless flame protector'
                ],
                'layers' => [
                    ['title' => 'Machined Aluminium Core', 'desc' => 'Distributes flame heat from center to edge evenly.']
                ],
                'rating' => 4.91,
                'reviews_count' => 140,
                'in_stock' => true,
            ],
            [
                'id' => 6,
                'slug' => 'induction-tapper-fry-pan',
                'name' => 'Induction Tapper Fry Pan',
                'subtitle' => 'Slanted Sidewalls for Effortless Tossing & Sautéing',
                'category' => 'frypan',
                'category_name' => 'Fry Pan & Saute Pan',
                'material' => 'Heavy Gauge Induction Clad Aluminium',
                'price' => 1350,
                'original_price' => 1750,
                'badge' => 'Induction Ready',
                'accent_color' => '#ED1C24',
                'accent_tag' => 'Induction Base',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/07/tapper-fry-pan.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/tapper-fry-pan.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/fry-pan.jpg'
                ],
                'model_key' => 'frypan',
                'diameter' => '24 cm (1.7 Litre)',
                'weight' => '0.95 kg',
                'thickness' => '3.0 mm',
                'compatibility' => 'Gas & Induction Friendly',
                'description' => 'Bright Induction Tapper Fry Pan features flared walls that allow steam to escape rapidly, creating perfect sear marks on vegetables and meats.',
                'benefits' => [
                    'Induction base with magnetic plate for efficient heating',
                    'Tapered rim makes omelette and cutlet flipping easy',
                    'Stay-cool riveted handle with thumb grip'
                ],
                'layers' => [
                    ['title' => 'Induction Armor Base', 'desc' => 'Stainless plate bonded to base for dual cooktop use.']
                ],
                'rating' => 4.88,
                'reviews_count' => 165,
                'in_stock' => true,
            ],
            [
                'id' => 7,
                'slug' => 'induction-fry-pan',
                'name' => 'Bright Induction Fry Pan',
                'subtitle' => 'Versatile Deep Fry Pan for Searing, Shallow Frying & Sauces',
                'category' => 'frypan',
                'category_name' => 'Fry Pan & Saute Pan',
                'material' => 'Induction Multi-Clad Non-Stick',
                'price' => 1420,
                'original_price' => 1800,
                'badge' => 'All-Rounder',
                'accent_color' => '#4C5462',
                'accent_tag' => 'Daily Essential',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/07/fry-pan.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/fry-pan.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/fry-pan-with-glass-lid.jpg'
                ],
                'model_key' => 'frypan',
                'diameter' => '26 cm (2.1 Litre)',
                'weight' => '1.05 kg',
                'thickness' => '3.0 mm',
                'compatibility' => 'Induction, Gas, Electric',
                'description' => 'High-capacity fry pan engineered for versatile Indian stir-fries, cutlet preparation, and tempering spices with high thermal control.',
                'benefits' => [
                    'Induction friendly magnetic bottom plate',
                    'Deep sidewalls prevent oil splatters',
                    'Comfortable stay-cool handle'
                ],
                'layers' => [
                    ['title' => 'Alloy Body', 'desc' => 'Seamless heat flow eliminates hot spots.']
                ],
                'rating' => 4.89,
                'reviews_count' => 152,
                'in_stock' => true,
            ],
            [
                'id' => 8,
                'slug' => 'square-grill-pan-alu-casting',
                'name' => 'Square Grill Pan (Aluminium Casting) - Unique Series',
                'subtitle' => 'Heavy Cast Ribs for Authentic Barbeque Char Marks & Fat Drainage',
                'category' => 'frypan',
                'category_name' => 'Fry Pan & Saute Pan',
                'material' => 'Die-Cast Heavy Aluminium',
                'price' => 1890,
                'original_price' => 2450,
                'badge' => 'Cast Series',
                'accent_color' => '#4C5462',
                'accent_tag' => 'Die-Cast Grill',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/07/SQUARE-GRILL-PAN-BIG-A.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/SQUARE-GRILL-PAN-BIG-A.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/TAPPER-GRILL-PAN-1.jpg'
                ],
                'model_key' => 'frypan',
                'diameter' => '28 x 28 cm Square',
                'weight' => '1.60 kg',
                'thickness' => '4.5 mm Cast Base',
                'compatibility' => 'Gas & Ceramic Tops',
                'description' => 'Heavy die-cast aluminium square grill pan. Elevated ridges drain away excess oils while imprinting appetizing charred restaurant-style grill lines onto paneer tikka, sandwiches, and kebabs.',
                'benefits' => [
                    'Heavy die-cast body retains heat for superior searing',
                    'High-profile ridges elevate food above dripping oils',
                    'Corner pour spouts for safe removal of excess fat'
                ],
                'layers' => [
                    ['title' => 'Cast Thermal Body', 'desc' => 'Uniform radiant cast aluminium holds intense heat.']
                ],
                'rating' => 4.95,
                'reviews_count' => 218,
                'in_stock' => true,
            ],
            [
                'id' => 9,
                'slug' => 'bright-hexa-grid-honeycomb-fry-pan',
                'name' => 'Bright Hexa-Grid Honeycomb Fry Pan (24cm)',
                'subtitle' => 'Tri-Ply Steel with Laser-Etched Hexagon Non-Stick Matrix & Metal-Spoon Safe',
                'category' => 'hexa',
                'category_name' => 'Hexa Cookware',
                'material' => 'Tri-Ply Steel with Hexa Grid',
                'price' => 2250,
                'original_price' => 2890,
                'badge' => 'New Launch',
                'accent_color' => '#FFB900',
                'accent_tag' => 'Metal Spoon Safe',
                'image' => '/images/bright_banner_gold.jpg',
                'images' => [
                    '/images/bright_banner_gold.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/fry-pan.jpg'
                ],
                'model_key' => 'frypan',
                'diameter' => '24 cm (1.8 Litre)',
                'weight' => '1.10 kg',
                'thickness' => '2.8 mm Tri-Ply Hexa',
                'compatibility' => 'Gas, Induction, Oven safe up to 260°C',
                'description' => 'Combines the searing capability of stainless steel with the slide of non-stick. The raised hexagonal stainless steel ridge shields the recessed non-stick valleys against scratches from metal spoons and spatulas.',
                'benefits' => [
                    'Laser-etched stainless honeycomb protects non-stick coating from scratches',
                    '100% safe to use with stainless steel spoons and turners',
                    'Cast stainless hollow handle stays cool on the stovetop',
                    'Dishwasher safe and effortless to wipe clean'
                ],
                'layers' => [
                    ['title' => 'Induction Magnetic Exterior', 'desc' => 'Mirror-finish stainless steel base for high-efficiency induction cooking.'],
                    ['title' => 'Full Clad Aluminium Core', 'desc' => 'Seamless thermal conductivity right across base and sidewalls.'],
                    ['title' => 'Hexa Laser Matrix Interior', 'desc' => 'Protective stainless steel peaks shielding ceramic valleys.']
                ],
                'rating' => 4.91,
                'reviews_count' => 195,
                'in_stock' => true,
            ],
            [
                'id' => 10,
                'slug' => 'deep-kadai-glass-lid-unique-series',
                'name' => 'Bright Deep Kadai with Glass Lid – Unique Series',
                'subtitle' => 'Heavy Base Deep Kadai with Tempered Glass Lid & Steam Vent',
                'category' => 'kadhai',
                'category_name' => 'Kadai',
                'material' => 'Heavy Gauge Non-Stick Kadai with Toughened Glass Lid',
                'price' => 1850,
                'original_price' => 2350,
                'badge' => 'Bestseller',
                'accent_color' => '#ED1C24',
                'accent_tag' => 'With Glass Lid',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/07/deep-kadai-3.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/deep-kadai-3.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/DEEP-KADAI-2.jpg',
                    '/images/bright_kadai.jpg'
                ],
                'model_key' => 'kadhai',
                'diameter' => '24 cm (2.5 Litre)',
                'weight' => '1.35 kg',
                'thickness' => '3.0 mm',
                'compatibility' => 'Gas & Ceramic Stovetops',
                'description' => 'Bright Unique Series Deep Kadai features steep sloping walls ideal for deep frying samosas and pooris, and simmering rich curries. Includes a shatter-resistant tempered glass lid to observe cooking.',
                'benefits' => [
                    'Tempered glass lid preserves moisture and cooking aromas',
                    '3-layer scratch-resistant non-stick inner surface',
                    'Dual stay-cool side handles riveted for safety'
                ],
                'layers' => [
                    ['title' => 'Heavy Thermal Base', 'desc' => 'Maintains oil temperature steady during deep frying.']
                ],
                'rating' => 4.93,
                'reviews_count' => 280,
                'in_stock' => true,
            ],
            [
                'id' => 11,
                'slug' => 'induction-deep-kadai',
                'name' => 'Bright Induction Deep Kadai',
                'subtitle' => 'Induction-Compatible Deep Wok for Rapid Boiling & Sautéing',
                'category' => 'kadhai',
                'category_name' => 'Kadai',
                'material' => 'Induction Bonded Aluminium',
                'price' => 1750,
                'original_price' => 2250,
                'badge' => 'Induction Base',
                'accent_color' => '#4C5462',
                'accent_tag' => 'Induction Ready',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/07/deep-kadai.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/deep-kadai.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/DEEP-KADAI-2.jpg'
                ],
                'model_key' => 'kadhai',
                'diameter' => '26 cm (2.8 Litre)',
                'weight' => '1.20 kg',
                'thickness' => '3.0 mm',
                'compatibility' => 'Gas, Induction, Electric',
                'description' => 'Features a heavy induction bottom plate allowing quick heat transfer on modern induction cooktops as well as traditional gas burners.',
                'benefits' => [
                    'Precision bonded magnetic induction base',
                    'Sturdy dual handles with ergonomic finger rest',
                    'Food slides effortlessly with minimum cooking fat'
                ],
                'layers' => [
                    ['title' => 'Induction Base', 'desc' => 'Stainless plate provides immediate induction coupling.']
                ],
                'rating' => 4.89,
                'reviews_count' => 164,
                'in_stock' => true,
            ],
            [
                'id' => 12,
                'slug' => 'appachetty-classique-series',
                'name' => 'Appachetty – Classique Series',
                'subtitle' => 'Traditional Bowl-Shaped Pan with Lid for Authentic Soft-Center Appams',
                'category' => 'kadhai',
                'category_name' => 'Kadai',
                'material' => 'Non-Stick Aluminium with Lid',
                'price' => 1190,
                'original_price' => 1550,
                'badge' => 'Traditional',
                'accent_color' => '#ED1C24',
                'accent_tag' => 'With Lid',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/07/APPACHETTY-1.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/APPACHETTY-1.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/deep-kadai-3.jpg'
                ],
                'model_key' => 'kadhai',
                'diameter' => '210 mm',
                'weight' => '0.85 kg',
                'thickness' => '2.8 mm',
                'compatibility' => 'Gas Stovetop',
                'description' => 'Specialized curved bowl structure concentrates batter at the bottom for thick fluffy centers while spreading crisp lace-like edges around the perimeter. Comes complete with a snug-fitting lid.',
                'benefits' => [
                    'Deep rounded bowl shapes authentic Kerala-style appams',
                    'Fitted lid traps steam to cook batter without flipping',
                    'Reinforced stay-cool side handles'
                ],
                'layers' => [
                    ['title' => 'Curved Pan Body', 'desc' => 'Engineered radius for automatic batter settling.']
                ],
                'rating' => 4.90,
                'reviews_count' => 142,
                'in_stock' => true,
            ],
            [
                'id' => 13,
                'slug' => 'multi-purpose-kadai-induction-base',
                'name' => 'Multi Purpose Kadai (Induction Base)',
                'subtitle' => 'Hard Anodized All-Rounder Kadai with Heavy Riveted Handles',
                'category' => 'kadhai',
                'category_name' => 'Kadai',
                'material' => 'Hard Anodized Aluminium with Induction Base',
                'price' => 2150,
                'original_price' => 2790,
                'badge' => 'Hard Anodized',
                'accent_color' => '#4C5462',
                'accent_tag' => 'Heavy Anodized',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/08/multi-purposr-kadai.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/multi-purposr-kadai.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/MULTI-KADAI.jpg'
                ],
                'model_key' => 'kadhai',
                'diameter' => '26 cm (3.2 Litre)',
                'weight' => '1.55 kg',
                'thickness' => '3.5 mm Hard Anodized',
                'compatibility' => 'Gas & Induction Compatible',
                'description' => 'Tough electrolytic hard-anodized surface that never pits or scratches, combined with an induction magnetic plate for universal cooktop versatility.',
                'benefits' => [
                    'Extra-hard anodized surface is safe with metal ladles',
                    'Non-toxic and non-reactive with acidic tomato gravies',
                    '5 Years Warranty'
                ],
                'layers' => [
                    ['title' => 'Induction Armor', 'desc' => 'Bonded stainless bottom disc.'],
                    ['title' => 'Hard Anodized Body', 'desc' => 'Diamond-hard surface 2x stronger than steel.']
                ],
                'rating' => 4.94,
                'reviews_count' => 205,
                'in_stock' => true,
            ],
            [
                'id' => 14,
                'slug' => 'appam-patra-12-gold-700-gms',
                'name' => 'Appam Patra - 12 Cavities (Gold Series)',
                'subtitle' => '700 Gram Heavy Gauge Paniyaram Pan with Stainless Steel Lid',
                'category' => 'appam',
                'category_name' => 'Appam Series',
                'material' => 'Heavy Aluminium with Non-Stick Cavities',
                'price' => 950,
                'original_price' => 1250,
                'badge' => 'Gold Series',
                'accent_color' => '#FFB900',
                'accent_tag' => '12 Cavities',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/07/GOLD-SERIES-APPAM-A.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/GOLD-SERIES-APPAM-A.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/appam-product-new3.jpg'
                ],
                'model_key' => 'tawa',
                'diameter' => '24 cm (12 Cavities)',
                'weight' => '0.70 kg',
                'thickness' => 'Heavy Gauge',
                'compatibility' => 'Gas Stovetop',
                'description' => 'Bright Gold Series 12-cavity appam patra for preparing authentic south-Indian paniyaram, unniyappam, and vegetable bite snacks with golden crispy exteriors and soft centers.',
                'benefits' => [
                    '12 hemispherical cavities with uniform radiant heating',
                    'Includes stainless steel lid with center knob',
                    'Non-stick finish allows easy turning with wooden skewers'
                ],
                'layers' => [
                    ['title' => 'Cast Cavity Base', 'desc' => 'Even heat to all 12 cups simultaneously.']
                ],
                'rating' => 4.91,
                'reviews_count' => 310,
                'in_stock' => true,
            ],
            [
                'id' => 15,
                'slug' => 'appam-patra-ss-rod-with-lid-12-cavities',
                'name' => 'Appam Patra S.S. Rod with Lid (12 Cavities)',
                'subtitle' => 'Reinforced Stainless Rod Construction with Heavy Gauge Body',
                'category' => 'appam',
                'category_name' => 'Appam Series',
                'material' => 'Aluminium with Stainless Steel Support Rod',
                'price' => 890,
                'original_price' => 1190,
                'badge' => 'Reinforced',
                'accent_color' => '#ED1C24',
                'accent_tag' => 'SS Rod Handle',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/07/appam-product-new3.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/appam-product-new3.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/appam-product-new1.jpg'
                ],
                'model_key' => 'tawa',
                'diameter' => '24 cm (12 Cavities)',
                'weight' => '0.65 kg',
                'thickness' => 'Standard Gauge',
                'compatibility' => 'Gas Stovetop',
                'description' => 'Features high-tensile stainless steel rod handles that stay cool on open gas trivets, paired with high-release non-stick coated cavities.',
                'benefits' => [
                    'Reinforced stainless steel side rod handles',
                    'Snug stainless steel lid for fast steam baking',
                    'Effortless release with just a single drop of ghee per cup'
                ],
                'layers' => [
                    ['title' => 'Deep Molded Cavities', 'desc' => 'Precise semi-spherical molds for round appams.']
                ],
                'rating' => 4.88,
                'reviews_count' => 188,
                'in_stock' => true,
            ],
            [
                'id' => 16,
                'slug' => 'grill-toaster',
                'name' => 'Bright Grill Toaster',
                'subtitle' => 'Direct Stovetop Sandwich Toaster with Deep Ribbed Grill Plates',
                'category' => 'toaster',
                'category_name' => 'Toaster Series',
                'material' => 'Die-Cast Aluminium with Non-Stick Coating',
                'price' => 720,
                'original_price' => 950,
                'badge' => 'Snack Maker',
                'accent_color' => '#ED1C24',
                'accent_tag' => 'Crisp Grill Lines',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/08/grill-toaster.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/grill-toaster.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/gas-toaster.jpg'
                ],
                'model_key' => 'tawa',
                'diameter' => 'Standard Sandwich Size',
                'weight' => '0.55 kg',
                'thickness' => 'Die-Cast',
                'compatibility' => 'Gas Stoves',
                'description' => 'Create golden, crunchy café-style grilled cheese sandwiches directly on your gas flame. Long heat-resistant handles keep hands protected while the locking latch compresses fillings securely.',
                'benefits' => [
                    'Interlocking clasp seals sandwich edges tightly',
                    'Ribbed grill plates impart restaurant-style char marks',
                    'Non-stick interior prevents cheese from burning to plates'
                ],
                'layers' => [
                    ['title' => 'Cast Clamshell', 'desc' => 'Dual interlocking plates seal sandwich edges cleanly.']
                ],
                'rating' => 4.90,
                'reviews_count' => 245,
                'in_stock' => true,
            ],
            [
                'id' => 17,
                'slug' => 'gas-toaster',
                'name' => 'Bright Gas Toaster',
                'subtitle' => 'Classic Flat Stovetop Sandwich Press with Heat Deflector Handles',
                'category' => 'toaster',
                'category_name' => 'Toaster Series',
                'material' => 'Die-Cast Aluminium Non-Stick',
                'price' => 590,
                'original_price' => 790,
                'badge' => 'Budget Choice',
                'accent_color' => '#4C5462',
                'accent_tag' => 'Quick Toast',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/07/gas-toaster.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/gas-toaster.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/grill-toaster.jpg'
                ],
                'model_key' => 'tawa',
                'diameter' => 'Standard Sandwich Size',
                'weight' => '0.48 kg',
                'thickness' => 'Die-Cast',
                'compatibility' => 'Gas Flame',
                'description' => 'Lightweight, portable sandwich maker for everyday breakfast. Toasts bread to crisp perfection in under 3 minutes over gentle flame.',
                'benefits' => [
                    'Fast 2-minute stovetop sandwich preparation',
                    'Heat-insulated handles with secure latch ring',
                    'Effortless to wipe clean'
                ],
                'layers' => [
                    ['title' => 'Flat Press Plates', 'desc' => 'Spreads heat evenly across bread crust.']
                ],
                'rating' => 4.86,
                'reviews_count' => 160,
                'in_stock' => true,
            ],
            [
                'id' => 18,
                'slug' => 'bright-triply-stainless-steel-pressure-cooker',
                'name' => 'Bright Tri-Ply Stainless Steel Pressure Cooker (3L / 5L)',
                'subtitle' => 'Outer Lid S.A.S Body with Precision Whistle Weight & Dual Safety Valves',
                'category' => 'cooker',
                'category_name' => 'Pressure Cooker',
                'material' => 'S.A.S Tri-Ply Stainless Steel',
                'price' => 3190,
                'original_price' => 3990,
                'badge' => 'Chef Choice',
                'accent_color' => '#ED1C24',
                'accent_tag' => '3L / 5L S.A.S',
                'image' => '/images/bright_banner_anodized.jpg',
                'images' => [
                    '/images/bright_banner_anodized.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/BRIGHT-MARVEL-COOKER-3-LTR-1.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/BRIGHT-POPULAR-5-LTR-COOKER-1.jpg'
                ],
                'model_key' => 'cooker',
                'diameter' => '3.0 Litre Capacity',
                'weight' => '2.15 kg',
                'thickness' => '3.0 mm Tri-Ply clad',
                'compatibility' => 'Gas, Induction, Radiant, Halogen',
                'description' => 'Next-generation energy-saving Tri-Ply pressure cooker. Cooks up to 40% faster than conventional cookers while retaining all vital nutrients. The 304 food-grade stainless steel interior prevents any food discoloration or metallic taste.',
                'benefits' => [
                    'Precision-weighted stainless whistle valve with controlled steam release',
                    'Encapsulated Tri-Ply bottom prevents dal and rice from scorching at base',
                    'Secondary metallic safety release plug and gasket release system (GRS)',
                    'Heavy-duty Bakelite handles with heat-deflector flame guards',
                    '5 Years Bright Home Manufacturer Warranty'
                ],
                'layers' => [
                    ['title' => 'SS 430 Magnetic Base', 'desc' => 'Induction responsive outer shell resistant to scratches and impact.'],
                    ['title' => 'Pure Aluminium Core', 'desc' => 'Prevents hotspots, cooking lentils and biryanis perfectly without burning.'],
                    ['title' => 'SS 304 Food Grade Inner', 'desc' => 'Zero chemical leaching, 100% hygienic and easy to sterilize.']
                ],
                'rating' => 4.95,
                'reviews_count' => 264,
                'in_stock' => true,
            ],
            [
                'id' => 19,
                'slug' => 'marvel-5-ltr-cooker',
                'name' => 'Bright Marvel 5 Ltr Hard-Anodized Pressure Cooker',
                'subtitle' => 'Heavy Hard-Anodized Outer Lid Cooker with Flame Proof Handles',
                'category' => 'cooker',
                'category_name' => 'Pressure Cooker',
                'material' => 'Hard Anodized Virgin Aluminium',
                'price' => 2650,
                'original_price' => 3350,
                'badge' => 'Heavy Duty',
                'accent_color' => '#4C5462',
                'accent_tag' => '5 Litre Capacity',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/08/BRIGHT-MARVEL-COOKER-5-LTR.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/BRIGHT-MARVEL-COOKER-5-LTR.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/BRIGHT-MARVEL-COOKER-3-LTR-1.jpg'
                ],
                'model_key' => 'cooker',
                'diameter' => '5.0 Litre',
                'weight' => '2.30 kg',
                'thickness' => '3.5 mm Hard Anodized',
                'compatibility' => 'Gas & Traditional Stovetops',
                'description' => 'Dark obsidian hard-anodized surface absorbs heat faster than plain aluminium, reducing cooking time while resisting scratches from metal ladles.',
                'benefits' => [
                    'Hard anodized body will not corrode, tarnish, or react with foods',
                    'Controlled Gasket Release System for failsafe pressure relief',
                    'Heavy-gauge virgin aluminium body withstands extreme internal pressures'
                ],
                'layers' => [
                    ['title' => 'Hard Anodized Shell', 'desc' => 'Rapid heat absorption cuts cooking fuel consumption.']
                ],
                'rating' => 4.92,
                'reviews_count' => 210,
                'in_stock' => true,
            ],
            [
                'id' => 20,
                'slug' => 'popular-5-ltr-cooker',
                'name' => 'Bright Popular 5 Ltr Hard-Anodized Pressure Cooker',
                'subtitle' => 'Reliable Outer Lid Daily Cooker with Long-Life Gasket',
                'category' => 'cooker',
                'category_name' => 'Pressure Cooker',
                'material' => 'Hard Anodized Aluminium',
                'price' => 2450,
                'original_price' => 3100,
                'badge' => 'Value Pick',
                'accent_color' => '#ED1C24',
                'accent_tag' => 'Popular 5L',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/08/BRIGHT-POPULAR-5-LTR-COOKER-1.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/BRIGHT-POPULAR-5-LTR-COOKER-1.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2021/08/BRIGHT-POPULAR-3-LTR-COOKER-1.jpg'
                ],
                'model_key' => 'cooker',
                'diameter' => '5.0 Litre',
                'weight' => '2.10 kg',
                'thickness' => '3.25 mm',
                'compatibility' => 'Gas Cooktop',
                'description' => 'Bright Popular Series is trusted by thousands of Indian households for preparing everyday dal, rice, mutton, and vegetable biryanis safely and consistently.',
                'benefits' => [
                    'Lead-free safety valve with fusible alloy trigger',
                    'Double screw handles that will never loosen with age',
                    'Food grade food contact surface'
                ],
                'layers' => [
                    ['title' => 'Durable Base', 'desc' => 'Uniform heat spread prevents scorching.']
                ],
                'rating' => 4.90,
                'reviews_count' => 195,
                'in_stock' => true,
            ],
            [
                'id' => 21,
                'slug' => 'magic-bullet-15-pcs-450-w',
                'name' => 'Bright Magic Bullet (15 Pcs) 450 W Mixer Grinder',
                'subtitle' => 'Compact High-Torque Multi-Cup Blender with Blending & Cross Blades',
                'category' => 'mixers',
                'category_name' => 'Mixers New',
                'material' => 'ABS Polymer & Stainless Steel Blades',
                'price' => 2890,
                'original_price' => 3690,
                'badge' => 'Complete 15-Pc Set',
                'accent_color' => '#ED1C24',
                'accent_tag' => '15 Pc Set',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2024/06/BRIGHT-MAGIC-BULLET-MIXER-15-PCS-SET.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2024/06/BRIGHT-MAGIC-BULLET-MIXER-15-PCS-SET.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2024/06/bullet.jpg'
                ],
                'model_key' => 'cooker',
                'diameter' => '15 Piece Comprehensive Kit',
                'weight' => '2.60 kg',
                'thickness' => 'Unbreakable Cups',
                'compatibility' => '230V AC ~ 50Hz Standard Household Outlet',
                'description' => 'The complete 15-piece Magic Bullet system chops, mixes, blends, whips, and grinds in 10 seconds or less. Comes with multiple cups, flip-top travel lids, stay-fresh resealable lids, and party mugs.',
                'benefits' => [
                    'High-speed 450W cyclonic motor breaks down cell walls of fruits and vegetables',
                    'Stainless steel extractor cross blades and milling flat blade',
                    'BPA-free dishwasher-safe cups with to-go sipping rings'
                ],
                'layers' => [
                    ['title' => 'Cyclonic Power Base', 'desc' => 'Delivers up to 20,000 RPM high torque.'],
                    ['title' => 'Nutrient Extractor Blade', 'desc' => 'Hardened 304 steel blades pulverize seeds and skins.']
                ],
                'rating' => 4.94,
                'reviews_count' => 320,
                'in_stock' => true,
            ],
            [
                'id' => 22,
                'slug' => 'nutri-bullet-2-pcs-450-w',
                'name' => 'Bright Nutri Bullet (2 Pcs) 450 W High-Speed Blender',
                'subtitle' => 'Personal Nutrition Extractor with Heavy Extraction Blade',
                'category' => 'mixers',
                'category_name' => 'Mixers New',
                'material' => 'Food Grade Polycarbonate & Stainless Steel',
                'price' => 2290,
                'original_price' => 2890,
                'badge' => 'Daily Smoothie',
                'accent_color' => '#FFB900',
                'accent_tag' => '450W Motor',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2024/06/NUTRI-BULLET-1.png',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2024/06/NUTRI-BULLET-1.png',
                    'https://brighthomeappliances.in/wp-content/uploads/2024/06/nutri-bullet-2-orange.jpg'
                ],
                'model_key' => 'cooker',
                'diameter' => 'Tall Cup (700ml)',
                'weight' => '1.80 kg',
                'thickness' => 'Heavy Duty ABS',
                'compatibility' => '230V AC Household Outlet',
                'description' => 'Engineered for healthy lifestyle enthusiasts. Effortlessly pulverizes leafy greens, chia seeds, frozen berries, and protein shakes in seconds.',
                'benefits' => [
                    '450-watt heavy torque motor base',
                    'Easy push-and-twist hands-free operation',
                    'Compact countertop footprint takes minimal kitchen space'
                ],
                'layers' => [
                    ['title' => 'Cyclonic Motor Drive', 'desc' => 'Spins ingredients into vortex for ultra-smooth texture.']
                ],
                'rating' => 4.91,
                'reviews_count' => 198,
                'in_stock' => true,
            ],
            [
                'id' => 23,
                'slug' => 'crystal-550-w-mixer',
                'name' => 'Bright Crystal 550 W Heavy Duty Mixer Grinder',
                'subtitle' => '100% Copper Motor with 3 Stainless Steel Jars & Overload Protection',
                'category' => 'mixers',
                'category_name' => 'Mixers New',
                'material' => 'High-Grade Shockproof ABS & Stainless Steel Jars',
                'price' => 2950,
                'original_price' => 3800,
                'badge' => 'Power Performer',
                'accent_color' => '#ED1C24',
                'accent_tag' => '550W Copper Motor',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2024/06/BRIGHT-CRYSTAL-MIXER.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2024/06/BRIGHT-CRYSTAL-MIXER.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2024/06/BRIGHT-GOLDY-MIXER.jpg'
                ],
                'model_key' => 'cooker',
                'diameter' => '3 Jars (Liquidizing, Grinding, Chutney)',
                'weight' => '3.80 kg',
                'thickness' => 'Heavy Gauge SS Jars',
                'compatibility' => '230V AC ~ 50Hz',
                'description' => 'Bright Crystal 550W Mixer Grinder is custom built for demanding Indian grinding chores: stubborn dried turmeric, sambar masalas, and fluffy idli-vada batters.',
                'benefits' => [
                    '100% copper wound motor with thermal overload circuit breaker',
                    '3 hygienic mirror-finish stainless steel jars with silicone dome lids',
                    'Rotary 3-speed selector with pulse switch for precision control',
                    '2 Years Comprehensive Manufacturer Warranty'
                ],
                'layers' => [
                    ['title' => 'Copper Motor Core', 'desc' => 'High torque motor with overload protection.'],
                    ['title' => 'Heavy SS 304 Jars', 'desc' => 'Laser-balanced multi-functional stainless blades.']
                ],
                'rating' => 4.96,
                'reviews_count' => 345,
                'in_stock' => true,
            ],
            [
                'id' => 24,
                'slug' => 'bright-hand-blender-turbo',
                'name' => 'Bright Turbo 300W Hand Blender',
                'subtitle' => 'Slim Ergonomic Immersion Blender with Stainless Steel Stem & Whisker',
                'category' => 'blenders',
                'category_name' => 'Blenders New',
                'material' => 'Stainless Steel Stem & ABS Body',
                'price' => 1390,
                'original_price' => 1790,
                'badge' => 'Turbo Blend',
                'accent_color' => '#ED1C24',
                'accent_tag' => '300W Turbo',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2024/06/bullet.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2024/06/bullet.jpg',
                    'https://brighthomeappliances.in/wp-content/uploads/2024/06/EON-1.jpg'
                ],
                'model_key' => 'cooker',
                'diameter' => 'Immersion Stick 38cm',
                'weight' => '0.75 kg',
                'thickness' => 'Food Grade SS Stem',
                'compatibility' => '230V AC standard plug',
                'description' => 'Blend boiling soups, purees, milkshakes, and dal directly inside your cooking pots without having to cool and transfer liquids.',
                'benefits' => [
                    'Heat-resistant surgical stainless steel blending stem',
                    'Dual speed control with soft-touch buttons',
                    'Anti-splash blade guard prevents mess on kitchen tiles'
                ],
                'layers' => [
                    ['title' => 'Stainless Blending Shaft', 'desc' => 'Submersible in boiling hot gravies safely.']
                ],
                'rating' => 4.87,
                'reviews_count' => 128,
                'in_stock' => true,
            ],
            [
                'id' => 25,
                'slug' => 'bright-kitchen-gift-set-3pc',
                'name' => 'Bright Executive 3-Piece Cookware Gift Set',
                'subtitle' => 'Complete Kitchen Starter: Deep Kadai with Lid + Dosa Tawa + Fry Pan',
                'category' => 'gift-set',
                'category_name' => 'Gift Set',
                'material' => 'Multi-Clad Heavy Non-Stick Set',
                'price' => 3490,
                'original_price' => 4600,
                'badge' => 'Gift Edition',
                'accent_color' => '#ED1C24',
                'accent_tag' => '3-Pc Festive Box',
                'image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/07/Cat-2-4.jpg',
                'images' => [
                    'https://brighthomeappliances.in/wp-content/uploads/2021/07/Cat-2-4.jpg',
                    '/images/bright_banner_gold.jpg',
                    '/images/bright_kadai.jpg'
                ],
                'model_key' => 'kadhai',
                'diameter' => '3 Piece Boxed Set',
                'weight' => '3.90 kg',
                'thickness' => 'Heavy Gauge',
                'compatibility' => 'Gas & Induction Friendly',
                'description' => 'The quintessential wedding, housewarming, and festive gift package. Contains Bright\'s top three kitchen essentials: 24cm Deep Kadai with Glass Lid, 28cm Dosa Tawa, and 24cm Fry Pan in a luxury presentation box.',
                'benefits' => [
                    'Includes all 3 fundamental everyday cookware items',
                    'Elegantly packaged in premium full-color presentation gift box',
                    'Backed by 5-Year Comprehensive Warranty across all 3 units'
                ],
                'layers' => [
                    ['title' => 'Triple Kitchen Set', 'desc' => 'Coordinated aesthetic and matched culinary performance.']
                ],
                'rating' => 4.97,
                'reviews_count' => 380,
                'in_stock' => true,
            ]
        ];
    }

    /**
     * Get active products list (automatically enriched for backward compatibility)
     */
    public static function getProducts(): array
    {
        if (isset(self::$memoryCache['products'])) {
            return self::$memoryCache['products'];
        }

        $path = self::getProductsPath();
        $raw = null;
        if (File::exists($path)) {
            $data = json_decode(File::get($path), true);
            if (is_array($data) && count($data) > 0) {
                $raw = $data;
            }
        }
        if ($raw === null) {
            $raw = self::getDefaultProducts();
        }

        return self::$memoryCache['products'] = array_values(array_map([self::class, 'enrichProduct'], $raw));
    }

    /**
     * Enrich a product record with structured category, subcategory, series,
     * product_type, certification, coating, and size variant fields without
     * altering or duplicating existing records.
     */
    public static function enrichProduct(array $product): array
    {
        $id = (int) ($product['id'] ?? 0);
        $name = (string) ($product['name'] ?? '');
        $nameLower = strtolower($name);
        $matLower = strtolower((string) ($product['material'] ?? ''));
        $compatLower = strtolower((string) ($product['compatibility'] ?? ''));
        $rawCat = (string) ($product['category'] ?? 'non-stick');

        // Legacy category slug -> normalized main category + vessel subcategory
        $legacyMap = [
            'sas-cookware' => ['category' => 'tri-ply', 'subcategory' => 'kadhai'],
            'hexa' => ['category' => 'non-stick', 'subcategory' => 'hexa', 'secondary' => ['tri-ply', 'frypan']],
            'tawa' => ['category' => 'non-stick', 'subcategory' => 'tawa'],
            'frypan' => ['category' => 'non-stick', 'subcategory' => 'frypan'],
            'kadhai' => ['category' => 'non-stick', 'subcategory' => 'kadhai'],
            'appam' => ['category' => 'non-stick', 'subcategory' => 'appam'],
            'toaster' => ['category' => 'non-stick', 'subcategory' => 'toaster'],
            'cooker' => ['category' => 'hard-anodised', 'subcategory' => 'cooker'],
            'mixers' => ['category' => 'mixers', 'subcategory' => 'mixers'],
            'blenders' => ['category' => 'blenders', 'subcategory' => 'blenders'],
            'gift-set' => ['category' => 'gift-set', 'subcategory' => 'gift-set'],
        ];

        $category = $rawCat;
        $subcategory = $product['subcategory'] ?? null;
        $secondaryCategories = is_array($product['secondary_categories'] ?? null)
            ? $product['secondary_categories']
            : [];

        if (isset($legacyMap[$rawCat])) {
            $category = $legacyMap[$rawCat]['category'];
            $subcategory = $subcategory ?: $legacyMap[$rawCat]['subcategory'];
            foreach (($legacyMap[$rawCat]['secondary'] ?? []) as $sec) {
                if (!in_array($sec, $secondaryCategories, true)) {
                    $secondaryCategories[] = $sec;
                }
            }
        }

        // Refine material line classification for legacy records without explicit override
        if (!in_array($rawCat, ['non-stick', 'hard-anodised', 'tri-ply'], true)) {
            if (str_contains($nameLower, 'tri-ply') || str_contains($nameLower, 's.a.s') || str_contains($matLower, 'tri-ply')) {
                if (str_contains($nameLower, 'hexa') || str_contains($matLower, 'hexa')) {
                    $category = 'non-stick';
                    if (!in_array('tri-ply', $secondaryCategories, true)) {
                        $secondaryCategories[] = 'tri-ply';
                    }
                } else {
                    $category = 'tri-ply';
                }
            } elseif (str_contains($nameLower, 'hard-anodized') || str_contains($nameLower, 'hard anodised') || str_contains($matLower, 'hard anodized')) {
                $category = 'hard-anodised';
            }

            if ($rawCat === 'cooker' && !in_array('cooker', $secondaryCategories, true)) {
                $secondaryCategories[] = 'cooker';
            }
        }

        if (empty($subcategory)) {
            $subcategory = $category;
        }

        // Infer series from name/badge if not explicitly set
        $series = $product['series'] ?? '';
        if (empty($series)) {
            if (str_contains($nameLower, 'gold series')) {
                $series = 'Gold Series';
            } elseif (str_contains($nameLower, 'hexa')) {
                $series = 'Hexa Series';
            } elseif (str_contains($nameLower, 'unique series')) {
                $series = 'Unique Series';
            } elseif (str_contains($nameLower, 'classique series')) {
                $series = 'Classique Series';
            } elseif (str_contains($nameLower, 's.a.s') || str_contains($nameLower, 'tri-ply')) {
                $series = 'S.A.S Tri-Ply Series';
            } elseif (str_contains($nameLower, 'marvel')) {
                $series = 'Marvel Series';
            } elseif (str_contains($nameLower, 'popular')) {
                $series = 'Popular Series';
            } elseif (str_contains($nameLower, 'appam')) {
                $series = 'Appam Series';
            } elseif (str_contains($nameLower, 'toaster')) {
                $series = 'Toaster Series';
            } elseif (str_contains($nameLower, 'magic bullet')) {
                $series = 'Magic Series';
            } elseif (str_contains($nameLower, 'nutri bullet')) {
                $series = 'Nutri Series';
            } elseif (str_contains($nameLower, 'crystal')) {
                $series = 'Crystal Series';
            } elseif (str_contains($nameLower, 'turbo')) {
                $series = 'Turbo Series';
            } elseif (str_contains($nameLower, 'executive') || $category === 'gift-set') {
                $series = 'Executive Series';
            } else {
                $series = 'Classic Series';
            }
        }

        // Infer product_type if not explicitly set
        $productType = $product['product_type'] ?? '';
        if (empty($productType)) {
            if (str_contains($nameLower, 'deep kadai')) {
                $productType = 'Deep Kadai';
            } elseif (str_contains($nameLower, 'casserole')) {
                $productType = 'Casserole';
            } elseif (str_contains($nameLower, 'handi')) {
                $productType = 'Handi';
            } elseif (str_contains($nameLower, 'kadai') || str_contains($nameLower, 'appachetty')) {
                $productType = 'Kadai';
            } elseif (str_contains($nameLower, 'concave tawa') || str_contains($nameLower, 'concave dosa')) {
                $productType = 'Concave Tawa';
            } elseif (str_contains($nameLower, 'super flat tawa') || str_contains($nameLower, 'flat tawa')) {
                $productType = 'Flat Tawa';
            } elseif (str_contains($nameLower, 'dosa tawa')) {
                $productType = 'Dosa Tawa';
            } elseif (str_contains($nameLower, 'grill pan')) {
                $productType = 'Grill Pan';
            } elseif (str_contains($nameLower, 'fry pan') || str_contains($nameLower, 'saute')) {
                $productType = 'Fry Pan';
            } elseif (str_contains($nameLower, 'appam')) {
                $productType = 'Appam Patra';
            } elseif (str_contains($nameLower, 'toaster')) {
                $productType = 'Toaster';
            } elseif (str_contains($nameLower, 'pressure cooker')) {
                $productType = 'Pressure Cooker';
            } elseif (str_contains($nameLower, 'mixer') || str_contains($nameLower, 'magic bullet') || str_contains($nameLower, 'nutri bullet')) {
                $productType = 'Mixer Grinder';
            } elseif (str_contains($nameLower, 'blender')) {
                $productType = 'Hand Blender';
            } elseif ($category === 'gift-set') {
                $productType = 'Gift Set';
            } else {
                $productType = 'Cookware';
            }
        }

        // Induction compatibility flag
        $inductionCompatible = array_key_exists('induction_compatible', $product)
            ? (bool) $product['induction_compatible']
            : (str_contains($compatLower, 'induction') || str_contains($nameLower, 'induction') || str_contains($matLower, 'ss430') || str_contains($matLower, 'tri-ply'));

        // Category display name mapped to main category
        $catDisplayNames = [
            'non-stick' => 'Non-Stick',
            'hard-anodised' => 'Hard Anodised',
            'tri-ply' => 'Tri-Ply',
            'cooker' => 'Pressure Cooker',
            'mixers' => 'Mixers New',
            'blenders' => 'Blenders New',
            'gift-set' => 'Gift Set',
        ];
        $categoryName = $catDisplayNames[$category] ?? ($product['category_name'] ?? ucfirst($category));

        // Verified ISO & applicable material certifications
        $isoCertified = array_key_exists('iso_certified', $product) ? (bool) $product['iso_certified'] : true;
        $certifications = $product['certifications'] ?? [];
        if (empty($certifications)) {
            if ($isoCertified) {
                $certifications[] = 'ISO 9001:2015';
            }
            if ($category === 'tri-ply' || in_array('tri-ply', $secondaryCategories, true)) {
                $certifications[] = 'Food Grade SS 304';
            }
            if ($category === 'non-stick') {
                $certifications[] = 'PFOA-Free Non-Stick';
            }
            if ($category === 'hard-anodised') {
                $certifications[] = 'Virgin Aluminium';
            }
            if ($inductionCompatible) {
                $certifications[] = 'Induction Ready';
            }
        }

        // Coating details for coated / non-stick products
        $coatingDetails = $product['coating_details'] ?? null;
        if ($coatingDetails === null && $category === 'non-stick') {
            if ($series === 'Hexa Series') {
                $coatingDetails = [
                    'technology' => 'Laser-Etched Hexa Honeycomb Matrix + German Non-Stick Valleys',
                    'layers_count' => 3,
                    'pfoa_free' => true,
                    'metal_spoon_safe' => true,
                    'summary' => 'Raised stainless steel hexagonal ridges shield the recessed German non-stick coating from metal utensils while preserving easy food release.',
                ];
            } elseif ($series === 'Gold Series') {
                $coatingDetails = [
                    'technology' => 'Gold Series Multi-Coat Mineral Non-Stick System',
                    'layers_count' => 3,
                    'pfoa_free' => true,
                    'metal_spoon_safe' => false,
                    'summary' => 'Multi-layered mineral-reinforced non-stick surface over a heavy-gauge aluminium base for smooth dosa and appam release with minimal oil.',
                ];
            } else {
                $coatingDetails = [
                    'technology' => '3-Layer PFOA-Free Non-Stick Coating',
                    'layers_count' => 3,
                    'pfoa_free' => true,
                    'metal_spoon_safe' => false,
                    'summary' => 'Bonded primer, mid-coat reinforcement, and smooth release topcoat over virgin aluminium for low-oil cooking and quick cleanup.',
                ];
            }
        }

        $sku = !empty($product['sku'])
            ? (string) $product['sku']
            : 'BHA-' . strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $category), 0, 2)) . '-' . str_pad((string) $id, 3, '0', STR_PAD_LEFT);

        // Build size variants from actual product record if not already defined
        $variants = $product['variants'] ?? [];
        if (empty($variants) || !is_array($variants)) {
            $baseSize = (string) ($product['diameter'] ?? 'Standard');
            $basePrice = (float) ($product['price'] ?? 0);
            $baseOrig = (float) ($product['original_price'] ?? 0);
            $baseWeight = (string) ($product['weight'] ?? '');
            $baseImage = (string) ($product['image'] ?? '/images/bright_kadai.jpg');
            $baseStock = (bool) ($product['in_stock'] ?? true);

            $variants = [
                [
                    'id' => $sku . '-V1',
                    'size' => $baseSize,
                    'sku' => $sku,
                    'price' => $basePrice,
                    'original_price' => $baseOrig,
                    'weight' => $baseWeight,
                    'thickness' => (string) ($product['thickness'] ?? ''),
                    'image' => $baseImage,
                    'in_stock' => $baseStock,
                ],
            ];

            // Product 18 explicitly advertises "(3L / 5L)" in its title
            if ($id === 18 && !str_contains(strtolower($baseSize), '5.0')) {
                $variants[] = [
                    'id' => $sku . '-5L',
                    'size' => '5.0 Litre Capacity',
                    'sku' => $sku . '-5L',
                    'price' => $basePrice + 700,
                    'original_price' => $baseOrig > 0 ? $baseOrig + 850 : 0,
                    'weight' => '2.75 kg',
                    'thickness' => (string) ($product['thickness'] ?? '3.0 mm Tri-Ply clad'),
                    'image' => $baseImage,
                    'in_stock' => $baseStock,
                ];
            }
        }

        $product['category'] = $category;
        $product['category_name'] = $categoryName;
        $product['subcategory'] = $subcategory;
        $product['secondary_categories'] = array_values(array_unique($secondaryCategories));
        $product['series'] = $series;
        $product['product_type'] = $productType;
        $product['sku'] = $sku;
        $product['induction_compatible'] = $inductionCompatible;
        $product['iso_certified'] = $isoCertified;
        $product['certifications'] = array_values(array_unique($certifications));
        $product['coating_details'] = $coatingDetails;
        $product['variants'] = array_values($variants);
        $product['is_visible'] = array_key_exists('is_visible', $product) ? (bool) $product['is_visible'] : true;
        $product['show_on_home'] = array_key_exists('show_on_home', $product) ? (bool) $product['show_on_home'] : true;

        $customGst = null;
        if (array_key_exists('gst_custom_rate', $product) && $product['gst_custom_rate'] !== '' && $product['gst_custom_rate'] !== null) {
            $customGst = (float) $product['gst_custom_rate'];
        }
        $product['gst_custom_rate'] = $customGst;
        $product['gst_rate'] = self::resolveProductGstRate($product);

        return $product;
    }

    /**
     * Resolve effective GST rate (%) for a product from explicit product override,
     * category GST mapping, or electronics/non-stick rules.
     */
    public static function resolveProductGstRate(array $product, ?array $settings = null): float
    {
        if (array_key_exists('gst_custom_rate', $product) && $product['gst_custom_rate'] !== '' && $product['gst_custom_rate'] !== null) {
            return max(0.0, min(100.0, (float) $product['gst_custom_rate']));
        }

        $settings = $settings ?? self::getSettings();
        $catRates = $settings['gst_category_rates'] ?? [];
        $defaultRate = (float) ($settings['gst_default_rate'] ?? 12);

        $cat = strtolower((string) ($product['category'] ?? ''));
        $sub = strtolower((string) ($product['subcategory'] ?? ''));

        if ($cat !== '' && array_key_exists($cat, $catRates) && $catRates[$cat] !== '' && $catRates[$cat] !== null) {
            return (float) $catRates[$cat];
        }
        if ($sub !== '' && array_key_exists($sub, $catRates) && $catRates[$sub] !== '' && $catRates[$sub] !== null) {
            return (float) $catRates[$sub];
        }

        $text = strtolower(
            ($product['name'] ?? '') . ' ' .
            ($product['product_type'] ?? '') . ' ' .
            ($product['compatibility'] ?? '')
        );
        if (str_contains($text, 'mixer') || str_contains($text, 'blender') || str_contains($text, '230v') || str_contains($text, 'watt') || in_array($cat, ['mixers', 'blenders'], true)) {
            return (float) ($catRates['mixers'] ?? 18);
        }
        if ($cat === 'non-stick') {
            return (float) ($catRates['non-stick'] ?? 5);
        }

        return $defaultRate;
    }

    /**
     * Get the default featured product for the Home screen
     */
    public static function getDefaultHomeProduct(): ?array
    {
        $settings = self::getSettings();
        $defaultId = (int) ($settings['default_home_product_id'] ?? 9);
        $products = self::getProducts();

        foreach ($products as $p) {
            if ((int) ($p['id'] ?? 0) === $defaultId && !empty($p['is_visible'])) {
                return $p;
            }
        }
        foreach ($products as $p) {
            if (($p['slug'] ?? '') === 'bright-hexa-grid-honeycomb-fry-pan' && !empty($p['is_visible'])) {
                return $p;
            }
        }
        foreach ($products as $p) {
            if (!empty($p['is_visible'])) {
                return $p;
            }
        }
        return $products[0] ?? null;
    }

    /**
     * Set default home screen product by ID
     */
    public static function setDefaultHomeProduct(int $productId): bool
    {
        $product = self::findProduct($productId);
        if (!$product) {
            return false;
        }
        $gallery = !empty($product['images']) && is_array($product['images'])
            ? $product['images']
            : [$product['image'] ?? '/images/bright_banner_gold.jpg'];

        return self::saveSettings([
            'default_home_product_id' => (int) $product['id'],
            'hero_showcase_image' => $product['image'] ?? ($gallery[0] ?? '/images/bright_banner_gold.jpg'),
            'hero_gallery_images' => $gallery,
        ]);
    }

    /**
     * Filter and search products across all categories and series without duplicates
     */
    public static function filterAndSearchProducts(array $filters = []): array
    {
        $allProducts = self::getProducts();

        $category = trim((string) ($filters['category'] ?? 'all'));
        $subcategory = trim((string) ($filters['subcategory'] ?? 'all'));
        $series = trim((string) ($filters['series'] ?? 'all'));
        $productType = trim((string) ($filters['product_type'] ?? 'all'));
        $material = trim((string) ($filters['material'] ?? 'all'));
        $inductionOnly = filter_var($filters['induction'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $query = trim((string) ($filters['q'] ?? ($filters['search'] ?? '')));
        $sort = trim((string) ($filters['sort'] ?? ($query !== '' ? 'relevance' : 'featured')));
        $includeHidden = filter_var($filters['include_hidden'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $homeOnly = filter_var($filters['home_only'] ?? false, FILTER_VALIDATE_BOOLEAN);

        // Backward-compatible legacy category aliases
        if ($category === 'sas-cookware') {
            $category = 'tri-ply';
        } elseif ($category === 'induction-base') {
            $category = 'all';
            $inductionOnly = true;
        } elseif ($category === 'kadai-deep') {
            $category = 'kadhai';
        }

        $stopWords = ['and', 'or', 'the', 'with', 'for', 'of', 'in', 'a', 'an', '&'];
        $rawTokens = preg_split('/[\s,\-\/]+/', strtolower($query)) ?: [];
        $tokens = [];
        foreach ($rawTokens as $tok) {
            $tok = trim($tok);
            if ($tok === '' || in_array($tok, $stopWords, true)) {
                continue;
            }
            // Light singularization for cookware plurals
            if (strlen($tok) > 4 && str_ends_with($tok, 's')) {
                $tokens[] = substr($tok, 0, -1);
            } else {
                $tokens[] = $tok;
            }
        }
        $tokens = array_values(array_unique($tokens));
        $queryLower = strtolower($query);

        $seenIds = [];
        $matched = [];

        foreach ($allProducts as $product) {
            $pid = $product['id'] ?? null;
            if ($pid !== null && isset($seenIds[$pid])) {
                continue;
            }

            if (!$includeHidden && empty($product['is_visible'])) {
                continue;
            }
            if ($homeOnly && empty($product['show_on_home'])) {
                continue;
            }

            // Category filter (matches primary category, subcategory, or secondary_categories)
            if ($category !== '' && $category !== 'all') {
                $pCat = $product['category'] ?? '';
                $pSub = $product['subcategory'] ?? '';
                $pSec = $product['secondary_categories'] ?? [];
                $inCat = ($pCat === $category || $pSub === $category || in_array($category, $pSec, true));
                if (!$inCat) {
                    continue;
                }
            }

            // Subcategory filter
            if ($subcategory !== '' && $subcategory !== 'all') {
                $pSub = $product['subcategory'] ?? '';
                $pSec = $product['secondary_categories'] ?? [];
                if ($pSub !== $subcategory && !in_array($subcategory, $pSec, true)) {
                    continue;
                }
            }

            // Series filter
            if ($series !== '' && $series !== 'all') {
                $pSeries = $product['series'] ?? '';
                if (strtolower($pSeries) !== strtolower($series) && \Illuminate\Support\Str::slug($pSeries) !== strtolower($series)) {
                    continue;
                }
            }

            // Product type filter (supports Kadai & Deep grouping)
            if ($productType !== '' && $productType !== 'all') {
                $pType = strtolower($product['product_type'] ?? '');
                $reqType = strtolower($productType);
                if ($reqType === 'kadai-deep') {
                    if (!in_array($pType, ['kadai', 'deep kadai', 'casserole', 'handi'], true)) {
                        continue;
                    }
                } elseif ($pType !== $reqType && \Illuminate\Support\Str::slug($pType) !== \Illuminate\Support\Str::slug($reqType)) {
                    continue;
                }
            }

            // Material filter (legacy)
            if ($material !== '' && $material !== 'all') {
                if (!str_contains(strtolower($product['material'] ?? ''), strtolower($material))) {
                    continue;
                }
            }

            // Induction filter
            if ($inductionOnly && empty($product['induction_compatible'])) {
                continue;
            }

            // Search scoring across name, product_type, series, category, subcategory, material, subtitle, description, sku
            $score = 0;
            if (!empty($tokens)) {
                $nameText = strtolower($product['name'] ?? '');
                $typeText = strtolower($product['product_type'] ?? '');
                $seriesText = strtolower($product['series'] ?? '');
                $catText = strtolower(($product['category_name'] ?? '') . ' ' . ($product['category'] ?? '') . ' ' . ($product['subcategory'] ?? ''));
                // Include category display name for subcategory slug (e.g. tawa -> "Tawas and Griddles")
                if ($product['subcategory'] === 'tawa') {
                    $catText .= ' tawas and griddles tawa griddle';
                } elseif ($product['subcategory'] === 'kadhai') {
                    $catText .= ' kadai deep kadai casserole handi';
                } elseif ($product['subcategory'] === 'frypan') {
                    $catText .= ' fry pan saute pan skillet grill';
                }
                $extraText = strtolower(($product['subtitle'] ?? '') . ' ' . ($product['material'] ?? '') . ' ' . ($product['description'] ?? '') . ' ' . ($product['sku'] ?? ''));

                $haystack = $nameText . ' ' . $typeText . ' ' . $seriesText . ' ' . $catText . ' ' . $extraText;

                if ($queryLower !== '' && str_contains($nameText, $queryLower)) {
                    $score += 100;
                } elseif ($queryLower !== '' && str_contains($haystack, $queryLower)) {
                    $score += 60;
                }

                $matchedTokens = 0;
                foreach ($tokens as $tok) {
                    $tokenMatched = false;
                    if (str_contains($nameText, $tok)) {
                        $score += 30;
                        $tokenMatched = true;
                    }
                    if (str_contains($typeText, $tok)) {
                        $score += 25;
                        $tokenMatched = true;
                    }
                    if (str_contains($seriesText, $tok)) {
                        $score += 20;
                        $tokenMatched = true;
                    }
                    if (str_contains($catText, $tok)) {
                        $score += 15;
                        $tokenMatched = true;
                    }
                    if (str_contains($extraText, $tok)) {
                        $score += 8;
                        $tokenMatched = true;
                    }
                    if ($tokenMatched) {
                        $matchedTokens++;
                    }
                }

                if ($matchedTokens === 0) {
                    continue;
                }

                // Require all meaningful tokens when query isn't a category phrase like "Tawa and Griddles"
                if (count($tokens) > 1 && $matchedTokens < count($tokens)) {
                    // Allow OR matching for multi-type phrases like "Tawa Griddles" or "Kadai Handi"
                    $isCategoryPhrase = str_contains($catText, $tokens[0]) || str_contains($typeText, $tokens[0]);
                    if (!$isCategoryPhrase && $score < 30) {
                        continue;
                    }
                }
            }

            if ($pid !== null) {
                $seenIds[$pid] = true;
            }
            $product['_relevance_score'] = $score;
            $matched[] = $product;
        }

        // Sorting
        usort($matched, function ($a, $b) use ($sort) {
            return match ($sort) {
                'relevance' => ($b['_relevance_score'] ?? 0) <=> ($a['_relevance_score'] ?? 0)
                    ?: ($b['rating'] ?? 0) <=> ($a['rating'] ?? 0),
                'price_asc' => ($a['price'] ?? 0) <=> ($b['price'] ?? 0),
                'price_desc' => ($b['price'] ?? 0) <=> ($a['price'] ?? 0),
                'rating' => ($b['rating'] ?? 0) <=> ($a['rating'] ?? 0),
                'name_asc' => strcasecmp((string) ($a['name'] ?? ''), (string) ($b['name'] ?? '')),
                default => ($a['id'] ?? 0) <=> ($b['id'] ?? 0),
            };
        });

        return array_values($matched);
    }

    /**
     * Find single product by slug or id
     */
    public static function findProduct($identifier)
    {
        $products = self::getProducts();
        foreach ($products as $prod) {
            if ($prod['slug'] === $identifier || (is_numeric($identifier) && $prod['id'] == $identifier)) {
                return $prod;
            }
        }
        return null;
    }

    /**
     * Save product (create or update)
     */
    public static function saveProduct(array $productData): array
    {
        $products = self::getProducts();
        $id = $productData['id'] ?? null;

        if ($id) {
            foreach ($products as $key => $existing) {
                if ($existing['id'] == $id) {
                    $products[$key] = array_merge($existing, $productData);
                    self::saveProductsToFile($products);
                    return $products[$key];
                }
            }
        }

        // New product
        $maxId = 0;
        foreach ($products as $p) {
            if ($p['id'] > $maxId) $maxId = $p['id'];
        }
        $productData['id'] = $maxId + 1;
        if (empty($productData['slug'])) {
            $productData['slug'] = \Illuminate\Support\Str::slug($productData['name']);
        }
        $products[] = $productData;
        self::saveProductsToFile($products);
        return $productData;
    }

    /**
     * Delete product by ID
     */
    public static function deleteProduct(int $id): bool
    {
        $products = self::getProducts();
        $filtered = array_values(array_filter($products, fn($p) => $p['id'] != $id));
        return self::saveProductsToFile($filtered);
    }

    /**
     * Save raw product array to file
     */
    public static function saveProductsToFile(array $products): bool
    {
        $path = self::getProductsPath();
        if (!File::isDirectory(dirname($path))) {
            File::makeDirectory(dirname($path), 0755, true);
        }
        self::clearMemoryCache('products');
        self::clearMemoryCache('categories:0');
        self::clearMemoryCache('categories:1');
        self::clearMemoryCache('series');
        return File::put($path, json_encode($products, JSON_PRETTY_PRINT)) !== false;
    }

    /**
     * Default product categories (Non-Stick, Hard Anodised, Tri-Ply + Subcategories & Appliances)
     * Induction Base is kept hidden from customer-facing nav (handled as a product feature/filter).
     */
    public static function getDefaultCategories(): array
    {
        return [
            [
                'slug' => 'non-stick',
                'name' => 'Non-Stick',
                'icon' => '🍳',
                'badge' => 'Multi-Series',
                'description' => 'Classic, Gold, Hexa, Unique & Classique series non-stick cookware across tawas, fry pans, and kadhais.',
                'parent_slug' => null,
                'is_featured_home' => true,
                'is_visible' => true,
            ],
            [
                'slug' => 'hard-anodised',
                'name' => 'Hard Anodised',
                'icon' => '🛡️',
                'badge' => '3.25–3.5mm',
                'description' => 'Heavy-gauge thermal-hardened aluminium cookware and pressure cookers built for high-flame cooking.',
                'parent_slug' => null,
                'is_featured_home' => true,
                'is_visible' => true,
            ],
            [
                'slug' => 'tri-ply',
                'name' => 'Tri-Ply',
                'icon' => '✨',
                'badge' => 'S.A.S Clad',
                'description' => 'Surgical SS 304 interior bonded to 99.5% pure aluminium core and SS 430 induction armor.',
                'parent_slug' => null,
                'is_featured_home' => true,
                'is_visible' => true,
            ],
            [
                'slug' => 'tawa',
                'name' => 'Tawas and Griddles',
                'icon' => '🫓',
                'badge' => 'Heavy Base',
                'description' => '3mm–4mm heavy gauge concave, dosa, and super flat griddles across Classic & Gold series.',
                'parent_slug' => 'non-stick',
                'is_featured_home' => false,
                'is_visible' => true,
            ],
            [
                'slug' => 'frypan',
                'name' => 'Fry Pan & Saute Pan',
                'icon' => '🥘',
                'badge' => 'Multi-Clad',
                'description' => 'Tapper fry pans, induction fry pans, grill pans, and Hexa honeycomb skillets.',
                'parent_slug' => 'non-stick',
                'is_featured_home' => false,
                'is_visible' => true,
            ],
            [
                'slug' => 'kadhai',
                'name' => 'Kadai & Deep Cookware',
                'icon' => '🍲',
                'badge' => 'Deep Wok',
                'description' => 'Kadai, Deep Kadai, Casserole, Handi, and Appachetty cookware with glass or steel lids.',
                'parent_slug' => 'non-stick',
                'is_featured_home' => false,
                'is_visible' => true,
                'product_types' => ['Kadai', 'Deep Kadai', 'Casserole', 'Handi'],
            ],
            [
                'slug' => 'hexa',
                'name' => 'Hexa Cookware',
                'icon' => '🔷',
                'badge' => 'Honeycomb',
                'description' => 'Laser-etched hexagon stainless steel non-stick matrix fry pans & skillets.',
                'parent_slug' => 'tri-ply',
                'is_featured_home' => false,
                'is_visible' => true,
            ],
            [
                'slug' => 'appam',
                'name' => 'Appam Series',
                'icon' => '🥞',
                'badge' => '12 Cavity',
                'description' => 'Heavy gauge 12-cavity appam patra and paniyaram pans with lids.',
                'parent_slug' => 'non-stick',
                'is_featured_home' => false,
                'is_visible' => true,
            ],
            [
                'slug' => 'toaster',
                'name' => 'Toaster Series',
                'icon' => '🥪',
                'badge' => 'Stovetop',
                'description' => 'Heavy die-cast gas and grill sandwich toasters with locking clasp.',
                'parent_slug' => 'non-stick',
                'is_featured_home' => false,
                'is_visible' => true,
            ],
            [
                'slug' => 'cooker',
                'name' => 'Pressure Cooker',
                'icon' => '💨',
                'badge' => '3L / 5L',
                'description' => 'Outer lid S.A.S Tri-Ply, Marvel, and Popular series pressure cookers.',
                'parent_slug' => null,
                'is_featured_home' => false,
                'is_visible' => true,
            ],
            [
                'slug' => 'mixers',
                'name' => 'Mixers New',
                'icon' => '🌪️',
                'badge' => '450W–550W',
                'description' => 'Heavy duty copper motor mixer grinders, Magic Bullet, and Nutri Bullet.',
                'parent_slug' => null,
                'is_featured_home' => false,
                'is_visible' => true,
            ],
            [
                'slug' => 'blenders',
                'name' => 'Blenders New',
                'icon' => '🥣',
                'badge' => 'Immersion',
                'description' => 'High-speed stick hand blenders with stainless steel stems.',
                'parent_slug' => null,
                'is_featured_home' => false,
                'is_visible' => true,
            ],
            [
                'slug' => 'gift-set',
                'name' => 'Gift Set',
                'icon' => '🎁',
                'badge' => 'Festive Sets',
                'description' => '3-piece coordinated executive cookware sets in premium gift boxes.',
                'parent_slug' => null,
                'is_featured_home' => false,
                'is_visible' => true,
            ],
            [
                'slug' => 'induction-base',
                'name' => 'Induction Base',
                'icon' => '⚡',
                'badge' => 'Legacy',
                'description' => 'Retired standalone category — induction compatibility is now a product filter across categories.',
                'parent_slug' => null,
                'is_featured_home' => false,
                'is_visible' => false,
            ],
        ];
    }

    /**
     * Get active categories with fallback to defaults and dynamic product counts
     */
    public static function getCategories(bool $onlyVisible = false): array
    {
        $cacheKey = 'categories:' . ($onlyVisible ? '1' : '0');
        if (isset(self::$memoryCache[$cacheKey])) {
            return self::$memoryCache[$cacheKey];
        }

        $path = self::getCategoriesPath();
        $defaults = self::getDefaultCategories();
        $categories = $defaults;

        if (File::exists($path)) {
            $data = json_decode(File::get($path), true);
            if (is_array($data) && count($data) > 0) {
                $existingSlugs = array_column($data, 'slug');
                $missingCore = array_values(array_filter(
                    $defaults,
                    fn($d) => in_array($d['slug'], ['non-stick', 'hard-anodised', 'tri-ply'], true)
                        && !in_array($d['slug'], $existingSlugs, true)
                ));
                $categories = array_merge($missingCore, $data);
            }
        }

        $defaultsBySlug = [];
        foreach ($defaults as $d) {
            $defaultsBySlug[$d['slug']] = $d;
        }

        $gstSettings = self::getSettings();
        $gstCatRates = $gstSettings['gst_category_rates'] ?? [];
        $gstDefaultRate = (float) ($gstSettings['gst_default_rate'] ?? 12);

        // Normalize categories and hide legacy induction-base from customer-facing nav
        $products = self::getProducts();
        foreach ($categories as &$cat) {
            $slug = $cat['slug'] ?? '';
            $def = $defaultsBySlug[$slug] ?? [];
            if (!array_key_exists('is_visible', $cat)) {
                $cat['is_visible'] = $def['is_visible'] ?? ($slug !== 'induction-base');
            }
            if (!array_key_exists('parent_slug', $cat)) {
                $cat['parent_slug'] = $def['parent_slug'] ?? null;
            }
            if (!array_key_exists('is_featured_home', $cat)) {
                $cat['is_featured_home'] = $def['is_featured_home'] ?? false;
            }
            if ($slug === 'induction-base') {
                $cat['is_visible'] = false;
            }
            if (array_key_exists($slug, $gstCatRates) && $gstCatRates[$slug] !== '' && $gstCatRates[$slug] !== null) {
                $cat['gst_rate'] = (float) $gstCatRates[$slug];
            } elseif (!array_key_exists('gst_rate', $cat) || $cat['gst_rate'] === '' || $cat['gst_rate'] === null) {
                $cat['gst_rate'] = in_array($slug, ['mixers', 'blenders'], true) ? 18.0 : (in_array($slug, ['non-stick', 'tawa', 'frypan', 'kadhai', 'hexa', 'appam', 'toaster'], true) ? 5.0 : $gstDefaultRate);
            } else {
                $cat['gst_rate'] = (float) $cat['gst_rate'];
            }

            $cat['product_count'] = count(array_filter($products, function ($p) use ($slug) {
                return ($p['category'] ?? '') === $slug
                    || ($p['subcategory'] ?? '') === $slug
                    || in_array($slug, $p['secondary_categories'] ?? [], true);
            }));
        }
        unset($cat);

        if ($onlyVisible) {
            $categories = array_values(array_filter($categories, fn($c) => !empty($c['is_visible'])));
        }

        return self::$memoryCache[$cacheKey] = $categories;
    }

    /**
     * Get hierarchical category tree for sidebar and navigation
     */
    public static function getCategoryTree(bool $onlyVisible = true): array
    {
        $categories = self::getCategories($onlyVisible);
        $bySlug = [];
        foreach ($categories as $cat) {
            $cat['children'] = [];
            $bySlug[$cat['slug']] = $cat;
        }

        $tree = [];
        foreach ($bySlug as $slug => $cat) {
            $parent = $cat['parent_slug'] ?? null;
            if ($parent && isset($bySlug[$parent])) {
                $bySlug[$parent]['children'][] = $cat;
            } else {
                $tree[$slug] = $cat;
            }
        }

        // Re-sync children arrays on top-level nodes
        foreach ($tree as $slug => &$node) {
            $node['children'] = $bySlug[$slug]['children'] ?? [];
        }

        return array_values($tree);
    }

    /**
     * Default product series taxonomy (database/JSON-managed)
     */
    public static function getDefaultSeries(): array
    {
        return [
            ['slug' => 'classic-series', 'name' => 'Classic Series', 'category_slug' => 'non-stick', 'badge' => 'Everyday Heavy Gauge'],
            ['slug' => 'gold-series', 'name' => 'Gold Series', 'category_slug' => 'non-stick', 'badge' => 'Mineral Release'],
            ['slug' => 'hexa-series', 'name' => 'Hexa Series', 'category_slug' => 'non-stick', 'badge' => 'Laser-Etched Grid'],
            ['slug' => 'unique-series', 'name' => 'Unique Series', 'category_slug' => 'non-stick', 'badge' => 'Die-Cast & Deep'],
            ['slug' => 'classique-series', 'name' => 'Classique Series', 'category_slug' => 'non-stick', 'badge' => 'Traditional'],
            ['slug' => 'sas-tri-ply-series', 'name' => 'S.A.S Tri-Ply Series', 'category_slug' => 'tri-ply', 'badge' => 'SS 304 / Al / SS 430'],
            ['slug' => 'marvel-series', 'name' => 'Marvel Series', 'category_slug' => 'hard-anodised', 'badge' => '3.5mm Hard Anodised'],
            ['slug' => 'popular-series', 'name' => 'Popular Series', 'category_slug' => 'hard-anodised', 'badge' => '3.25mm Hard Anodised'],
            ['slug' => 'appam-series', 'name' => 'Appam Series', 'category_slug' => 'non-stick', 'badge' => '12 Cavity'],
            ['slug' => 'toaster-series', 'name' => 'Toaster Series', 'category_slug' => 'non-stick', 'badge' => 'Die-Cast'],
            ['slug' => 'executive-series', 'name' => 'Executive Series', 'category_slug' => 'gift-set', 'badge' => 'Gift Edition'],
            ['slug' => 'magic-series', 'name' => 'Magic Series', 'category_slug' => 'mixers', 'badge' => '450W'],
            ['slug' => 'nutri-series', 'name' => 'Nutri Series', 'category_slug' => 'mixers', 'badge' => 'High-Speed'],
            ['slug' => 'crystal-series', 'name' => 'Crystal Series', 'category_slug' => 'mixers', 'badge' => '550W Copper'],
            ['slug' => 'turbo-series', 'name' => 'Turbo Series', 'category_slug' => 'blenders', 'badge' => '300W Immersion'],
        ];
    }

    public static function getSeries(): array
    {
        if (isset(self::$memoryCache['series'])) {
            return self::$memoryCache['series'];
        }

        $path = self::getSeriesPath();
        $list = self::getDefaultSeries();
        if (File::exists($path)) {
            $data = json_decode(File::get($path), true);
            if (is_array($data) && count($data) > 0) {
                $list = $data;
            }
        }
        $products = self::getProducts();
        foreach ($list as &$s) {
            $sName = strtolower($s['name'] ?? '');
            $s['product_count'] = count(array_filter($products, fn($p) => strtolower($p['series'] ?? '') === $sName));
        }
        return self::$memoryCache['series'] = $list;
    }

    public static function saveSeries(array $data): array
    {
        $list = self::getSeries();
        $slug = !empty($data['slug']) ? \Illuminate\Support\Str::slug($data['slug']) : \Illuminate\Support\Str::slug($data['name']);
        $data['slug'] = $slug;
        $found = false;
        foreach ($list as $k => $item) {
            if ($item['slug'] === $slug) {
                $list[$k] = array_merge($item, $data);
                $found = true;
                break;
            }
        }
        if (!$found) {
            $list[] = $data;
        }
        self::saveSeriesToFile($list);
        return $data;
    }

    public static function deleteSeries(string $slug): bool
    {
        $list = self::getSeries();
        $filtered = array_values(array_filter($list, fn($s) => $s['slug'] !== $slug));
        return self::saveSeriesToFile($filtered);
    }

    public static function saveSeriesToFile(array $list): bool
    {
        $path = self::getSeriesPath();
        if (!File::isDirectory(dirname($path))) {
            File::makeDirectory(dirname($path), 0755, true);
        }
        self::clearMemoryCache('series');
        return File::put($path, json_encode($list, JSON_PRETTY_PRINT)) !== false;
    }

    /**
     * Default product types taxonomy (Kadai, Deep Kadai, Casserole, Handi, Tawas, etc.)
     */
    public static function getDefaultProductTypes(): array
    {
        return [
            ['slug' => 'dosa-tawa', 'name' => 'Dosa Tawa', 'group' => 'tawa'],
            ['slug' => 'concave-tawa', 'name' => 'Concave Tawa', 'group' => 'tawa'],
            ['slug' => 'flat-tawa', 'name' => 'Flat Tawa', 'group' => 'tawa'],
            ['slug' => 'fry-pan', 'name' => 'Fry Pan', 'group' => 'frypan'],
            ['slug' => 'grill-pan', 'name' => 'Grill Pan', 'group' => 'frypan'],
            ['slug' => 'kadai', 'name' => 'Kadai', 'group' => 'kadhai'],
            ['slug' => 'deep-kadai', 'name' => 'Deep Kadai', 'group' => 'kadhai'],
            ['slug' => 'casserole', 'name' => 'Casserole', 'group' => 'kadhai'],
            ['slug' => 'handi', 'name' => 'Handi', 'group' => 'kadhai'],
            ['slug' => 'appam-patra', 'name' => 'Appam Patra', 'group' => 'appam'],
            ['slug' => 'toaster', 'name' => 'Toaster', 'group' => 'toaster'],
            ['slug' => 'pressure-cooker', 'name' => 'Pressure Cooker', 'group' => 'cooker'],
            ['slug' => 'mixer-grinder', 'name' => 'Mixer Grinder', 'group' => 'mixers'],
            ['slug' => 'hand-blender', 'name' => 'Hand Blender', 'group' => 'blenders'],
            ['slug' => 'gift-set', 'name' => 'Gift Set', 'group' => 'gift-set'],
        ];
    }

    public static function getProductTypes(): array
    {
        if (isset(self::$memoryCache['productTypes'])) {
            return self::$memoryCache['productTypes'];
        }

        $path = self::getProductTypesPath();
        if (File::exists($path)) {
            $data = json_decode(File::get($path), true);
            if (is_array($data) && count($data) > 0) {
                return self::$memoryCache['productTypes'] = $data;
            }
        }
        return self::$memoryCache['productTypes'] = self::getDefaultProductTypes();
    }

    public static function saveProductType(array $data): array
    {
        $list = self::getProductTypes();
        $slug = !empty($data['slug']) ? \Illuminate\Support\Str::slug($data['slug']) : \Illuminate\Support\Str::slug($data['name']);
        $data['slug'] = $slug;
        $found = false;
        foreach ($list as $k => $item) {
            if ($item['slug'] === $slug) {
                $list[$k] = array_merge($item, $data);
                $found = true;
                break;
            }
        }
        if (!$found) {
            $list[] = $data;
        }
        self::saveProductTypesToFile($list);
        return $data;
    }

    public static function deleteProductType(string $slug): bool
    {
        $list = self::getProductTypes();
        $filtered = array_values(array_filter($list, fn($t) => $t['slug'] !== $slug));
        return self::saveProductTypesToFile($filtered);
    }

    public static function saveProductTypesToFile(array $list): bool
    {
        $path = self::getProductTypesPath();
        if (!File::isDirectory(dirname($path))) {
            File::makeDirectory(dirname($path), 0755, true);
        }
        self::clearMemoryCache('productTypes');
        return File::put($path, json_encode($list, JSON_PRETTY_PRINT)) !== false;
    }

    /**
     * Save category (create or update)
     */
    public static function saveCategory(array $data): array
    {
        $categories = self::getCategories();
        $slug = $data['slug'] ?? \Illuminate\Support\Str::slug($data['name']);
        $data['slug'] = $slug;

        $found = false;
        foreach ($categories as $k => $c) {
            if ($c['slug'] === $slug) {
                $categories[$k] = array_merge($c, $data);
                $found = true;
                break;
            }
        }

        if (!$found) {
            $categories[] = $data;
        }

        self::saveCategoriesToFile($categories);

        if (array_key_exists('gst_rate', $data) && $data['gst_rate'] !== '' && $data['gst_rate'] !== null) {
            $settings = self::getSettings();
            $rates = $settings['gst_category_rates'] ?? [];
            $rates[$slug] = (float) $data['gst_rate'];
            self::saveSettings(['gst_category_rates' => $rates]);
        }

        return $data;
    }

    /**
     * Delete category by slug
     */
    public static function deleteCategory(string $slug): bool
    {
        $categories = self::getCategories();
        $filtered = array_values(array_filter($categories, fn($c) => $c['slug'] !== $slug));
        return self::saveCategoriesToFile($filtered);
    }

    /**
     * Save categories array to file
     */
    public static function saveCategoriesToFile(array $categories): bool
    {
        $path = self::getCategoriesPath();
        if (!File::isDirectory(dirname($path))) {
            File::makeDirectory(dirname($path), 0755, true);
        }
        self::clearMemoryCache('categories:0');
        self::clearMemoryCache('categories:1');
        self::clearMemoryCache('products');
        return File::put($path, json_encode($categories, JSON_PRETTY_PRINT)) !== false;
    }

    /**
     * Default Pages authentically copied from brighthomeappliances.in
     */
    public static function getDefaultPages(): array
    {
        return [
            [
                'slug' => 'our-team',
                'title' => 'Our Team',
                'badge' => 'Bright Home Appliances Leadership & Workforce',
                'banner_image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/10/bright-about-banner.jpg',
                'banner_title' => 'OUR TEAM',
                'tagline' => 'Dedicated Engineers, Artisans & Machine Operating Professionals',
                'meta_description' => 'Our Team - Bright Home Appliances. Conceptualized by Mr. Kamlesh and Mr. Babulal Solanki, manufacturing world-class kitchenware with skilled engineers and managers.',
                'lead_quote' => 'Our company was conceptualized and started as a partnership firm by Mr. Kamlesh and Mr. Babulal Solanki and was involved in manufacturing and exporting kitchen mixers. Since its inception, the company has grown over leaps and bounds of the industry and it is due to our ethical business policies that we have marked our presence in the global market.',
                'partnership_image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/11/business-partnership-shaking-hands-for-signing-com-2021-09-03-09-42-06-utc-scaled-800x600.jpg',
                'content_html' => '<div class="space-y-12">
    <!-- Intro Statement -->
    <div class="text-center max-w-4xl mx-auto py-2">
        <p class="text-lg md:text-xl text-slate-700 leading-relaxed font-light">
            Our company was conceptualized and started as a partnership firm by <strong class="text-slate-900 font-semibold">Mr. Kamlesh and Mr. Babulal Solanki</strong> and was involved in manufacturing and exporting kitchen mixers. Since its inception, the company has grown over leaps and bounds of the industry and it is due to our ethical business policies that we have marked our presence in the global market.
        </p>
    </div>

    <!-- Founders & Dedicated Workforce Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12 items-center bg-white p-6 sm:p-8 md:p-12 rounded-3xl border border-slate-200 shadow-sm">
        <div class="rounded-2xl overflow-hidden shadow-md group">
            <img src="https://brighthomeappliances.in/wp-content/uploads/2021/11/business-partnership-shaking-hands-for-signing-com-2021-09-03-09-42-06-utc-scaled-800x600.jpg" alt="Business partnership shaking hands for signing company financial statements" class="w-full h-auto object-cover transform group-hover:scale-105 transition-transform duration-500">
        </div>
        <div class="space-y-4 text-slate-600 text-sm sm:text-base leading-relaxed">
            <h3 class="font-heading text-xl sm:text-2xl font-bold text-slate-900 uppercase tracking-tight">Our Dedicated Workforce</h3>
            <p>
                We have a talented and dedicated workforce who are well aware of its responsibilities and follow industrial standards to manufacture an impeccable range of kitchenware. These personnel are the real strength of our organization and provide an excellent support in fabricating these kitchenware in accordance with the needs of our clients.
            </p>
            <p>
                Our team of engineers, managers and machine operating staff are well versed with the industrial norms and has contributed their sincere efforts while taking our organization to the heights of success and glory.
            </p>
            <p>
                Regular training programs are conducted at our company so as to keep these professionals in sync with industrial trends and latest technological development.
            </p>
            <p>
                Maintaining a healthy working environment and excellent policies have helped us in motivating our employees which resulting in a force that strives to achieve nothing less than the best.
            </p>
        </div>
    </div>

    <!-- Core Divisions Grid -->
    <div class="space-y-6 pt-4">
        <div class="text-center max-w-2xl mx-auto">
            <span class="px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-widest bg-red-100 text-[#ED1C24] inline-block mb-2">Our Key Pillars</span>
            <h3 class="font-heading text-2xl font-bold uppercase text-slate-900">Functional Divisions Behind Every Bright Utensil</h3>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="p-6 rounded-2xl bg-white border border-slate-200 hover:border-red-500/50 hover:shadow-xl transition-all">
                <div class="size-12 rounded-xl bg-red-100 text-[#ED1C24] flex items-center justify-center font-bold text-2xl mb-4">
                    🏢
                </div>
                <h4 class="font-heading font-bold text-lg text-slate-900 mb-1">Founders & Leadership</h4>
                <p class="text-xs text-slate-500 leading-relaxed">Mr. Kamlesh Solanki & Mr. Babulal Solanki steer our ethical standards, international dealer network, and long-term innovation.</p>
            </div>
            <div class="p-6 rounded-2xl bg-white border border-slate-200 hover:border-red-500/50 hover:shadow-xl transition-all">
                <div class="size-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-2xl mb-4">
                    ⚙️
                </div>
                <h4 class="font-heading font-bold text-lg text-slate-900 mb-1">Tooling & Engineering</h4>
                <p class="text-xs text-slate-500 leading-relaxed">Heavy-gauge die masters ensuring micron-level accuracy for 2.5mm and 4mm S.A.S Tri-Ply impact cladding.</p>
            </div>
            <div class="p-6 rounded-2xl bg-white border border-slate-200 hover:border-red-500/50 hover:shadow-xl transition-all">
                <div class="size-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-2xl mb-4">
                    🔬
                </div>
                <h4 class="font-heading font-bold text-lg text-slate-900 mb-1">Quality & Spectroscopy</h4>
                <p class="text-xs text-slate-500 leading-relaxed">ISO-certified lab technicians verifying SS 304 food-contact purity, hydraulic burst thresholds and thermal shock endurance.</p>
            </div>
            <div class="p-6 rounded-2xl bg-white border border-slate-200 hover:border-red-500/50 hover:shadow-xl transition-all">
                <div class="size-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-2xl mb-4">
                    🤝
                </div>
                <h4 class="font-heading font-bold text-lg text-slate-900 mb-1">Support & Operations</h4>
                <p class="text-xs text-slate-500 leading-relaxed">Dedicated logistics experts delivering to 500+ pan-India distributors, institutional bulk clients, and global export destinations.</p>
            </div>
        </div>
    </div>
</div>',
                'is_active' => true,
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'slug' => 'about-us',
                'title' => 'Company Profile',
                'badge' => 'About Bright Home Appliances',
                'banner_image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/10/bright-about-banner.jpg',
                'banner_title' => 'ABOUT US',
                'tagline' => 'A Successful Story Spanning Over Three Decades of Innovation and Quality',
                'meta_description' => 'A successful story spanning 3 decades, Bright Home Appliances was incorporated in 1988. Focused on creating world-class cookware and appliances with 60000+ sq. ft facility.',
                'lead_quote' => 'A successful story spanning 3 decades, Bright Home Appliances was incorporated in 1988. Since then, our work revolves around innovation and quality. We remain firmly committed towards creating not just world class products but also delivering products according to the times.',
                'content_html' => '<div class="space-y-12">
    <!-- Story Section -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center bg-white p-6 sm:p-8 md:p-12 rounded-3xl border border-slate-200 shadow-sm">
        <div class="md:col-span-5 bg-[#ED1C24] p-8 md:p-12 rounded-2xl text-white flex flex-col justify-center text-center md:text-left">
            <span class="text-xs font-mono tracking-widest uppercase opacity-80 mb-2">Established 1988</span>
            <h2 class="font-heading text-2xl sm:text-3xl font-extrabold tracking-wide uppercase leading-tight">BRIGHT HOME APPLIANCES</h2>
            <div class="w-12 h-1 bg-white/40 my-4 rounded-full"></div>
            <p class="text-xs sm:text-sm text-white/90 font-light leading-relaxed">
                Manufacturer, Exporter & Trader of High-Grade Cookware and Kitchen Appliances.
            </p>
        </div>
        <div class="md:col-span-7 space-y-4 text-slate-600 text-sm sm:text-base leading-relaxed">
            <p>
                A successful story spanning 3 decades, Bright Home Appliances was incorporated in 1988. Since then, our work revolves around innovation and quality. We remain firmly committed towards creating not just world class products but also delivering products according to the times, adding new vigour to our journey. Over the course of last three decades, we have focused on products that would provide an enriching and functional lifestyle.
            </p>
            <p>
                Over the years, we have touched some remarkable milestones and they were constantly transforming us to pursuit continuous new benchmarks – in 1996, we started the Hard Anodize operations for a more durable surface; our journey continued to manufacture easy-to-use and non-stick pots and pans in 1998; in 2016 in a remarkable scenario, Bright Home Appliances establishes a cooker unit, a fine combination of precision and aesthetics. With an unparalleled aim to transform lifestyle, as a brand, Bright Home Appliances, has always chosen to offer sustainable solutions with a diverse range of products suited for every household.
            </p>
        </div>
    </div>

    <!-- Official Numbers Counter Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
        <div class="p-6 rounded-2xl bg-white border border-slate-200 text-center shadow-xs">
            <img src="https://brighthomeappliances.in/wp-content/uploads/2021/11/product-range1.png" alt="100+ Products Range" class="size-12 mx-auto mb-3 object-contain">
            <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900">100+</h3>
            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider mt-1">Products Range</p>
        </div>
        <div class="p-6 rounded-2xl bg-white border border-slate-200 text-center shadow-xs">
            <img src="https://brighthomeappliances.in/wp-content/uploads/2021/11/years-of-experience.png" alt="30+ Years" class="size-12 mx-auto mb-3 object-contain">
            <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900">30+</h3>
            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider mt-1">Years of Experience</p>
        </div>
        <div class="p-6 rounded-2xl bg-white border border-slate-200 text-center shadow-xs">
            <img src="https://brighthomeappliances.in/wp-content/uploads/2021/11/Manufacturing-Facility.png" alt="60000+ sq. ft." class="size-12 mx-auto mb-3 object-contain">
            <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900">60,000+</h3>
            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider mt-1">Sq. Ft. Facility</p>
        </div>
        <div class="p-6 rounded-2xl bg-white border border-slate-200 text-center shadow-xs">
            <img src="https://brighthomeappliances.in/wp-content/uploads/2021/11/Employees.png" alt="75+ Employees" class="size-12 mx-auto mb-3 object-contain">
            <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900">75+</h3>
            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider mt-1">Dedicated Employees</p>
        </div>
    </div>

    <!-- Basic Information & Corporate Profile -->
    <div class="bg-white p-6 sm:p-8 md:p-12 rounded-3xl border border-slate-200 shadow-sm space-y-6">
        <div class="border-b border-slate-100 pb-4">
            <span class="text-xs font-bold uppercase tracking-widest text-[#ED1C24]">Corporate Profile</span>
            <h3 class="font-heading text-2xl font-bold text-slate-900 mt-1">Basic Information</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-xs text-slate-400 font-medium block">Nature of Business</span>
                <span class="font-bold text-slate-800 text-base">Manufacturer, Exporter & Trader</span>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-xs text-slate-400 font-medium block">Year of Establishment</span>
                <span class="font-bold text-slate-800 text-base">1998 (Operations since 1988)</span>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-xs text-slate-400 font-medium block">Legal Status of Firm</span>
                <span class="font-bold text-slate-800 text-base">Partnership Firm</span>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-xs text-slate-400 font-medium block">Promoters</span>
                <span class="font-bold text-slate-800 text-base">Mr. Kamlesh Solanki & Mr. Babulal Solanki</span>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 md:col-span-2">
                <span class="text-xs text-slate-400 font-medium block">Registered Office Address</span>
                <span class="font-semibold text-slate-800 text-sm">No. 1/6, Sweepers Quarters, Old Siddharth Nagar, Road No. 9, Near M. N. School, Goregaon West, Mumbai- 400 104, Maharashtra, India</span>
            </div>
        </div>
    </div>

    <!-- Official Historical Milestones -->
    <div class="space-y-6">
        <div class="text-center">
            <span class="text-xs font-bold uppercase tracking-widest text-[#ED1C24]">Chronicle of Growth</span>
            <h3 class="font-heading text-2xl font-bold text-slate-900 mt-1">Our History & Milestones</h3>
        </div>
        <div class="relative border-l-2 border-[#ED1C24] ml-4 md:ml-32 space-y-8 pl-6 py-2">
            <div class="relative">
                <span class="absolute -left-[31px] top-1.5 size-4 rounded-full bg-[#ED1C24] ring-4 ring-red-100"></span>
                <span class="text-xs font-mono font-bold px-2.5 py-0.5 rounded-full bg-[#ED1C24] text-white">1988</span>
                <h4 class="font-heading font-bold text-base text-slate-900 mt-1">Inception of Bright Home</h4>
                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">Journey began as manufacturers of high quality Mixers and Grinders with the goal of serving Indian consumers.</p>
            </div>
            <div class="relative">
                <span class="absolute -left-[31px] top-1.5 size-4 rounded-full bg-[#ED1C24] ring-4 ring-red-100"></span>
                <span class="text-xs font-mono font-bold px-2.5 py-0.5 rounded-full bg-[#ED1C24] text-white">1998</span>
                <h4 class="font-heading font-bold text-base text-slate-900 mt-1">Hard Anodised & Non-Stick Ventures</h4>
                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">Ventured into the manufacturing of heavy-duty Hard-Anodised cookware and high-durability Non-Stick pots and pans.</p>
            </div>
            <div class="relative">
                <span class="absolute -left-[31px] top-1.5 size-4 rounded-full bg-[#ED1C24] ring-4 ring-red-100"></span>
                <span class="text-xs font-mono font-bold px-2.5 py-0.5 rounded-full bg-[#ED1C24] text-white">2002</span>
                <h4 class="font-heading font-bold text-base text-slate-900 mt-1">Mega 65,000+ Sq. Ft. Facility</h4>
                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">Vision of setting up a 65,000+ sq. ft. modern large-scale manufacturing plant executed in Maharashtra, India.</p>
            </div>
            <div class="relative">
                <span class="absolute -left-[31px] top-1.5 size-4 rounded-full bg-[#ED1C24] ring-4 ring-red-100"></span>
                <span class="text-xs font-mono font-bold px-2.5 py-0.5 rounded-full bg-[#ED1C24] text-white">2010</span>
                <h4 class="font-heading font-bold text-base text-slate-900 mt-1">Safety Pressure Cooker Unit</h4>
                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">Commissioned high-precision pressure cooker division with dual safety valves and multi-layer induction bottoms.</p>
            </div>
            <div class="relative">
                <span class="absolute -left-[31px] top-1.5 size-4 rounded-full bg-[#ED1C24] ring-4 ring-red-100"></span>
                <span class="text-xs font-mono font-bold px-2.5 py-0.5 rounded-full bg-[#ED1C24] text-white">2022</span>
                <h4 class="font-heading font-bold text-base text-slate-900 mt-1">Exhaustive S.A.S Tri-Ply Launch</h4>
                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">Introduced an exhaustive range of S.A.S Tri-Ply Stainless Steel Cookware engineered for 100% healthy, non-reactive cooking.</p>
            </div>
        </div>
    </div>
</div>',
                'is_active' => true,
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'slug' => 'quality-rd',
                'title' => 'Quality & R&D',
                'badge' => 'Engineered Precision & Accreditation',
                'banner_image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/10/bright-about-banner.jpg',
                'banner_title' => 'QUALITY & R&D',
                'tagline' => 'ISO 9001:2000 Certified Quality Assurance & In-House Metallurgy Lab',
                'meta_description' => 'Quality & R&D at Bright Home Appliances. ISO 9001:2000 accredited firm with stringent quality checks on finish, durability, and raw materials.',
                'lead_quote' => 'We are an ISO 9001:2000 accredited firm working on the principles of quality. Quality is the nucleus of all our endeavors and this is the reason that we follow a well managed quality assurance program at our company.',
                'content_html' => '<div class="space-y-12">
    <!-- Quality Assurance Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12 items-center bg-white p-6 sm:p-8 md:p-12 rounded-3xl border border-slate-200 shadow-sm">
        <div class="rounded-2xl overflow-hidden shadow-md group">
            <img src="https://brighthomeappliances.in/wp-content/uploads/2021/11/woman-buys-dishes-in-the-store-2021-08-29-01-16-09-utc-scaled-800x800.jpg" alt="Woman examines various items of dishes in supermarket" class="w-full h-auto object-cover transform group-hover:scale-105 transition-transform duration-500">
        </div>
        <div class="space-y-4 text-slate-600 text-sm sm:text-base leading-relaxed">
            <span class="text-xs font-bold uppercase tracking-widest text-[#ED1C24]">Rigorous Standards</span>
            <h3 class="font-heading text-xl sm:text-2xl font-bold text-slate-900 uppercase">Quality Assurance Program</h3>
            <p>
                We are an ISO 9001:2000 accredited firm working on the principles of quality. Quality is the nucleus of all our endeavors and this is the reason that we follow a well managed quality assurance program at our company. Backed up with a team of quality inspectors, we conduct regular checks of all the finished kitchenware assuring the delivery of only superior quality items to the clients’ end.
            </p>
            <p class="font-semibold text-slate-800">
                We conduct comprehensive quality tests on the following parameters:
            </p>
            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm text-slate-700">
                <li class="flex items-center gap-2"><span class="text-[#ED1C24] font-bold">✔</span> Precised Fabrication</li>
                <li class="flex items-center gap-2"><span class="text-[#ED1C24] font-bold">✔</span> Ergonomic Design</li>
                <li class="flex items-center gap-2"><span class="text-[#ED1C24] font-bold">✔</span> Surface Durability</li>
                <li class="flex items-center gap-2"><span class="text-[#ED1C24] font-bold">✔</span> Functioning Motor Parts</li>
                <li class="flex items-center gap-2"><span class="text-[#ED1C24] font-bold">✔</span> Non-Breakability</li>
                <li class="flex items-center gap-2"><span class="text-[#ED1C24] font-bold">✔</span> Premium Finish Quality</li>
                <li class="flex items-center gap-2"><span class="text-[#ED1C24] font-bold">✔</span> Low Power Consumption</li>
            </ul>
        </div>
    </div>

    <!-- ISO Certified Banner Ribbon -->
    <div class="bg-[#ED1C24] text-white p-6 sm:p-8 rounded-2xl shadow-xl text-center space-y-2">
        <span class="text-xs font-mono tracking-widest uppercase opacity-80">Certified Standard</span>
        <h3 class="font-heading text-xl sm:text-3xl font-extrabold uppercase tracking-wider">BRIGHT HOME APPLIANCE IS AN ISO CERTIFIED COMPANY</h3>
        <p class="text-xs sm:text-sm text-white/90 max-w-2xl mx-auto font-light">
            Every product batch conforms strictly to ISO quality criteria, Indian food contact guidelines, and international metallurgical standards.
        </p>
    </div>

    <!-- Research and Development Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12 items-center bg-white p-6 sm:p-8 md:p-12 rounded-3xl border border-slate-200 shadow-sm">
        <div class="space-y-4 text-slate-600 text-sm sm:text-base leading-relaxed order-2 md:order-1">
            <span class="text-xs font-bold uppercase tracking-widest text-[#ED1C24]">Continuous Innovation</span>
            <h3 class="font-heading text-xl sm:text-2xl font-bold text-slate-900 uppercase">Research and Development</h3>
            <p>
                Steel, aluminum and plastic are main raw material that we use in fabricating our range of kitchenware. Innovating world class galore of kitchenware with these raw material is not an easy task but since we hold acknowledgeable industrial experience, we invest a definite amount of resources in developing mixers, grinders and other products in accordance with the needs of the market.
            </p>
            <p>
                This is due to the sincere efforts of our R&D team that we have been able to understand the changing needs of the market in a better way and thus developing a superior range of kitchenware. These professionals work round the clock to conduct market surveys, experiments and other methods to develop products in accordance with the needs of our clients.
            </p>
        </div>
        <div class="rounded-2xl overflow-hidden shadow-md group order-1 md:order-2">
            <img src="https://brighthomeappliances.in/wp-content/uploads/2021/11/discussing-development-ideas-2021-09-01-02-03-24-utc-scaled-800x650.jpg" alt="Discussing development ideas - Bright Home Appliances" class="w-full h-auto object-cover transform group-hover:scale-105 transition-transform duration-500">
        </div>
    </div>
</div>',
                'is_active' => true,
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'slug' => 'product-portfolio',
                'title' => 'Product Portfolio',
                'badge' => 'Complete Kitchen Solutions',
                'banner_image' => 'https://brighthomeappliances.in/wp-content/uploads/2021/10/bright-about-banner.jpg',
                'banner_title' => 'PRODUCT PORTFOLIO',
                'tagline' => 'Innovative Cookware, Safety-Certified Cookers & High-Performance Appliances',
                'meta_description' => 'Product Portfolio - Bright Home Appliances. Explore Tawas, Kadai, Pressure Cookers, Mixers, and S.A.S Cookware with heavy gauge specifications.',
                'lead_quote' => 'Our diversified product catalog spans heavy-duty cookware, safety-certified pressure cookers, and powerful motor appliances tailored for traditional Indian culinary recipes.',
                'content_html' => '<div class="space-y-12">
    <!-- Catalog Highlight Intro -->
    <div class="text-center max-w-3xl mx-auto space-y-3">
        <span class="px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-widest bg-red-100 text-[#ED1C24] inline-block">Complete Culinary Spectrum</span>
        <h2 class="font-heading text-3xl md:text-4xl font-extrabold uppercase text-slate-900">Engineered For Every Indian Kitchen</h2>
        <p class="text-sm md:text-base text-slate-600 leading-relaxed font-light">
            From the crispest paper roast dosas to slow-simmered regional curries and high-pressure family cooking, Bright provides precision-engineered cookware lines designed for intense daily use.
        </p>
    </div>

    <!-- Product Line Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Series 1 -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl transition-all p-6 space-y-4">
            <span class="text-4xl block">🍳</span>
            <h3 class="font-heading font-bold text-xl text-slate-900">Tawas & Griddles</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                Concave, flat, multi-groove and induction bottom tawas up to 4mm gauge for perfectly even heat conduction and restaurant-crisp dosas.
            </p>
            <div class="text-xs text-slate-500 space-y-1 pt-2 border-t border-slate-100">
                <span class="block"><strong>Gauge:</strong> 2.5mm to 4.0mm heavy base</span>
                <span class="block"><strong>Compatibility:</strong> Gas & Induction ready</span>
            </div>
        </div>

        <!-- Series 2 -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl transition-all p-6 space-y-4">
            <span class="text-4xl block">🍲</span>
            <h3 class="font-heading font-bold text-xl text-slate-900">S.A.S Tri-Ply Kadai</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                3-Layer edge-to-edge cladding (SS 304 / Aluminium / SS 430). Deep contour shape with stay-cool cast handles and toughened glass lid.
            </p>
            <div class="text-xs text-slate-500 space-y-1 pt-2 border-t border-slate-100">
                <span class="block"><strong>Material:</strong> Food Grade 304 Surgical Steel</span>
                <span class="block"><strong>Fuel Saving:</strong> 25% faster heat absorption</span>
            </div>
        </div>

        <!-- Series 3 -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl transition-all p-6 space-y-4">
            <span class="text-4xl block">💨</span>
            <h3 class="font-heading font-bold text-xl text-slate-900">Pressure Cookers</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                Marvel and Popular series in Hard-Anodized and Tri-Ply Stainless Steel with dual safety gasket release system and anti-bulge induction bases.
            </p>
            <div class="text-xs text-slate-500 space-y-1 pt-2 border-t border-slate-100">
                <span class="block"><strong>Safety:</strong> Precision weight valve & GRS</span>
                <span class="block"><strong>Sizes:</strong> 2L, 3L, 5L, and Combo Packs</span>
            </div>
        </div>

        <!-- Series 4 -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl transition-all p-6 space-y-4">
            <span class="text-4xl block">⚡</span>
            <h3 class="font-heading font-bold text-xl text-slate-900">Mixers & Grinders</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                High-torque 450W to 750W 100% copper motor mixers with stainless steel flow-breaker jars for coarse idli batter, dry spices, and wet chutneys.
            </p>
            <div class="text-xs text-slate-500 space-y-1 pt-2 border-t border-slate-100">
                <span class="block"><strong>Motor:</strong> 100% Copper Winding Motor</span>
                <span class="block"><strong>Warranty:</strong> 2 to 5 Years Motor Cover</span>
            </div>
        </div>

        <!-- Series 5 -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl transition-all p-6 space-y-4">
            <span class="text-4xl block">🥞</span>
            <h3 class="font-heading font-bold text-xl text-slate-900">Appam & Snack Makers</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                Multi-cavity Appam Patras, Appe pans with stainless steel lids, and heavy-duty gas sandwich toasters with stay-cool handles.
            </p>
            <div class="text-xs text-slate-500 space-y-1 pt-2 border-t border-slate-100">
                <span class="block"><strong>Coating:</strong> German Greblon 3-Coat Non-Stick</span>
                <span class="block"><strong>Cavities:</strong> 7, 9 & 12 cavity variants</span>
            </div>
        </div>

        <!-- Series 6 -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl transition-all p-6 space-y-4">
            <span class="text-4xl block">🎁</span>
            <h3 class="font-heading font-bold text-xl text-slate-900">Gift Sets & Combos</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                Curated festive and wedding 3-piece, 4-piece, and 5-piece kitchen combos packed in royal presentation boxes.
            </p>
            <div class="text-xs text-slate-500 space-y-1 pt-2 border-t border-slate-100">
                <span class="block"><strong>Packaging:</strong> Premium Litho Gift Box</span>
                <span class="block"><strong>Customization:</strong> Bulk Corporate Branding</span>
            </div>
        </div>
    </div>
</div>',
                'is_active' => true,
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ];
    }

    /**
     * Get all pages from storage or default
     */
    public static function getPages(): array
    {
        if (isset(self::$memoryCache['pages'])) {
            return self::$memoryCache['pages'];
        }

        $path = self::getPagesPath();
        if (File::exists($path)) {
            $data = json_decode(File::get($path), true);
            if (is_array($data) && !empty($data)) {
                return self::$memoryCache['pages'] = $data;
            }
        }
        $defaults = self::getDefaultPages();
        self::savePagesToFile($defaults);
        return self::$memoryCache['pages'] = $defaults;
    }

    /**
     * Get single page by slug
     */
    public static function getPage(string $slug): ?array
    {
        $pages = self::getPages();
        foreach ($pages as $p) {
            if ($p['slug'] === $slug) {
                return $p;
            }
        }

        // Check defaults if not found
        $defaults = self::getDefaultPages();
        foreach ($defaults as $p) {
            if ($p['slug'] === $slug) {
                return $p;
            }
        }

        return null;
    }

    /**
     * Save or update page by slug
     */
    public static function savePage(array $pageData): array
    {
        $pages = self::getPages();
        $slug = $pageData['slug'];
        $found = false;

        $pageData['updated_at'] = date('Y-m-d H:i:s');

        foreach ($pages as $k => $p) {
            if ($p['slug'] === $slug) {
                $pages[$k] = array_merge($p, $pageData);
                $found = true;
                break;
            }
        }

        if (!$found) {
            $pages[] = $pageData;
        }

        self::savePagesToFile($pages);
        return $pageData;
    }

    /**
     * Reset a single page to official default
     */
    public static function resetPageToDefault(string $slug): ?array
    {
        $defaults = self::getDefaultPages();
        foreach ($defaults as $dp) {
            if ($dp['slug'] === $slug) {
                return self::savePage($dp);
            }
        }
        return null;
    }

    /**
     * Delete page by slug
     */
    public static function deletePage(string $slug): bool
    {
        $pages = self::getPages();
        $filtered = array_values(array_filter($pages, fn($p) => $p['slug'] !== $slug));
        return self::savePagesToFile($filtered);
    }

    /**
     * Save pages array to storage file
     */
    public static function savePagesToFile(array $pages): bool
    {
        $path = self::getPagesPath();
        if (!File::isDirectory(dirname($path))) {
            File::makeDirectory(dirname($path), 0755, true);
        }
        self::clearMemoryCache('pages');
        return File::put($path, json_encode($pages, JSON_PRETTY_PRINT)) !== false;
    }

    /**
     * Generic JSON storage helpers for Admin modules
     */
    protected static function readJsonStore(string $filename, array $default = []): array
    {
        $cacheKey = 'store:' . $filename;
        if (isset(self::$memoryCache[$cacheKey])) {
            return self::$memoryCache[$cacheKey];
        }

        $path = storage_path('app/' . $filename);
        if (File::exists($path)) {
            $data = json_decode(File::get($path), true);
            if (is_array($data)) {
                return self::$memoryCache[$cacheKey] = $data;
            }
        }
        return $default;
    }

    protected static function writeJsonStore(string $filename, array $data): bool
    {
        $path = storage_path('app/' . $filename);
        if (!File::isDirectory(dirname($path))) {
            File::makeDirectory(dirname($path), 0755, true);
        }
        self::clearMemoryCache('store:' . $filename);
        return File::put($path, json_encode(array_values($data), JSON_PRETTY_PRINT)) !== false;
    }

    // -------------------------------------------------------------------------
    // Orders, Contact Messages, Bulk Inquiries & Warranty Registrations
    // -------------------------------------------------------------------------

    public static function getOrders(): array
    {
        return self::readJsonStore('orders.json', []);
    }

    public static function findOrder(string $orderNumber): ?array
    {
        foreach (self::getOrders() as $o) {
            if (($o['order_number'] ?? '') === $orderNumber) {
                return $o;
            }
        }
        return null;
    }

    /**
     * Resolve Indian HSN code for cookware/appliance line items.
     */
    public static function resolveHsnCode(array $item): string
    {
        if (!empty($item['hsn'])) {
            return (string) $item['hsn'];
        }
        $haystack = strtolower((string) (($item['category'] ?? '') . ' ' . ($item['name'] ?? '') . ' ' . ($item['series'] ?? '')));
        if (str_contains($haystack, 'mixer') || str_contains($haystack, 'blender') || str_contains($haystack, 'grinder') || str_contains($haystack, 'bullet')) {
            return '8509';
        }
        if (str_contains($haystack, 'tri-ply') || str_contains($haystack, 'stainless') || str_contains($haystack, 'cooker')) {
            return '7323';
        }
        return '7615';
    }

    /**
     * Convert numeric INR amount into Indian numbering system words.
     */
    public static function amountInWords(float $amount): string
    {
        $amount = round(max(0, $amount), 2);
        $rupees = (int) floor($amount);
        $paise = (int) round(($amount - $rupees) * 100);

        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        $twoDigit = static function (int $n) use ($ones, $tens): string {
            if ($n === 0) {
                return '';
            }
            if ($n < 20) {
                return $ones[$n];
            }
            return trim($tens[(int) floor($n / 10)] . ($n % 10 > 0 ? ' ' . $ones[$n % 10] : ''));
        };

        $convert = static function (int $n) use ($ones, $twoDigit): string {
            if ($n === 0) {
                return 'Zero';
            }
            $parts = [];
            if ($n >= 10000000) {
                $parts[] = $twoDigit((int) floor($n / 10000000)) . ' Crore';
                $n %= 10000000;
            }
            if ($n >= 100000) {
                $parts[] = $twoDigit((int) floor($n / 100000)) . ' Lakh';
                $n %= 100000;
            }
            if ($n >= 1000) {
                $parts[] = $twoDigit((int) floor($n / 1000)) . ' Thousand';
                $n %= 1000;
            }
            if ($n >= 100) {
                $parts[] = $ones[(int) floor($n / 100)] . ' Hundred';
                $n %= 100;
            }
            if ($n > 0) {
                $parts[] = $twoDigit($n);
            }
            return trim(implode(' ', $parts));
        };

        $result = 'Rupees ' . $convert($rupees);
        if ($paise > 0) {
            $result .= ' and ' . $twoDigit($paise) . ' Paise';
        }
        return $result . ' Only';
    }

    /**
     * Build normalized Tax Invoice dataset (line items, HSN, CGST/SGST vs IGST slabs, totals) for a given order.
     */
    public static function prepareInvoiceData(array $order, ?array $settings = null): array
    {
        $settings = $settings ?? self::getSettings();
        $cust = $order['customer'] ?? [];

        $sellerState = trim((string) ($settings['company_state'] ?? 'Maharashtra'));
        $customerState = trim((string) ($cust['state'] ?? $sellerState));
        $isIntraState = $sellerState !== '' && $customerState !== '' && strcasecmp($sellerState, $customerState) === 0;

        $gstMode = ($order['gst_mode'] ?? ($settings['gst_mode'] ?? 'inclusive')) === 'exclusive' ? 'exclusive' : 'inclusive';
        $subtotal = (float) ($order['subtotal'] ?? 0);
        $discount = (float) ($order['discount'] ?? 0);
        $netFactor = $subtotal > 0 ? max(0, ($subtotal - $discount) / $subtotal) : 1.0;

        $lines = [];
        $slabs = [];
        $taxableSum = 0.0;
        $gstSum = 0.0;
        $cgstSum = 0.0;
        $sgstSum = 0.0;
        $igstSum = 0.0;

        foreach (array_values($order['items'] ?? []) as $idx => $item) {
            $qty = max(1, (int) ($item['quantity'] ?? 1));
            $unitPrice = (float) ($item['price'] ?? 0);
            $lineGross = round($unitPrice * $qty, 2);
            $lineDiscount = round($lineGross * (1 - $netFactor), 2);
            $lineNet = round(max(0, $lineGross - $lineDiscount), 2);
            $rate = (float) ($item['gst_rate'] ?? ($settings['gst_default_rate'] ?? 12));

            if ($gstMode === 'exclusive') {
                $taxable = $lineNet;
                $gst = round($taxable * ($rate / 100), 2);
                $lineTotal = round($taxable + $gst, 2);
            } else {
                $taxable = $rate > 0 ? round($lineNet / (1 + ($rate / 100)), 2) : $lineNet;
                $gst = round($lineNet - $taxable, 2);
                $lineTotal = $lineNet;
            }

            if ($isIntraState) {
                $cgst = round($gst / 2, 2);
                $sgst = round($gst - $cgst, 2);
                $igst = 0.0;
            } else {
                $cgst = 0.0;
                $sgst = 0.0;
                $igst = $gst;
            }

            $hsn = self::resolveHsnCode($item);

            $lines[] = [
                'sr' => $idx + 1,
                'name' => $item['name'] ?? 'Bright Cookware',
                'sku' => $item['sku'] ?? '',
                'size' => $item['size'] ?? '',
                'category' => $item['category'] ?? '',
                'series' => $item['series'] ?? '',
                'hsn' => $hsn,
                'qty' => $qty,
                'unit_price' => $unitPrice,
                'gross' => $lineGross,
                'discount' => $lineDiscount,
                'taxable' => $taxable,
                'gst_rate' => $rate,
                'cgst' => $cgst,
                'sgst' => $sgst,
                'igst' => $igst,
                'gst_amount' => $gst,
                'total' => $lineTotal,
            ];

            $taxableSum = round($taxableSum + $taxable, 2);
            $gstSum = round($gstSum + $gst, 2);
            $cgstSum = round($cgstSum + $cgst, 2);
            $sgstSum = round($sgstSum + $sgst, 2);
            $igstSum = round($igstSum + $igst, 2);

            $rateKey = (string) $rate;
            if (!isset($slabs[$rateKey])) {
                $slabs[$rateKey] = [
                    'rate' => $rate,
                    'taxable' => 0.0,
                    'cgst' => 0.0,
                    'sgst' => 0.0,
                    'igst' => 0.0,
                    'gst' => 0.0,
                ];
            }
            $slabs[$rateKey]['taxable'] = round($slabs[$rateKey]['taxable'] + $taxable, 2);
            $slabs[$rateKey]['cgst'] = round($slabs[$rateKey]['cgst'] + $cgst, 2);
            $slabs[$rateKey]['sgst'] = round($slabs[$rateKey]['sgst'] + $sgst, 2);
            $slabs[$rateKey]['igst'] = round($slabs[$rateKey]['igst'] + $igst, 2);
            $slabs[$rateKey]['gst'] = round($slabs[$rateKey]['gst'] + $gst, 2);
        }

        ksort($slabs, SORT_NUMERIC);
        $grandTotal = (float) ($order['total'] ?? ($taxableSum + ($gstMode === 'exclusive' ? $gstSum : 0) + (float) ($order['shipping'] ?? 0)));

        return [
            'invoice_number' => 'INV-' . ($order['order_number'] ?? date('Ymd')),
            'seller' => [
                'legal_name' => $settings['company_legal_name'] ?? ($settings['brand_name'] ?? 'Bright Home Appliances'),
                'brand_name' => $settings['brand_name'] ?? 'Bright Home Appliances',
                'gstin' => $settings['company_gstin'] ?? '27AABCB1234F1Z5',
                'state' => $sellerState,
                'state_code' => (string) ($settings['company_state_code'] ?? '27'),
                'address' => $settings['address'] ?? '',
                'phone' => $settings['phone'] ?? '',
                'email' => $settings['email'] ?? '',
                'logo_url' => $settings['logo_url'] ?? '/images/bright_logo.png',
                'iso_number' => $settings['iso_number'] ?? 'ISO 9001:2015',
                'warranty_years' => (int) ($settings['warranty_years'] ?? 5),
                'terms' => $settings['invoice_terms'] ?? 'Goods once sold are covered under manufacturer replacement warranty terms.',
            ],
            'customer' => $cust,
            'is_intra_state' => $isIntraState,
            'place_of_supply' => $customerState ?: $sellerState,
            'gst_mode' => $gstMode,
            'lines' => $lines,
            'slabs' => array_values($slabs),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'taxable_total' => $taxableSum,
            'cgst_total' => $cgstSum,
            'sgst_total' => $sgstSum,
            'igst_total' => $igstSum,
            'gst_total' => $gstSum,
            'shipping' => (float) ($order['shipping'] ?? 0),
            'grand_total' => $grandTotal,
            'amount_in_words' => self::amountInWords($grandTotal),
        ];
    }

    public static function saveOrder(array $order): array
    {
        $orders = self::getOrders();
        $order['status'] = $order['status'] ?? 'Pending';
        $order['created_at'] = $order['created_at'] ?? date('Y-m-d H:i:s');
        array_unshift($orders, $order);
        self::writeJsonStore('orders.json', $orders);
        return $order;
    }

    public static function updateOrderStatus(string $orderNumber, string $status): bool
    {
        $orders = self::getOrders();
        $updated = false;
        foreach ($orders as &$o) {
            if (($o['order_number'] ?? '') === $orderNumber) {
                $o['status'] = $status;
                $o['updated_at'] = date('Y-m-d H:i:s');
                $updated = true;
                break;
            }
        }
        return $updated && self::writeJsonStore('orders.json', $orders);
    }

    public static function getContacts(): array
    {
        return self::readJsonStore('contacts.json', []);
    }

    public static function saveContact(array $contact): array
    {
        $list = self::getContacts();
        $contact['id'] = uniqid('MSG-');
        $contact['status'] = 'New';
        $contact['created_at'] = date('Y-m-d H:i:s');
        array_unshift($list, $contact);
        self::writeJsonStore('contacts.json', $list);
        return $contact;
    }

    public static function deleteContact(string $id): bool
    {
        $list = array_filter(self::getContacts(), fn($c) => ($c['id'] ?? '') !== $id);
        return self::writeJsonStore('contacts.json', $list);
    }

    public static function getBulkInquiries(): array
    {
        return self::readJsonStore('bulk_inquiries.json', []);
    }

    public static function saveBulkInquiry(array $inquiry): array
    {
        $list = self::getBulkInquiries();
        $inquiry['id'] = uniqid('BULK-');
        $inquiry['status'] = 'New';
        $inquiry['created_at'] = date('Y-m-d H:i:s');
        array_unshift($list, $inquiry);
        self::writeJsonStore('bulk_inquiries.json', $list);
        return $inquiry;
    }

    public static function updateBulkInquiryStatus(string $id, string $status): bool
    {
        $list = self::getBulkInquiries();
        foreach ($list as &$item) {
            if (($item['id'] ?? '') === $id) {
                $item['status'] = $status;
                return self::writeJsonStore('bulk_inquiries.json', $list);
            }
        }
        return false;
    }

    public static function getWarranties(): array
    {
        return self::readJsonStore('warranties.json', []);
    }

    public static function saveWarranty(array $cert): array
    {
        $list = self::getWarranties();
        $cert['created_at'] = date('Y-m-d H:i:s');
        array_unshift($list, $cert);
        self::writeJsonStore('warranties.json', $list);
        return $cert;
    }

    // -------------------------------------------------------------------------
    // Dynamic Coupons Manager
    // -------------------------------------------------------------------------

    public static function getDefaultCoupons(): array
    {
        return [
            ['code' => 'BRIGHT10', 'type' => 'percent', 'value' => 10, 'min_order' => 0, 'is_active' => true, 'description' => 'Official 10% Storewide Welcome Offer'],
            ['code' => 'FIRSTROTI', 'type' => 'percent', 'value' => 10, 'min_order' => 0, 'is_active' => true, 'description' => '10% Off First Kitchen Order'],
            ['code' => 'HEIRLOOM10', 'type' => 'percent', 'value' => 10, 'min_order' => 0, 'is_active' => true, 'description' => '10% Off Tri-Ply & Cookware'],
            ['code' => 'CHEF500', 'type' => 'flat', 'value' => 500, 'min_order' => 4000, 'is_active' => true, 'description' => 'Flat ₹500 Off on Orders Above ₹4,000'],
        ];
    }

    public static function getCoupons(): array
    {
        $list = self::readJsonStore('coupons.json', []);
        return !empty($list) ? $list : self::getDefaultCoupons();
    }

    public static function findActiveCoupon(string $code): ?array
    {
        $code = strtoupper(trim($code));
        foreach (self::getCoupons() as $c) {
            if (strtoupper((string) ($c['code'] ?? '')) === $code && !empty($c['is_active'])) {
                return $c;
            }
        }
        return null;
    }

    public static function saveCoupon(array $coupon): array
    {
        $list = self::getCoupons();
        $code = strtoupper(trim((string) $coupon['code']));
        $coupon['code'] = $code;
        $found = false;
        foreach ($list as $k => $item) {
            if (strtoupper((string) ($item['code'] ?? '')) === $code) {
                $list[$k] = array_merge($item, $coupon);
                $found = true;
                break;
            }
        }
        if (!$found) {
            $list[] = $coupon;
        }
        self::writeJsonStore('coupons.json', $list);
        return $coupon;
    }

    public static function deleteCoupon(string $code): bool
    {
        $code = strtoupper(trim($code));
        $filtered = array_filter(self::getCoupons(), fn($c) => strtoupper((string) ($c['code'] ?? '')) !== $code);
        return self::writeJsonStore('coupons.json', $filtered);
    }

    // -------------------------------------------------------------------------
    // Recipes Manager
    // -------------------------------------------------------------------------

    public static function getDefaultRecipes(): array
    {
        return [
            [
                'id' => 1,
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
                    'A2 Desi Cow Ghee or Cold-pressed Gingelly Oil',
                ],
                'steps' => [
                    'Heat your Bright Induction Tawa on medium-high flame until a drop of water sizzles and dances.',
                    'Rub the tawa lightly with half a cut onion dipped in cold-pressed oil.',
                    'Pour a ladle of smooth fermented batter in the center. In swift, continuous spiral circles, spread outwards.',
                    'Drizzle 1 tsp of pure cow ghee around the rim and across the surface.',
                    'Watch the batter turn amber gold. Roll into a crisp restaurant-style golden cone.',
                ],
            ],
            [
                'id' => 2,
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
                    '1 tbsp Kasuri Methi and fresh cream',
                ],
                'steps' => [
                    'Heat 2 tbsp oil in the Bright S.A.S Tri-Ply Kadai on medium flame.',
                    'Roast coarsely crushed whole spices until deeply aromatic; the aluminium core prevents spices from burning.',
                    'Add tomato puree and ginger-garlic paste. Cook until glossy oil separates naturally.',
                    'Toss in crunchy capsicum and soft paneer cubes. Simmer covered with the glass lid for 5 minutes.',
                    'Finish with crushed kasuri methi and ginger juliennes.',
                ],
            ],
            [
                'id' => 3,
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
                    '2 tbsp Pure Cow Ghee & Mint leaves',
                ],
                'steps' => [
                    'Heat ghee in the Bright Tri-Ply Cooker, temper with whole cinnamon, cardamom, and cloves.',
                    'Layer the spiced marinated vegetables, topped with half-cooked basmati rice and saffron milk.',
                    'Lock the outer lid securely with the precision whistle weight in place.',
                    'Cook on high flame for 1 whistle, then reduce to lowest simmer for 6 minutes.',
                    'Allow natural steam release. Open to reveal perfectly separated, aromatic grains.',
                ],
            ],
        ];
    }

    public static function getRecipes(): array
    {
        $list = self::readJsonStore('recipes.json', []);
        return !empty($list) ? $list : self::getDefaultRecipes();
    }

    public static function saveRecipe(array $recipe): array
    {
        $list = self::getRecipes();
        $id = !empty($recipe['id']) ? (int) $recipe['id'] : null;
        if ($id) {
            foreach ($list as $k => $item) {
                if ((int) ($item['id'] ?? 0) === $id) {
                    $list[$k] = array_merge($item, $recipe);
                    self::writeJsonStore('recipes.json', $list);
                    return $list[$k];
                }
            }
        }
        $maxId = 0;
        foreach ($list as $item) {
            if ((int) ($item['id'] ?? 0) > $maxId) {
                $maxId = (int) $item['id'];
            }
        }
        $recipe['id'] = $maxId + 1;
        $list[] = $recipe;
        self::writeJsonStore('recipes.json', $list);
        return $recipe;
    }

    public static function deleteRecipe(int $id): bool
    {
        $filtered = array_filter(self::getRecipes(), fn($r) => (int) ($r['id'] ?? 0) !== $id);
        return self::writeJsonStore('recipes.json', $filtered);
    }

    // -------------------------------------------------------------------------
    // Git Deployment History Logs
    // -------------------------------------------------------------------------

    public static function getDeployLogs(): array
    {
        return self::readJsonStore('deploy_logs.json', []);
    }

    public static function appendDeployLog(array $entry): void
    {
        $logs = self::getDeployLogs();
        $entry['timestamp'] = $entry['timestamp'] ?? date('Y-m-d H:i:s');
        array_unshift($logs, $entry);
        $logs = array_slice($logs, 0, 25);
        self::writeJsonStore('deploy_logs.json', $logs);
    }

    // -------------------------------------------------------------------------
    // Payment Gateways Configuration (PhonePe Dummy, Razorpay, Cashfree, Paytm, Stripe, COD)
    // -------------------------------------------------------------------------

    public static function getDefaultPaymentGateways(): array
    {
        return [
            'phonepe' => [
                'key' => 'phonepe',
                'name' => 'PhonePe Business / UPI Gateway',
                'label' => 'PhonePe (UPI, Wallets, Cards)',
                'description' => 'Pay instantly via PhonePe app, QR Scan, Google Pay, BHIM UPI, or Wallet.',
                'badge' => 'Recommended',
                'brand_color' => '#5F259F',
                'is_enabled' => true,
                'is_default' => true,
                'is_online' => true,
                'mode' => 'dummy',
                'fields' => [
                    'merchant_id' => 'PGTESTPAYUAT86',
                    'salt_key' => '96434309-7796-489d-8924-ab56988a6076',
                    'salt_index' => '1',
                    'upi_vpa' => 'brighthome@ybl',
                ],
                'field_schema' => [
                    ['key' => 'merchant_id', 'label' => 'Merchant ID', 'type' => 'text', 'placeholder' => 'e.g. PGTESTPAYUAT86'],
                    ['key' => 'salt_key', 'label' => 'Salt Key / Client Secret', 'type' => 'password', 'placeholder' => 'PhonePe API Salt Key'],
                    ['key' => 'salt_index', 'label' => 'Salt Index', 'type' => 'text', 'placeholder' => '1'],
                    ['key' => 'upi_vpa', 'label' => 'Merchant UPI VPA / Handle', 'type' => 'text', 'placeholder' => 'brighthome@ybl'],
                ],
            ],
            'razorpay' => [
                'key' => 'razorpay',
                'name' => 'Razorpay Checkout',
                'label' => 'Razorpay (Cards, UPI, NetBanking)',
                'description' => 'Accept Visa, MasterCard, RuPay, UPI & 50+ NetBanking options.',
                'badge' => 'Popular',
                'brand_color' => '#072654',
                'is_enabled' => false,
                'is_default' => false,
                'is_online' => true,
                'mode' => 'sandbox',
                'fields' => [
                    'key_id' => '',
                    'key_secret' => '',
                    'webhook_secret' => '',
                ],
                'field_schema' => [
                    ['key' => 'key_id', 'label' => 'Key ID', 'type' => 'text', 'placeholder' => 'rzp_test_xxxxxxxx'],
                    ['key' => 'key_secret', 'label' => 'Key Secret', 'type' => 'password', 'placeholder' => 'Razorpay Key Secret'],
                    ['key' => 'webhook_secret', 'label' => 'Webhook Secret', 'type' => 'password', 'placeholder' => 'Optional webhook secret'],
                ],
            ],
            'cashfree' => [
                'key' => 'cashfree',
                'name' => 'Cashfree Payments',
                'label' => 'Cashfree (UPI, Cards & EMI)',
                'description' => 'Fast UPI Intent, Cards & EMI checkout via Cashfree.',
                'badge' => 'Zero TDR UPI',
                'brand_color' => '#00BFA5',
                'is_enabled' => false,
                'is_default' => false,
                'is_online' => true,
                'mode' => 'sandbox',
                'fields' => [
                    'app_id' => '',
                    'secret_key' => '',
                ],
                'field_schema' => [
                    ['key' => 'app_id', 'label' => 'App ID', 'type' => 'text', 'placeholder' => 'TESTxxxxxxxx'],
                    ['key' => 'secret_key', 'label' => 'Secret Key', 'type' => 'password', 'placeholder' => 'Cashfree Secret Key'],
                ],
            ],
            'paytm' => [
                'key' => 'paytm',
                'name' => 'Paytm All-in-One',
                'label' => 'Paytm UPI, Wallet & Cards',
                'description' => 'Pay with Paytm Wallet, Postpaid, UPI & Debit/Credit Cards.',
                'badge' => 'Wallet + UPI',
                'brand_color' => '#00BAF2',
                'is_enabled' => false,
                'is_default' => false,
                'is_online' => true,
                'mode' => 'sandbox',
                'fields' => [
                    'merchant_id' => '',
                    'merchant_key' => '',
                    'website' => 'WEBSTAGING',
                ],
                'field_schema' => [
                    ['key' => 'merchant_id', 'label' => 'Merchant ID (MID)', 'type' => 'text', 'placeholder' => 'Paytm MID'],
                    ['key' => 'merchant_key', 'label' => 'Merchant Key', 'type' => 'password', 'placeholder' => 'Paytm Secret Key'],
                    ['key' => 'website', 'label' => 'Website Identifier', 'type' => 'text', 'placeholder' => 'WEBSTAGING or DEFAULT'],
                ],
            ],
            'stripe' => [
                'key' => 'stripe',
                'name' => 'Stripe Global Payments',
                'label' => 'Stripe International Cards',
                'description' => 'Accept domestic & international Visa, Mastercard, and Amex cards.',
                'badge' => 'International',
                'brand_color' => '#635BFF',
                'is_enabled' => false,
                'is_default' => false,
                'is_online' => true,
                'mode' => 'sandbox',
                'fields' => [
                    'publishable_key' => '',
                    'secret_key' => '',
                    'webhook_secret' => '',
                ],
                'field_schema' => [
                    ['key' => 'publishable_key', 'label' => 'Publishable Key', 'type' => 'text', 'placeholder' => 'pk_test_...'],
                    ['key' => 'secret_key', 'label' => 'Secret Key', 'type' => 'password', 'placeholder' => 'sk_test_...'],
                    ['key' => 'webhook_secret', 'label' => 'Webhook Signing Secret', 'type' => 'password', 'placeholder' => 'whsec_...'],
                ],
            ],
            'cod' => [
                'key' => 'cod',
                'name' => 'Cash on Delivery (COD)',
                'label' => 'Cash / UPI on Delivery (COD)',
                'description' => 'Pay in cash or scan courier UPI QR when cookware arrives at your doorstep.',
                'badge' => 'Pay at Doorstep',
                'brand_color' => '#1A1715',
                'is_enabled' => true,
                'is_default' => false,
                'is_online' => false,
                'mode' => 'live',
                'fields' => [
                    'extra_fee' => '0',
                    'max_order_amount' => '15000',
                    'instructions' => 'Pay directly to our delivery executive.',
                ],
                'field_schema' => [
                    ['key' => 'extra_fee', 'label' => 'Extra COD Handling Fee (Rs.)', 'type' => 'number', 'placeholder' => '0'],
                    ['key' => 'max_order_amount', 'label' => 'Max Eligible COD Order Total (Rs.)', 'type' => 'number', 'placeholder' => '15000'],
                    ['key' => 'instructions', 'label' => 'Customer Instructions', 'type' => 'text', 'placeholder' => 'Pay directly at doorstep'],
                ],
            ],
        ];
    }

    public static function getPaymentGateways(): array
    {
        $defaults = self::getDefaultPaymentGateways();
        $stored = self::readJsonStore('payment_gateways.json', []);
        if (!is_array($stored) || empty($stored)) {
            return $defaults;
        }

        $merged = [];
        foreach ($defaults as $key => $def) {
            $saved = $stored[$key] ?? [];
            $item = array_merge($def, is_array($saved) ? $saved : []);
            $item['fields'] = array_merge($def['fields'] ?? [], is_array($saved['fields'] ?? null) ? $saved['fields'] : []);
            $item['field_schema'] = $def['field_schema'];
            $merged[$key] = $item;
        }

        return $merged;
    }

    public static function getEnabledPaymentGateways(): array
    {
        $all = self::getPaymentGateways();
        $enabled = array_filter($all, fn ($g) => !empty($g['is_enabled']));
        if (empty($enabled)) {
            return [$all['phonepe']];
        }
        return $enabled;
    }

    public static function findPaymentGateway(string $key): ?array
    {
        $all = self::getPaymentGateways();
        return $all[$key] ?? null;
    }

    public static function savePaymentGateways(array $gateways): bool
    {
        $path = storage_path('app/payment_gateways.json');
        if (!File::isDirectory(dirname($path))) {
            File::makeDirectory(dirname($path), 0755, true);
        }
        self::clearMemoryCache('store:payment_gateways.json');
        return File::put($path, json_encode($gateways, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) !== false;
    }

    /**
     * Reset to default settings, products, categories, and pages
     */
    public static function resetToDefaults(): void
    {
        self::saveSettings(self::getDefaultSettings());
        self::saveProductsToFile(self::getDefaultProducts());
        self::saveCategoriesToFile(self::getDefaultCategories());
        self::savePagesToFile(self::getDefaultPages());
        self::saveSeriesToFile(self::getDefaultSeries());
        self::saveProductTypesToFile(self::getDefaultProductTypes());
        self::clearMemoryCache();
    }
}
