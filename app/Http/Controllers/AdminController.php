<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SiteConfigService;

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

        return view('admin.dashboard', compact('settings', 'products', 'categories'));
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
        ]);

        // Handle uploaded logo if provided
        if ($request->hasFile('logo_file')) {
            $file = $request->file('logo_file');
            $fileName = 'custom_logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $fileName);
            $validated['logo_url'] = '/images/' . $fileName;
        }

        SiteConfigService::saveSettings($validated);

        return redirect()->route('admin.settings')->with('success', 'Theme & Website settings saved successfully! Live preview updated.');
    }

    /**
     * Category Management View
     */
    public function categories()
    {
        $categories = SiteConfigService::getCategories();
        $settings = SiteConfigService::getSettings();
        return view('admin.categories', compact('categories', 'settings'));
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
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);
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
     * Homepage & Sections Content Editor View
     */
    public function content()
    {
        $settings = SiteConfigService::getSettings();
        return view('admin.content', compact('settings'));
    }

    /**
     * Update Homepage & Sections Content
     */
    public function updateContent(Request $request)
    {
        $validated = $request->validate([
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

            // Why S.A.S Tri-Ply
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
        ]);

        SiteConfigService::saveSettings($validated);

        return redirect()->route('admin.content')->with('success', 'Frontend content and section texts updated successfully!');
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
        $categories = SiteConfigService::getCategories();
        $product = null;
        return view('admin.products.form', compact('settings', 'categories', 'product'));
    }

    /**
     * Store New Product
     */
    public function storeProduct(Request $request)
    {
        $data = $this->extractProductData($request);
        SiteConfigService::saveProduct($data);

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
        $categories = SiteConfigService::getCategories();
        return view('admin.products.form', compact('settings', 'categories', 'product'));
    }

    /**
     * Update Product
     */
    public function updateProduct(Request $request, $id)
    {
        $data = $this->extractProductData($request);
        $data['id'] = (int) $id;
        SiteConfigService::saveProduct($data);

        return redirect()->route('admin.products')->with('success', 'Product updated successfully!');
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
            'material' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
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

        return [
            'name' => $validated['name'],
            'slug' => $slug,
            'subtitle' => $validated['subtitle'] ?? '',
            'category' => $validated['category'],
            'category_name' => $categoryName,
            'material' => $validated['material'] ?? 'Stainless Steel',
            'price' => (float) $validated['price'],
            'original_price' => (float) ($validated['original_price'] ?: $validated['price'] * 1.25),
            'badge' => $validated['badge'] ?? '',
            'accent_color' => '#ED1C24',
            'accent_tag' => $validated['accent_tag'] ?? 'Authentic Quality',
            'image' => $primaryImage,
            'images' => array_values(array_unique($images)),
            'model_key' => $validated['model_key'],
            'diameter' => $validated['diameter'] ?? 'Standard Size',
            'weight' => $validated['weight'] ?? '1.2 kg',
            'thickness' => $validated['thickness'] ?? '2.5 mm',
            'compatibility' => $validated['compatibility'] ?? 'Gas, Induction, Ceramic',
            'description' => $validated['description'],
            'benefits' => $benefits,
            'layers' => $layers,
            'rating' => 4.9,
            'reviews_count' => rand(120, 450),
            'in_stock' => $request->has('in_stock'),
        ];
    }
}
