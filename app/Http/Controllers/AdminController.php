<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SiteConfigService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Admin Dashboard Overview
     */
    public function dashboard()
    {
        $settings = SiteConfigService::getSettings();
        $products = SiteConfigService::getProducts();

        $categories = [];
        foreach ($products as $p) {
            $cat = $p['category'] ?? 'other';
            $categories[$cat] = ($categories[$cat] ?? 0) + 1;
        }

        $orders = SiteConfigService::getOrders();
        $inquiries = SiteConfigService::getBulkInquiries();
        $contacts = SiteConfigService::getContacts();
        $warranties = SiteConfigService::getWarranties();
        $coupons = SiteConfigService::getCoupons();
        $deployLogs = SiteConfigService::getDeployLogs();

        $stats = [
            'orders_count' => count($orders),
            'pending_orders' => count(array_filter($orders, fn ($o) => ($o['status'] ?? 'pending') === 'pending')),
            'inquiries_count' => count($inquiries) + count($contacts),
            'warranties_count' => count($warranties),
            'active_coupons' => count(array_filter($coupons, fn ($c) => !empty($c['is_active']))),
            'latest_deploy' => $deployLogs[0] ?? null,
        ];

        return view('admin.dashboard', compact('settings', 'products', 'categories', 'stats'));
    }

    /**
     * Theme & Dynamic Settings Page
     */
    public function settings()
    {
        $settings = SiteConfigService::getSettings();
        return view('admin.settings', compact('settings'));
    }

    /**
     * Save Theme & Dynamic Settings
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'brand_name' => 'required|string|max:100',
            'brand_tagline' => 'nullable|string|max:200',
            'primary_color' => 'required|string|max:20',
            'secondary_color' => 'required|string|max:20',
            'accent_color' => 'required|string|max:20',
            'bg_color' => 'required|string|max:20',
            'text_color' => 'required|string|max:20',
            'font_heading' => 'required|string|max:50',
            'font_body' => 'required|string|max:50',
            'model_scale' => 'required|numeric|min:0.4|max:1.5',
            'transition_smoothness' => 'required|numeric|min:0.01|max:0.15',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:300',
            'announcement' => 'nullable|string|max:200',
            'banner_title' => 'nullable|string|max:100',
            'banner_subtitle' => 'nullable|string|max:250',
            'about_vision' => 'nullable|string|max:500',
            'about_mission' => 'nullable|string|max:500',
            'logo_url' => 'nullable|string|max:255',
            'emblem_url' => 'nullable|string|max:255',
            'default_theme' => 'nullable|string|in:day,night,bright,light',
            'free_shipping_min' => 'nullable|numeric|min:0',
            'warranty_years' => 'nullable|integer|min:1|max:25',
            'google_site_verification' => 'nullable|string|max:120',
            'seo_keywords' => 'nullable|string|max:500',
        ]);

        // Handle uploaded logo if provided
        if ($request->hasFile('logo_file')) {
            $file = $request->file('logo_file');
            $fileName = 'custom_logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $fileName);
            $validated['logo_url'] = '/images/' . $fileName;
        }

        $merged = array_merge(SiteConfigService::getSettings(), array_filter($validated, fn ($v) => $v !== null));
        SiteConfigService::saveSettings($merged);

        return redirect()->route('admin.settings')->with('success', 'Theme & Website settings saved successfully! Live preview updated.');
    }

    /**
     * Category, Series & Product Type Management View
     */
    public function categories()
    {
        $categories = SiteConfigService::getCategories(false);
        $seriesList = SiteConfigService::getSeries();
        $productTypes = SiteConfigService::getProductTypes();
        $settings = SiteConfigService::getSettings();
        return view('admin.categories', compact('categories', 'seriesList', 'productTypes', 'settings'));
    }

    /**
     * Store or Update Category
     */
    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100',
            'icon' => 'nullable|string|max:10',
            'badge' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:300',
            'parent_slug' => 'nullable|string|max:100',
            'gst_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);
        }
        $validated['parent_slug'] = !empty($validated['parent_slug']) ? $validated['parent_slug'] : null;
        $validated['is_visible'] = $request->has('is_visible');
        if ($request->filled('gst_rate')) {
            $validated['gst_rate'] = (float) $validated['gst_rate'];
        } else {
            unset($validated['gst_rate']);
        }

        SiteConfigService::saveCategory($validated);

        return redirect()->route('admin.categories')->with('success', 'Category "' . $validated['name'] . '" saved successfully!');
    }

    /**
     * Delete Category
     */
    public function deleteCategory($slug)
    {
        SiteConfigService::deleteCategory($slug);
        return redirect()->route('admin.categories')->with('success', 'Category removed successfully.');
    }

    /**
     * Store or Update Series
     */
    public function storeSeries(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100',
            'category_slug' => 'nullable|string|max:100',
            'badge' => 'nullable|string|max:80',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);
        }

        SiteConfigService::saveSeries($validated);

        return redirect()->route('admin.categories')->with('success', 'Series "' . $validated['name'] . '" saved successfully!');
    }

    /**
     * Delete Series
     */
    public function deleteSeries($slug)
    {
        SiteConfigService::deleteSeries($slug);
        return redirect()->route('admin.categories')->with('success', 'Series removed successfully.');
    }

    /**
     * Store or Update Product Type
     */
    public function storeProductType(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100',
            'group' => 'nullable|string|max:50',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);
        }

        SiteConfigService::saveProductType($validated);

        return redirect()->route('admin.categories')->with('success', 'Product type "' . $validated['name'] . '" saved successfully!');
    }

    /**
     * Delete Product Type
     */
    public function deleteProductType($slug)
    {
        SiteConfigService::deleteProductType($slug);
        return redirect()->route('admin.categories')->with('success', 'Product type removed successfully.');
    }

    /**
     * Homepage & Sections Content Editor View
     */
    public function content()
    {
        $settings = SiteConfigService::getSettings();
        $products = SiteConfigService::getProducts();
        return view('admin.content', compact('settings', 'products'));
    }

    /**
     * Update Homepage & Sections Content
     */
    public function updateContent(Request $request)
    {
        $validated = $request->validate([
            'default_home_product_id' => 'nullable|integer|min:1',
            // Hero
            'banner_title' => 'required|string|max:120',
            'banner_subtitle' => 'required|string|max:300',
            'hero_bullet_1' => 'nullable|string|max:200',
            'hero_bullet_2' => 'nullable|string|max:200',
            'hero_bullet_3' => 'nullable|string|max:200',

            // Benefits Badges
            'benefits_title' => 'nullable|string|max:150',
            'benefits_subtitle' => 'nullable|string|max:300',
            'badge_1_val' => 'nullable|string|max:20',
            'badge_1_label' => 'nullable|string|max:50',
            'badge_1_desc' => 'nullable|string|max:100',
            'badge_2_val' => 'nullable|string|max:20',
            'badge_2_label' => 'nullable|string|max:50',
            'badge_2_desc' => 'nullable|string|max:100',
            'badge_3_val' => 'nullable|string|max:20',
            'badge_3_label' => 'nullable|string|max:50',
            'badge_3_desc' => 'nullable|string|max:100',
            'badge_4_val' => 'nullable|string|max:20',
            'badge_4_label' => 'nullable|string|max:50',
            'badge_4_desc' => 'nullable|string|max:100',

            // Metallurgy 3D Layers
            'layer_1_title' => 'nullable|string|max:100',
            'layer_1_desc' => 'nullable|string|max:200',
            'layer_2_title' => 'nullable|string|max:100',
            'layer_2_desc' => 'nullable|string|max:200',
            'layer_3_title' => 'nullable|string|max:100',
            'layer_3_desc' => 'nullable|string|max:200',

            // Vision & Mission
            'about_vision' => 'nullable|string|max:500',
            'about_mission' => 'nullable|string|max:500',

            // Catalog section
            'catalog_tagline' => 'nullable|string|max:100',
            'catalog_title' => 'nullable|string|max:120',

            // Why Tri-Ply
            'why_tagline' => 'nullable|string|max:100',
            'why_title' => 'nullable|string|max:150',
            'why_desc1' => 'nullable|string|max:600',
            'why_desc2' => 'nullable|string|max:600',
            'why_bullet1' => 'nullable|string|max:100',
            'why_bullet2' => 'nullable|string|max:100',
            'why_bullet3' => 'nullable|string|max:100',

            // Commercial & Announcement
            'announcement' => 'nullable|string|max:250',
            'free_shipping_min' => 'nullable|numeric|min:0',
            'coupon_code' => 'nullable|string|max:30',
            'coupon_discount' => 'nullable|numeric|min:0|max:100',
            'warranty_years' => 'nullable|numeric|min:1|max:100',

            // Hero Product Showcase, Positioning & Rotation
            'hero_layout_position' => 'nullable|string|in:right,left,center',
            'hero_showcase_image' => 'nullable|string|max:300',
            'hero_gallery_raw' => 'nullable|string|max:2000',
            'hero_rotation_speed' => 'nullable|numeric|min:0|max:12',
            'hero_image_offset_x' => 'nullable|numeric|min:-200|max:200',
            'hero_image_offset_y' => 'nullable|numeric|min:-200|max:200',

            // ISI Certification Section (Use verified client ISI number when supplied)
            'isi_number' => 'nullable|string|max:60',
            'isi_title' => 'nullable|string|max:150',
            'isi_description' => 'nullable|string|max:500',
            'iso_number' => 'nullable|string|max:60',
            'iso_title' => 'nullable|string|max:150',
            'iso_description' => 'nullable|string|max:500',

            // Homepage Category Banners
            'cat_nonstick_title' => 'nullable|string|max:120',
            'cat_nonstick_subtitle' => 'nullable|string|max:300',
            'cat_nonstick_banner' => 'nullable|string|max:300',
            'cat_anodised_title' => 'nullable|string|max:120',
            'cat_anodised_subtitle' => 'nullable|string|max:300',
            'cat_anodised_banner' => 'nullable|string|max:300',
            'cat_triply_title' => 'nullable|string|max:120',
            'cat_triply_subtitle' => 'nullable|string|max:300',
            'cat_triply_banner' => 'nullable|string|max:300',
        ]);

        $validated['hero_auto_rotate'] = $request->has('hero_auto_rotate');
        $validated['show_hero_showcase'] = $request->has('show_hero_showcase');
        $validated['show_3d_sequence'] = $request->has('show_3d_sequence');
        $validated['show_nonstick_section'] = $request->has('show_nonstick_section');
        $validated['show_anodised_section'] = $request->has('show_anodised_section');
        $validated['show_triply_section'] = $request->has('show_triply_section');
        $validated['show_layer_section'] = $request->has('show_layer_section');
        $validated['show_iso_section'] = $request->has('show_iso_section');
        $validated['show_vision_section'] = $request->has('show_vision_section');
        $validated['show_catalog_section'] = $request->has('show_catalog_section');

        if ($request->hasFile('hero_showcase_file')) {
            $file = $request->file('hero_showcase_file');
            $fileName = 'hero_showcase_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $fileName);
            $validated['hero_showcase_image'] = '/images/' . $fileName;
        }

        if (isset($validated['hero_gallery_raw'])) {
            $lines = array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", "", $validated['hero_gallery_raw'])))));
            if (!empty($lines)) {
                $validated['hero_gallery_images'] = $lines;
            }
            unset($validated['hero_gallery_raw']);
        }

        SiteConfigService::saveSettings($validated);

        return redirect()->route('admin.content')->with('success', 'Frontend content, hero showcase & section texts updated successfully!');
    }

    /**
     * Pages Management List
     */
    public function pages()
    {
        $pages = SiteConfigService::getPages();
        $settings = SiteConfigService::getSettings();
        return view('admin.pages.index', compact('pages', 'settings'));
    }

    /**
     * Edit Page with WYSIWYG Rich Editor
     */
    public function editPage($slug)
    {
        $page = SiteConfigService::getPage($slug);
        if (!$page) {
            return redirect()->route('admin.pages')->with('error', 'Page not found.');
        }
        $settings = SiteConfigService::getSettings();
        return view('admin.pages.edit', compact('page', 'settings'));
    }

    /**
     * Update Page Content and Styling
     */
    public function updatePage(Request $request, $slug)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:120',
            'banner_title' => 'nullable|string|max:120',
            'banner_image' => 'nullable|string|max:300',
            'badge' => 'nullable|string|max:100',
            'tagline' => 'nullable|string|max:300',
            'meta_description' => 'nullable|string|max:300',
            'content_html' => 'required|string',
        ]);

        $validated['slug'] = $slug;
        $validated['is_active'] = $request->has('is_active');

        // Handle banner image upload if provided
        if ($request->hasFile('banner_file')) {
            $file = $request->file('banner_file');
            $fileName = 'page_banner_' . $slug . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $fileName);
            $validated['banner_image'] = '/images/' . $fileName;
        }

        SiteConfigService::savePage($validated);

        return redirect()->route('admin.pages.edit', $slug)->with('success', 'Page "' . $validated['title'] . '" saved and published successfully! Frontend updated.');
    }

    /**
     * Reset Page to Live Site Defaults
     */
    public function resetPage($slug)
    {
        $page = SiteConfigService::resetPageToDefault($slug);
        if (!$page) {
            return redirect()->route('admin.pages')->with('error', 'Unable to reset page.');
        }
        return redirect()->route('admin.pages.edit', $slug)->with('success', 'Page restored to authentic live site defaults!');
    }

    /**
     * Products List View
     */
    public function products()
    {
        $products = SiteConfigService::getProducts();
        $settings = SiteConfigService::getSettings();
        return view('admin.products.index', compact('products', 'settings'));
    }

    /**
     * Create Product Form
     */
    public function createProduct()
    {
        $settings = SiteConfigService::getSettings();
        $categories = SiteConfigService::getCategories(false);
        $seriesList = SiteConfigService::getSeries();
        $productTypes = SiteConfigService::getProductTypes();
        $product = null;
        return view('admin.products.form', compact('settings', 'categories', 'seriesList', 'productTypes', 'product'));
    }

    /**
     * Store New Product
     */
    public function storeProduct(Request $request)
    {
        $data = $this->extractProductData($request);
        $saved = SiteConfigService::saveProduct($data);

        if ($request->has('make_default') && !empty($saved['id'])) {
            SiteConfigService::setDefaultHomeProduct((int) $saved['id']);
        }

        return redirect()->route('admin.products')->with('success', 'Product added successfully to catalog!');
    }

    /**
     * Edit Product Form
     */
    public function editProduct($id)
    {
        $product = SiteConfigService::findProduct($id);
        if (!$product) {
            return redirect()->route('admin.products')->with('error', 'Product not found.');
        }
        $settings = SiteConfigService::getSettings();
        $categories = SiteConfigService::getCategories(false);
        $seriesList = SiteConfigService::getSeries();
        $productTypes = SiteConfigService::getProductTypes();
        return view('admin.products.form', compact('settings', 'categories', 'seriesList', 'productTypes', 'product'));
    }

    /**
     * Update Product
     */
    public function updateProduct(Request $request, $id)
    {
        $data = $this->extractProductData($request);
        $data['id'] = (int) $id;
        SiteConfigService::saveProduct($data);

        if ($request->has('make_default')) {
            SiteConfigService::setDefaultHomeProduct((int) $id);
        }

        return redirect()->route('admin.products')->with('success', 'Product updated successfully!');
    }

    /**
     * Make Product Default on Home Screen
     */
    public function makeDefaultProduct($id)
    {
        $product = SiteConfigService::findProduct($id);
        if (!$product) {
            return redirect()->route('admin.products')->with('error', 'Product not found.');
        }

        // Ensure default product is visible on both storefront and home
        SiteConfigService::saveProduct([
            'id' => (int) $id,
            'is_visible' => true,
            'show_on_home' => true,
        ]);
        SiteConfigService::setDefaultHomeProduct((int) $id);

        return redirect()->route('admin.products')->with('success', '"' . $product['name'] . '" is now the default product on the Home screen!');
    }

    /**
     * Toggle Product Visibility (show_on_home or is_visible)
     */
    public function toggleProductVisibility(Request $request, $id)
    {
        $product = SiteConfigService::findProduct($id);
        if (!$product) {
            return redirect()->route('admin.products')->with('error', 'Product not found.');
        }

        $field = $request->input('field', 'show_on_home');
        if (!in_array($field, ['show_on_home', 'is_visible'], true)) {
            $field = 'show_on_home';
        }

        $newVal = empty($product[$field]);
        SiteConfigService::saveProduct([
            'id' => (int) $id,
            $field => $newVal,
        ]);

        $label = $field === 'show_on_home'
            ? ($newVal ? 'shown on Home screen' : 'hidden from Home screen')
            : ($newVal ? 'visible on storefront' : 'hidden from storefront');

        return redirect()->route('admin.products')->with('success', '"' . $product['name'] . '" is now ' . $label . '.');
    }

    /**
     * Delete Product
     */
    public function deleteProduct($id)
    {
        SiteConfigService::deleteProduct((int) $id);
        return redirect()->route('admin.products')->with('success', 'Product removed from catalog.');
    }

    /**
     * Duplicate an existing Product record cleanly
     */
    public function duplicateProduct($id)
    {
        $source = SiteConfigService::findProduct($id);
        if (!$source) {
            return redirect()->route('admin.products')->with('error', 'Source product not found.');
        }

        $copy = $source;
        unset($copy['id'], $copy['_relevance_score']);
        $copy['name'] = ($source['name'] ?? 'Cookware') . ' (Copy)';
        $copy['slug'] = \Illuminate\Support\Str::slug($copy['name']) . '-' . time();
        $copy['sku'] = !empty($source['sku']) ? ($source['sku'] . '-COPY-' . rand(10, 99)) : '';
        $copy['show_on_home'] = false;

        $saved = SiteConfigService::saveProduct($copy);

        return redirect()->route('admin.products.edit', $saved['id'])
            ->with('success', 'Product duplicated! Update the title, SKU, or sizes and save when ready.');
    }

    /**
     * Reset to Bright Home Defaults
     */
    public function resetDefaults()
    {
        SiteConfigService::resetToDefaults();
        return redirect()->route('admin.dashboard')->with('success', 'Restored official Bright Home Appliances products & theme settings!');
    }

    /**
     * Helper to parse and sanitize product input data
     */
    protected function extractProductData(Request $request): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'subtitle' => 'nullable|string|max:200',
            'category' => 'required|string|max:50',
            'category_name' => 'nullable|string|max:50',
            'subcategory' => 'nullable|string|max:50',
            'secondary_categories' => 'nullable|array',
            'secondary_categories.*' => 'string|max:50',
            'series' => 'nullable|string|max:80',
            'product_type' => 'nullable|string|max:80',
            'sku' => 'nullable|string|max:60',
            'material' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'gst_rate' => 'nullable|numeric|min:0|max:100',
            'badge' => 'nullable|string|max:50',
            'accent_tag' => 'nullable|string|max:50',
            'image' => 'nullable|string|max:255',
            'model_key' => 'required|string|in:kadhai,tawa,cooker,frypan',
            'diameter' => 'nullable|string|max:100',
            'weight' => 'nullable|string|max:50',
            'thickness' => 'nullable|string|max:50',
            'compatibility' => 'nullable|string|max:150',
            'description' => 'required|string',
            'benefits_raw' => 'nullable|string',
            'layers_raw' => 'nullable|string',
            'gallery_raw' => 'nullable|string',
            'certifications_raw' => 'nullable|string',
            'coating_technology' => 'nullable|string|max:150',
            'coating_layers_count' => 'nullable|integer|min:1|max:10',
            'coating_summary' => 'nullable|string|max:500',
            'meta_title' => 'nullable|string|max:160',
            'meta_description' => 'nullable|string|max:320',
            'in_stock' => 'nullable|boolean',
        ]);

        // Process benefits lines
        $benefits = [];
        if (!empty($validated['benefits_raw'])) {
            $lines = explode("\n", str_replace("\r", "", $validated['benefits_raw']));
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if (!empty($trimmed)) {
                    $benefits[] = $trimmed;
                }
            }
        }
        if (empty($benefits)) {
            $benefits = [
                'Engineered for maximum thermal efficiency',
                'Durable heavy-duty construction with lifetime stability',
                'Hygienic food-grade surface',
                'Compatible with Gas and Induction stoves'
            ];
        }

        // Process layers lines (Title | Description)
        $layers = [];
        if (!empty($validated['layers_raw'])) {
            $lines = explode("\n", str_replace("\r", "", $validated['layers_raw']));
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if (!empty($trimmed)) {
                    $parts = explode('|', $trimmed, 2);
                    $layers[] = [
                        'title' => trim($parts[0] ?? 'Layer'),
                        'desc' => trim($parts[1] ?? 'Engineered metallurgical cladding for uniform heat retention.')
                    ];
                }
            }
        }
        if (empty($layers)) {
            $layers = [
                ['title' => 'Induction 430 Stainless Base', 'desc' => 'Magnetic outer armor resistant to warping.'],
                ['title' => '99.5% Pure Aluminium Core', 'desc' => 'Thermal conductor spreading radiant heat edge to edge.'],
                ['title' => 'Food Grade 304 Surgical Steel', 'desc' => 'Non-reactive, safe, low-stick cooking surface.']
            ];
        }

        // Handle uploaded primary image
        $primaryImage = $validated['image'] ?: '/images/bright_kadai.jpg';
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = 'prod_' . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $fileName);
            $primaryImage = '/images/' . $fileName;
        }

        // Handle multiple gallery images (from textarea and/or file uploads)
        $images = [$primaryImage];
        if (!empty($validated['gallery_raw'])) {
            $rawImgs = explode("\n", str_replace("\r", "", $validated['gallery_raw']));
            foreach ($rawImgs as $rImg) {
                $trimmed = trim($rImg);
                if (!empty($trimmed) && !in_array($trimmed, $images)) {
                    $images[] = $trimmed;
                }
            }
        }
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $gFile) {
                if ($gFile && $gFile->isValid()) {
                    $gName = 'gallery_' . time() . '_' . rand(1000, 9999) . '.' . $gFile->getClientOriginalExtension();
                    $gFile->move(public_path('images'), $gName);
                    $images[] = '/images/' . $gName;
                }
            }
        }

        $slug = \Illuminate\Support\Str::slug($validated['name']);

        $categoryName = $validated['category_name'];
        if (empty($categoryName)) {
            $allCats = SiteConfigService::getCategories();
            foreach ($allCats as $c) {
                if ($c['slug'] === $validated['category']) {
                    $categoryName = $c['name'];
                    break;
                }
            }
        }
        if (empty($categoryName)) {
            $categoryName = ucfirst($validated['category']);
        }

        // Certifications list
        $certifications = [];
        if (!empty($validated['certifications_raw'])) {
            $certifications = array_values(array_filter(array_map('trim', explode(',', $validated['certifications_raw']))));
        }

        // Coating details (for Non-Stick / coated products)
        $coatingDetails = null;
        if (!empty($validated['coating_technology']) || !empty($validated['coating_summary'])) {
            $coatingDetails = [
                'technology' => $validated['coating_technology'] ?? 'Multi-Layer Non-Stick Coating',
                'layers_count' => (int) ($validated['coating_layers_count'] ?? 3),
                'pfoa_free' => $request->has('coating_pfoa_free'),
                'metal_spoon_safe' => $request->has('coating_metal_spoon_safe'),
                'summary' => $validated['coating_summary'] ?? '',
            ];
        }

        // Variants / Sizes Repeater
        $variants = [];
        $vSizes = $request->input('variant_size', []);
        $vSkus = $request->input('variant_sku', []);
        $vPrices = $request->input('variant_price', []);
        $vOrigPrices = $request->input('variant_original_price', []);
        $vWeights = $request->input('variant_weight', []);
        $vThickness = $request->input('variant_thickness', []);
        $vImages = $request->input('variant_image', []);
        $vStocks = $request->input('variant_in_stock', []);

        if (is_array($vSizes)) {
            foreach ($vSizes as $idx => $sizeLabel) {
                $sizeTrim = trim((string) $sizeLabel);
                if ($sizeTrim === '') {
                    continue;
                }
                $vSku = trim((string) ($vSkus[$idx] ?? ''));
                $vPrice = is_numeric($vPrices[$idx] ?? null) ? (float) $vPrices[$idx] : (float) $validated['price'];
                $vOrig = is_numeric($vOrigPrices[$idx] ?? null) ? (float) $vOrigPrices[$idx] : (float) ($validated['original_price'] ?: $vPrice * 1.25);
                $variants[] = [
                    'id' => ($vSku ?: $slug) . '-v' . ($idx + 1),
                    'size' => $sizeTrim,
                    'sku' => $vSku ?: strtoupper(substr($slug, 0, 8)) . '-' . ($idx + 1),
                    'price' => $vPrice,
                    'original_price' => $vOrig,
                    'weight' => trim((string) ($vWeights[$idx] ?? ($validated['weight'] ?? '1.2 kg'))),
                    'thickness' => trim((string) ($vThickness[$idx] ?? ($validated['thickness'] ?? '2.5 mm'))),
                    'image' => trim((string) ($vImages[$idx] ?? $primaryImage)) ?: $primaryImage,
                    'in_stock' => isset($vStocks[$idx]) ? ((string) $vStocks[$idx] === '1') : true,
                ];
            }
        }

        return [
            'name' => $validated['name'],
            'slug' => $slug,
            'subtitle' => $validated['subtitle'] ?? '',
            'category' => $validated['category'],
            'category_name' => $categoryName,
            'subcategory' => !empty($validated['subcategory']) ? $validated['subcategory'] : $validated['category'],
            'secondary_categories' => array_values($validated['secondary_categories'] ?? []),
            'series' => $validated['series'] ?? 'Classic Series',
            'product_type' => $validated['product_type'] ?? 'Cookware',
            'sku' => $validated['sku'] ?? '',
            'material' => $validated['material'] ?? 'Stainless Steel',
            'price' => (float) $validated['price'],
            'original_price' => (float) ($validated['original_price'] ?: $validated['price'] * 1.25),
            'gst_custom_rate' => $request->filled('gst_rate') ? (float) $validated['gst_rate'] : null,
            'badge' => $validated['badge'] ?? '',
            'accent_color' => '#ED1C24',
            'accent_tag' => $validated['accent_tag'] ?? 'Authentic Quality',
            'image' => $primaryImage,
            'images' => array_values(array_unique($images)),
            'model_key' => $validated['model_key'],
            'diameter' => !empty($variants[0]['size']) ? $variants[0]['size'] : ($validated['diameter'] ?? 'Standard Size'),
            'weight' => $validated['weight'] ?? '1.2 kg',
            'thickness' => $validated['thickness'] ?? '2.5 mm',
            'compatibility' => $validated['compatibility'] ?? 'Gas, Induction, Ceramic',
            'induction_compatible' => $request->has('induction_compatible'),
            'iso_certified' => $request->has('iso_certified'),
            'certifications' => $certifications,
            'coating_details' => $coatingDetails,
            'variants' => $variants,
            'description' => $validated['description'],
            'meta_title' => $validated['meta_title'] ?? '',
            'meta_description' => $validated['meta_description'] ?? '',
            'benefits' => $benefits,
            'layers' => $layers,
            'rating' => 4.9,
            'reviews_count' => rand(120, 450),
            'in_stock' => $request->has('in_stock'),
            'is_visible' => $request->has('is_visible'),
            'show_on_home' => $request->has('show_on_home'),
        ];
    }

    /**
     * Orders, Bulk Inquiries, Contacts & Warranties CRM
     */
    public function orders()
    {
        $orders = SiteConfigService::getOrders();
        $bulkInquiries = SiteConfigService::getBulkInquiries();
        $contacts = SiteConfigService::getContacts();
        $warranties = SiteConfigService::getWarranties();

        return view('admin.orders', compact('orders', 'bulkInquiries', 'contacts', 'warranties'));
    }

    public function updateOrderStatus(Request $request, string $orderNumber)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:pending,confirmed,shipped,delivered,cancelled',
        ]);

        SiteConfigService::updateOrderStatus($orderNumber, $validated['status']);

        return redirect()->route('admin.orders')->with('success', "Order {$orderNumber} status updated to " . ucfirst($validated['status']) . '.');
    }

    /**
     * Render Printable Tax Invoice for Any Order in Admin
     */
    public function orderInvoice(string $orderNumber)
    {
        $order = SiteConfigService::findOrder($orderNumber);
        if (!$order) {
            return redirect()->route('admin.orders')->with('error', "Order {$orderNumber} not found.");
        }

        $settings = SiteConfigService::getSettings();
        $invoice = SiteConfigService::prepareInvoiceData($order, $settings);
        $isAdmin = true;

        return view('invoice', compact('order', 'invoice', 'settings', 'isAdmin'));
    }

    public function exportOrdersCsv()
    {
        $orders = SiteConfigService::getOrders();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="bright-home-orders-' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Order Number', 'Date', 'Customer Name', 'Email', 'Phone', 'City', 'State', 'Payment Method', 'Subtotal', 'Taxable Amount', 'GST Total', 'Discount', 'Shipping', 'Total', 'Status', 'Items']);
            foreach ($orders as $order) {
                $cust = $order['customer'] ?? [];
                $items = collect($order['items'] ?? [])->map(fn ($i) => ($i['name'] ?? 'Item') . ' x' . ($i['quantity'] ?? 1))->implode('; ');
                fputcsv($out, [
                    $order['order_number'] ?? '',
                    $order['date'] ?? '',
                    trim(($cust['first_name'] ?? '') . ' ' . ($cust['last_name'] ?? '')),
                    $cust['email'] ?? '',
                    $cust['phone'] ?? '',
                    $cust['city'] ?? '',
                    $cust['state'] ?? '',
                    $order['payment_method'] ?? '',
                    $order['subtotal'] ?? 0,
                    $order['taxable_amount'] ?? ($order['subtotal'] ?? 0),
                    $order['gst_total'] ?? 0,
                    $order['discount'] ?? 0,
                    $order['shipping'] ?? 0,
                    $order['total'] ?? 0,
                    $order['status'] ?? 'pending',
                    $items,
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function updateBulkInquiryStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:new,quoted,closed',
        ]);

        SiteConfigService::updateBulkInquiryStatus($id, $validated['status']);

        return redirect()->route('admin.orders')->with('success', 'Bulk inquiry status updated.');
    }

    public function deleteContact(string $id)
    {
        SiteConfigService::deleteContact($id);
        return redirect()->route('admin.orders')->with('success', 'Contact message deleted.');
    }

    /**
     * Coupons & Shipping Threshold Manager
     */
    public function coupons()
    {
        $coupons = SiteConfigService::getCoupons();
        $settings = SiteConfigService::getSettings();
        $categories = SiteConfigService::getCategories(false);
        return view('admin.coupons', compact('coupons', 'settings', 'categories'));
    }

    public function updateGstSettings(Request $request)
    {
        $validated = $request->validate([
            'gst_mode' => 'required|string|in:inclusive,exclusive',
            'gst_default_rate' => 'required|numeric|min:0|max:100',
            'category_gst' => 'nullable|array',
            'category_gst.*' => 'nullable|numeric|min:0|max:100',
            'company_legal_name' => 'nullable|string|max:150',
            'company_gstin' => 'nullable|string|max:30',
            'company_state' => 'nullable|string|max:80',
            'company_state_code' => 'nullable|string|max:10',
            'invoice_terms' => 'nullable|string|max:500',
        ]);

        $settings = SiteConfigService::getSettings();
        $rates = $settings['gst_category_rates'] ?? [];
        foreach (($validated['category_gst'] ?? []) as $slug => $rateVal) {
            if ($rateVal !== null && $rateVal !== '') {
                $rates[(string) $slug] = (float) $rateVal;
            }
        }

        $payload = [
            'gst_mode' => $validated['gst_mode'],
            'gst_default_rate' => (float) $validated['gst_default_rate'],
            'gst_category_rates' => $rates,
        ];
        foreach (['company_legal_name', 'company_gstin', 'company_state', 'company_state_code', 'invoice_terms'] as $invField) {
            if (array_key_exists($invField, $validated) && $validated[$invField] !== null) {
                $payload[$invField] = trim((string) $validated[$invField]);
            }
        }

        SiteConfigService::saveSettings($payload);

        // Also sync saved categories file if present so categories.blade.php and storefront match
        if (\Illuminate\Support\Facades\File::exists(SiteConfigService::getCategoriesPath())) {
            $cats = SiteConfigService::getCategories(false);
            foreach ($cats as &$c) {
                $cSlug = $c['slug'] ?? '';
                if (isset($rates[$cSlug])) {
                    $c['gst_rate'] = (float) $rates[$cSlug];
                }
            }
            unset($c);
            SiteConfigService::saveCategoriesToFile($cats);
        }

        return redirect()->route('admin.coupons')->with('success', 'GST tax slabs and category rates updated across storefront & checkout!');
    }

    public function storeCoupon(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:32',
            'type' => 'required|string|in:percent,flat',
            'value' => 'required|numeric|min:1',
            'min_order' => 'nullable|numeric|min:0',
            'description' => 'nullable|string|max:200',
        ]);

        SiteConfigService::saveCoupon([
            'code' => strtoupper(trim($validated['code'])),
            'type' => $validated['type'],
            'value' => (float) $validated['value'],
            'min_order' => (float) ($validated['min_order'] ?? 0),
            'is_active' => $request->has('is_active'),
            'description' => $validated['description'] ?? '',
        ]);

        return redirect()->route('admin.coupons')->with('success', 'Promo coupon saved.');
    }

    public function updateShippingThreshold(Request $request)
    {
        $validated = $request->validate([
            'free_shipping_min' => 'required|numeric|min:0',
        ]);

        $settings = SiteConfigService::getSettings();
        $settings['free_shipping_min'] = (float) $validated['free_shipping_min'];
        SiteConfigService::saveSettings($settings);

        return redirect()->route('admin.coupons')->with('success', 'Free shipping threshold updated.');
    }

    public function deleteCoupon(string $code)
    {
        SiteConfigService::deleteCoupon($code);
        return redirect()->route('admin.coupons')->with('success', 'Coupon deleted.');
    }

    /**
     * Culinary Recipes Manager
     */
    public function recipes()
    {
        $recipes = SiteConfigService::getRecipes();
        return view('admin.recipes', compact('recipes'));
    }

    public function storeRecipe(Request $request)
    {
        $validated = $request->validate([
            'id' => 'nullable|integer',
            'title' => 'required|string|max:160',
            'cookware' => 'required|string|max:160',
            'prep_time' => 'nullable|string|max:80',
            'cook_time' => 'nullable|string|max:80',
            'difficulty' => 'nullable|string|max:80',
            'image' => 'nullable|string|max:255',
            'description' => 'required|string',
            'ingredients' => 'nullable|string',
            'steps' => 'nullable|string',
        ]);

        $ingredients = array_values(array_filter(array_map('trim', explode("\n", (string) ($validated['ingredients'] ?? '')))));
        $steps = array_values(array_filter(array_map('trim', explode("\n", (string) ($validated['steps'] ?? '')))));

        SiteConfigService::saveRecipe([
            'id' => $validated['id'] ?? null,
            'title' => $validated['title'],
            'cookware' => $validated['cookware'],
            'prep_time' => $validated['prep_time'] ?: '15 mins',
            'cook_time' => $validated['cook_time'] ?: '15 mins',
            'difficulty' => $validated['difficulty'] ?: 'Classic Indian',
            'image' => $validated['image'] ?: '/images/bright_kadai.jpg',
            'description' => $validated['description'],
            'ingredients' => $ingredients,
            'steps' => $steps,
        ]);

        return redirect()->route('admin.recipes')->with('success', 'Recipe saved cleanly.');
    }

    public function deleteRecipe(int $id)
    {
        SiteConfigService::deleteRecipe($id);
        return redirect()->route('admin.recipes')->with('success', 'Recipe removed.');
    }

    /**
     * Media Library for public/images
     */
    public function media()
    {
        $imageDir = public_path('images');
        $files = [];
        $protectedNames = [
            'bright_logo.jpg',
            'bright_logo_header.jpg',
            'bright_kadai.jpg',
            'cast_iron_skillet.jpg',
            'cast_iron_tawa.jpg',
            'tri_ply_cooker.jpg',
            'bright_banner_main.jpg',
            'bright_banner_nonstick.jpg',
            'bright_banner_anodized.jpg',
            'bright_banner_triply.jpg',
        ];

        if (is_dir($imageDir)) {
            foreach (scandir($imageDir) as $entry) {
                if ($entry === '.' || $entry === '..') {
                    continue;
                }
                $full = $imageDir . DIRECTORY_SEPARATOR . $entry;
                if (!is_file($full)) {
                    continue;
                }
                $ext = strtolower(pathinfo($entry, PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], true)) {
                    continue;
                }
                $files[] = [
                    'name' => $entry,
                    'url' => '/images/' . $entry,
                    'size' => filesize($full),
                    'modified' => date('d M Y, h:i A', filemtime($full)),
                    'protected' => in_array($entry, $protectedNames, true),
                ];
            }
        }

        usort($files, fn ($a, $b) => strcmp($a['name'], $b['name']));

        return view('admin.media', compact('files'));
    }

    public function uploadMedia(Request $request)
    {
        $request->validate([
            'image_file' => 'required|image|mimes:jpg,jpeg,png,webp,gif,svg|max:5120',
            'custom_name' => 'nullable|string|max:80',
        ]);

        $file = $request->file('image_file');
        $ext = strtolower($file->getClientOriginalExtension());
        $base = trim((string) $request->input('custom_name', ''));
        $slugBase = $base !== '' ? \Illuminate\Support\Str::slug($base, '_') : \Illuminate\Support\Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), '_');
        $filename = ($slugBase ?: 'media') . '_' . time() . '.' . $ext;

        $file->move(public_path('images'), $filename);

        return redirect()->route('admin.media')->with('success', 'Uploaded /images/' . $filename);
    }

    public function deleteMedia(Request $request)
    {
        $filename = basename((string) $request->input('filename', ''));
        $protectedNames = [
            'bright_logo.jpg',
            'bright_logo_header.jpg',
            'bright_kadai.jpg',
            'cast_iron_skillet.jpg',
            'cast_iron_tawa.jpg',
            'tri_ply_cooker.jpg',
            'bright_banner_main.jpg',
            'bright_banner_nonstick.jpg',
            'bright_banner_anodized.jpg',
            'bright_banner_triply.jpg',
        ];

        if ($filename === '' || in_array($filename, $protectedNames, true)) {
            return redirect()->route('admin.media')->with('error', 'Core brand assets are protected and cannot be deleted.');
        }

        $target = public_path('images' . DIRECTORY_SEPARATOR . $filename);
        if (is_file($target)) {
            unlink($target);
            return redirect()->route('admin.media')->with('success', "Deleted {$filename} from media library.");
        }

        return redirect()->route('admin.media')->with('error', 'Media file not found.');
    }

    /**
     * Admin Account Security & Team Users
     */
    public function account()
    {
        $currentUser = Auth::user();
        try {
            $users = User::orderBy('id')->get();
        } catch (\Throwable $e) {
            $users = collect();
        }

        return view('admin.account', compact('currentUser', 'users'));
    }

    public function updateAccount(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160|unique:users,email,' . $user->id,
            'current_password' => 'nullable|string',
            'new_password' => 'nullable|string|min:6|confirmed',
        ]);

        if (!empty($validated['new_password'])) {
            if (!empty($validated['current_password']) && !Hash::check($validated['current_password'], $user->password)) {
                return redirect()->route('admin.account')->with('error', 'Current password did not match.');
            }
            $user->password = Hash::make($validated['new_password']);
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        return redirect()->route('admin.account')->with('success', 'Your administrator profile has been updated.');
    }

    public function storeAdminUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.account')->with('success', 'New administrator account created.');
    }

    public function deleteAdminUser(int $id)
    {
        if (Auth::id() === $id) {
            return redirect()->route('admin.account')->with('error', 'You cannot delete the currently signed-in administrator account.');
        }

        $target = User::find($id);
        if (!$target) {
            return redirect()->route('admin.account')->with('error', 'User not found.');
        }

        $target->delete();
        return redirect()->route('admin.account')->with('success', 'Administrator user removed.');
    }

    /**
     * Payment Gateways Manager (PhonePe Dummy, Razorpay, Cashfree, Paytm, Stripe, COD)
     */
    public function payments()
    {
        $gateways = SiteConfigService::getPaymentGateways();
        return view('admin.payments', compact('gateways'));
    }

    public function updatePayments(Request $request)
    {
        $gateways = SiteConfigService::getPaymentGateways();
        $defaultKey = (string) $request->input('default_gateway', 'phonepe');
        $inputGateways = $request->input('gateways', []);

        foreach ($gateways as $key => &$gw) {
            $submitted = is_array($inputGateways[$key] ?? null) ? $inputGateways[$key] : [];
            $gw['is_enabled'] = !empty($submitted['is_enabled']);
            $gw['label'] = trim((string) ($submitted['label'] ?? $gw['label'])) ?: $gw['label'];
            $gw['description'] = trim((string) ($submitted['description'] ?? $gw['description']));
            $gw['mode'] = in_array($submitted['mode'] ?? '', ['dummy', 'sandbox', 'live'], true) ? $submitted['mode'] : $gw['mode'];
            $gw['is_default'] = ($defaultKey === $key);

            $fieldsInput = is_array($submitted['fields'] ?? null) ? $submitted['fields'] : [];
            foreach (($gw['field_schema'] ?? []) as $schema) {
                $fKey = $schema['key'];
                if (array_key_exists($fKey, $fieldsInput)) {
                    $gw['fields'][$fKey] = trim((string) $fieldsInput[$fKey]);
                }
            }
        }
        unset($gw);

        // Ensure at least one gateway stays enabled and default points to an enabled one
        $anyEnabled = false;
        foreach ($gateways as $g) {
            if (!empty($g['is_enabled'])) {
                $anyEnabled = true;
                break;
            }
        }
        if (!$anyEnabled) {
            $gateways['phonepe']['is_enabled'] = true;
            $gateways['phonepe']['is_default'] = true;
        } elseif (empty($gateways[$defaultKey]['is_enabled'])) {
            foreach ($gateways as $k => &$g) {
                $g['is_default'] = false;
            }
            unset($g);
            foreach ($gateways as $k => &$g) {
                if (!empty($g['is_enabled'])) {
                    $g['is_default'] = true;
                    break;
                }
            }
            unset($g);
        }

        SiteConfigService::savePaymentGateways($gateways);

        return redirect()->route('admin.payments')->with('success', 'Payment gateway settings & credentials saved!');
    }
}
