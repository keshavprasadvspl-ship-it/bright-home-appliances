<?php

namespace Tests\Feature;

use App\Services\SiteConfigService;
use Tests\TestCase;

class CookwareEnhancementTest extends TestCase
{
    public function test_homepage_renders_core_sections_themes_and_hides_induction_base_nav(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Bright Hexa Honeycomb Tri-Ply Fry Pan');
        $response->assertSee("window.DEFAULT_3D_PRODUCT = 'frypan'", false);
        $response->assertSee('Non-Stick Cookware');
        $response->assertSee('Hard Anodised Cookware');
        $response->assertSee('Tri-Ply Cookware');
        $response->assertDontSee('S.A.S');
        $response->assertSee('?category=tri-ply', false);
        $response->assertSee('?category=hard-anodised', false);
        $response->assertSee('?category=non-stick', false);
        $response->assertSee('hero-3d-drag-zone', false);
        $response->assertSee('hero-spin-toggle', false);
        $response->assertDontSee('SIGNATURE BRIGHT PRODUCTS');
        $response->assertDontSee('ISO 9001:2015');
        $response->assertDontSee('SCROLL DOWN TO DISSECT IN 3D');
        $response->assertSee('ISI Certified');
        $response->assertSee('19500 aluminium');
        $response->assertSee('Food Grade SS304 – Protective Etched Hexagonal Matrix');
        $response->assertSee('Aluminium Core for Heat Conduction');
        $response->assertSee('Magnetic SS 430 Induction Base');
        $response->assertSee('hero-yellow-zone', false);
        $response->assertSee('Tri-Ply 3-Layer Clad');
        $response->assertSee('Non-Stick Coating Stack');
        $response->assertSee('data-theme-option="night"', false);
        $response->assertSee('data-theme-option="bright"', false);
        $response->assertSee('data-theme-option="light"', false);
        $response->assertDontSee('?category=induction-base');
        $response->assertDontSee('category=induction-base');

        // Legacy server JSON containing stale S.A.S. values is automatically sanitized
        $origSettings = SiteConfigService::getSettings();
        SiteConfigService::saveSettings([
            'cat_triply_title' => 'S.A.S Tri-Ply Cookware',
            'why_title' => 'WHY S.A.S. TRI-PLY REPLACES NON-STICK',
            'badge_2_label' => 'S.A.S Cladding',
        ]);
        $this->get('/')->assertStatus(200)
            ->assertSee('Tri-Ply Cookware')
            ->assertDontSee('S.A.S');
        SiteConfigService::saveSettings($origSettings);
    }

    public function test_theme_persistence_api_accepts_valid_themes_and_rejects_invalid(): void
    {
        $ok = $this->postJson('/api/theme', ['theme' => 'night']);
        $ok->assertStatus(200)
            ->assertJson(['success' => true, 'theme' => 'night'])
            ->assertCookie('bright_theme', 'night');

        $bad = $this->postJson('/api/theme', ['theme' => 'invalid-theme']);
        $bad->assertStatus(422);
    }

    public function test_catalog_sidebar_excludes_induction_base_and_legacy_url_filters_induction_products(): void
    {
        $catalog = $this->get('/cookware');
        $catalog->assertStatus(200);
        $catalog->assertSee('catalog-sidebar', false);
        $catalog->assertSee('Non-Stick');
        $catalog->assertSee('Hard Anodised');
        $catalog->assertSee('Tri-Ply');
        $catalog->assertDontSee('data-filter-cat="induction-base"', false);

        $legacy = $this->get('/cookware?category=induction-base');
        $legacy->assertStatus(200);
        $legacy->assertSee('Induction Compatible Filter Active');

        // Verify combined category + series filtering & facet counts on SSR and JSON API
        $kadaiClassique = $this->get('/cookware?category=kadhai&series=Classique+Series');
        $kadaiClassique->assertStatus(200)->assertSee('KADAI & DEEP COOKWARE')->assertDontSee('Marvel 5 Ltr');

        $apiFacet = $this->getJson('/api/products?category=kadhai&series=Classique+Series')->assertStatus(200);
        $apiFacet->assertJsonPath('category_name', 'Kadai & Deep Cookware')
            ->assertJsonStructure(['series_counts', 'product_type_counts', 'induction_count', 'products']);
        $this->assertGreaterThan(1, count($apiFacet->json('series_counts')));
    }

    public function test_category_listing_combines_all_series_for_non_stick_hard_anodised_and_tri_ply(): void
    {
        $nonStick = $this->getJson('/api/products?category=non-stick&per_page=100')->assertStatus(200)->json();
        $nonStickSeries = array_unique(array_column($nonStick['products'], 'series'));
        $this->assertGreaterThanOrEqual(4, count($nonStickSeries));
        $this->assertContains('Classique Series', $nonStickSeries);
        $this->assertContains('Gold Series', $nonStickSeries);
        $this->assertContains('Hexa Series', $nonStickSeries);
        $this->assertContains('Unique Series', $nonStickSeries);

        $hardAnodised = $this->getJson('/api/products?category=hard-anodised&per_page=50')->assertStatus(200)->json();
        $haSeries = array_unique(array_column($hardAnodised['products'], 'series'));
        $this->assertContains('Marvel Series', $haSeries);
        $this->assertContains('Popular Series', $haSeries);

        $triPly = $this->getJson('/api/products?category=tri-ply&per_page=50')->assertStatus(200)->json();
        $tpSeries = array_unique(array_column($triPly['products'], 'series'));
        $this->assertContains('Tri-Ply Series', $tpSeries);
        $this->assertContains('Hexa Series', $tpSeries);
    }

    public function test_global_search_across_all_series_returns_unique_results(): void
    {
        $tawaGriddles = $this->getJson('/api/products?q=Tawa+and+Griddles&per_page=50')->assertStatus(200)->json();
        $this->assertGreaterThanOrEqual(4, $tawaGriddles['total']);
        $ids = array_column($tawaGriddles['products'], 'id');
        $this->assertSame(count($ids), count(array_unique($ids)));

        $dosaTawa = $this->getJson('/api/products?q=Dosa+Tawa&per_page=50')->assertStatus(200)->json();
        $this->assertGreaterThanOrEqual(3, $dosaTawa['total']);
        $dosaSeries = array_unique(array_column($dosaTawa['products'], 'series'));
        $this->assertContains('Classique Series', $dosaSeries);
        $this->assertContains('Gold Series', $dosaSeries);

        $dosaIds = array_column($dosaTawa['products'], 'id');
        $this->assertSame(count($dosaIds), count(array_unique($dosaIds)));
    }

    public function test_kadai_and_deep_grouping_and_product_detail_sizes_and_cart_flow(): void
    {
        $kadaiGroup = $this->getJson('/api/products?product_type=kadai-deep&per_page=50')->assertStatus(200)->json();
        $this->assertGreaterThanOrEqual(5, $kadaiGroup['total']);

        // Product with multiple sizes from brighthomeappliances.in (deep-kadai-6)
        $detail = $this->get('/cookware/deep-kadai-6');
        $detail->assertStatus(200);
        $detail->assertSee('1.2 ltrs');
        $detail->assertSee('1.5 ltrs');
        $detail->assertDontSee('ISO 9001:2015');
        $detail->assertSee('ISI Certified');
        $detail->assertSee('detail-buy-now-btn', false);
        $detail->assertSee('Hover to Zoom');
        $detail->assertDontSee('3D Interactive Model');

        // Non-Stick product detail shows coating technology card
        $nsDetail = $this->get('/cookware/concave-tawa-ind-base');
        $nsDetail->assertStatus(200);
        $nsDetail->assertSee('Non-Stick Coating Technology');
        $nsDetail->assertSee('PFOA-Free');

        // Product API
        $this->getJson('/api/products/deep-kadai-6')
            ->assertStatus(200)
            ->assertJsonPath('product.category', 'tri-ply');

        // Add specific variant to cart and verify
        $product = SiteConfigService::findProduct('deep-kadai-6');
        $secondVariant = $product['variants'][1];

        $addRes = $this->postJson('/api/cart/add', [
            'product_id' => $product['id'],
            'variant_id' => $secondVariant['id'],
            'size' => $secondVariant['size'],
            'quantity' => 2,
        ]);
        $addRes->assertStatus(200)->assertJson(['success' => true]);
        $cart = $addRes->json('cart');
        $this->assertEquals(2, $cart['item_count']);
        $cartKey = $product['id'] . ':' . $secondVariant['id'];
        $this->assertEquals($secondVariant['size'], $cart['items'][$cartKey]['size']);

        // Cart page renders selected variant size & SKU and links straight to /checkout (no legacy Lohar alert)
        $cartPage = $this->get('/cart');
        $cartPage->assertStatus(200);
        $cartPage->assertSee($secondVariant['size']);
        $cartPage->assertSee(route('checkout'), false);
        $cartPage->assertDontSee('Lohar & Co.');
        $cartPage->assertDontSee('simulateCheckout');
    }

    public function test_admin_pages_render_without_errors_when_authenticated(): void
    {
        // Unauthenticated /admin redirects to /admin/login cleanly (200 login form)
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertStatus(200)->assertSee('Admin Control Suite');

        $user = new \App\Models\User([
            'name' => 'Test Admin',
            'email' => 'admin@brighthome.in',
        ]);

        $this->actingAs($user);
        $this->get('/admin')->assertStatus(200);
        $this->get('/admin/settings')->assertStatus(200)->assertSee('Default Storefront Theme');
        $this->get('/admin/content')->assertStatus(200)->assertSee('Default Home Screen Featured Product')->assertSee('Which Sections Show on Home Screen');
        $this->get('/admin/categories')->assertStatus(200)->assertSee('Product Series Manager')->assertSee('Product Types Manager');
        $this->get('/admin/products')->assertStatus(200)->assertSee('Default on Home');
        $this->get('/admin/products/1/edit')->assertStatus(200)->assertSee('Product Sizes & Variants', false);

        // Test Make Default & Toggle Visibility endpoints (and restore cleanly)
        $this->post('/admin/products/9/make-default')->assertRedirect('/admin/products');
        $this->get('/')->assertSee("window.DEFAULT_3D_PRODUCT = 'kadhai'", false);
        $this->post('/admin/products/1/make-default')->assertRedirect('/admin/products');
        $this->get('/')->assertSee("window.DEFAULT_3D_PRODUCT = 'frypan'", false);

        // Toggle show_on_home off then back on cleanly (preserving original state)
        $origShowOnHome = (bool) (SiteConfigService::findProduct(25)['show_on_home'] ?? false);
        $this->post('/admin/products/25/toggle-visibility', ['field' => 'show_on_home'])->assertRedirect('/admin/products');
        $toggled = SiteConfigService::findProduct(25);
        $this->assertSame(!$origShowOnHome, (bool) $toggled['show_on_home']);
        $this->post('/admin/products/25/toggle-visibility', ['field' => 'show_on_home'])->assertRedirect('/admin/products');
        $restored = SiteConfigService::findProduct(25);
        $this->assertSame($origShowOnHome, (bool) $restored['show_on_home']);
    }

    public function test_admin_operations_deploy_coupons_recipes_media_and_backup(): void
    {
        $this->artisan('migrate');

        $user = new \App\Models\User([
            'name' => 'Test Admin',
            'email' => 'admin@brighthome.in',
        ]);
        $this->actingAs($user);

        // New Admin views render cleanly
        $this->get('/admin/orders')->assertStatus(200)->assertSee('Customer Orders');
        $this->get('/admin/coupons')->assertStatus(200)->assertSee('Promo Coupons, Shipping & GST Rules');
        $this->get('/admin/recipes')->assertStatus(200)->assertSee('Culinary Recipes & Guides Manager');
        $this->get('/admin/media')->assertStatus(200)->assertSee('Image & Media Asset Library');
        $this->get('/admin/deploy')->assertStatus(200)->assertSee('Git Deploy, Cache & Backup Center');
        $this->get('/admin/account')->assertStatus(200)->assertSee('Administrator Account & Team Access');
        $this->get('/admin/payments')->assertStatus(200)->assertSee('Payment Gateways & Credentials')->assertSee('PhonePe Business');

        // Downloads
        $this->get('/admin/orders/export')->assertStatus(200)->assertHeader('content-type', 'text/csv; charset=utf-8');
        $this->get('/admin/backup/download')->assertStatus(200)->assertHeader('content-type', 'application/json');

        // Dynamic coupon CRUD + CartController integration
        $this->post('/admin/coupons', [
            'code' => 'TESTSAVE20',
            'type' => 'flat',
            'value' => 200,
            'min_order' => 1000,
            'is_active' => '1',
            'description' => 'Temporary test coupon',
        ])->assertRedirect('/admin/coupons');

        $this->postJson('/api/cart/add', ['product_id' => 9, 'quantity' => 1])->assertStatus(200);
        $couponRes = $this->postJson('/api/coupon/apply', ['code' => 'TESTSAVE20']);
        $couponRes->assertStatus(200)->assertJson(['success' => true]);
        $this->assertEquals(200, $couponRes->json('cart.discount'));

        $this->post('/admin/coupons/TESTSAVE20/delete')->assertRedirect('/admin/coupons');

        // Webhook authorization enforcement
        $origSettings = SiteConfigService::getSettings();
        $this->post('/admin/deploy/config', [
            'git_remote' => 'origin',
            'git_branch' => 'main',
            'deploy_webhook_secret' => 'test-secret-123',
        ])->assertRedirect('/admin/deploy');

        $this->postJson('/api/deploy/webhook', ['token' => 'wrong-token'])->assertStatus(401);

        // Restore original webhook secret setting
        SiteConfigService::saveSettings($origSettings);
    }

    public function test_payment_gateway_admin_config_phonepe_simulator_success_and_fail_flows(): void
    {
        $user = new \App\Models\User([
            'name' => 'Test Admin',
            'email' => 'admin@brighthome.in',
        ]);
        $this->actingAs($user);

        $origGateways = SiteConfigService::getPaymentGateways();
        $ordersPath = storage_path('app/orders.json');
        $origOrdersRaw = file_exists($ordersPath) ? file_get_contents($ordersPath) : null;

        // Admin updates PhonePe + enables Razorpay with custom test credentials
        $this->post('/admin/payments', [
            'default_gateway' => 'phonepe',
            'gateways' => [
                'phonepe' => [
                    'is_enabled' => '1',
                    'label' => 'PhonePe (UPI & QR)',
                    'description' => 'Fast UPI payment',
                    'mode' => 'dummy',
                    'fields' => [
                        'merchant_id' => 'BRIGHTMERCHANT01',
                        'salt_key' => 'test-salt-key',
                        'salt_index' => '1',
                        'upi_vpa' => 'bright@ybl',
                    ],
                ],
                'razorpay' => [
                    'is_enabled' => '1',
                    'label' => 'Razorpay Cards & UPI',
                    'description' => 'Pay with Razorpay',
                    'mode' => 'sandbox',
                    'fields' => [
                        'key_id' => 'rzp_test_999',
                        'key_secret' => 'sec_test',
                        'webhook_secret' => '',
                    ],
                ],
                'cod' => [
                    'is_enabled' => '1',
                    'label' => 'Cash on Delivery',
                    'description' => 'Pay at doorstep',
                    'mode' => 'live',
                    'fields' => ['extra_fee' => '0', 'max_order_amount' => '15000', 'instructions' => 'Pay cash'],
                ],
            ],
        ])->assertRedirect('/admin/payments');

        // Add product to cart and proceed through PhonePe simulator
        $this->postJson('/api/cart/add', ['product_id' => 9, 'quantity' => 1])->assertStatus(200);
        $this->get('/checkout')->assertStatus(200)->assertSee('PhonePe (UPI & QR)')->assertSee('Razorpay Cards & UPI');

        $this->post('/checkout', [
            'first_name' => 'Anand',
            'last_name' => 'Deshmukh',
            'email' => 'anand@example.com',
            'phone' => '+91 98200 12345',
            'address' => 'Goregaon West',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'pincode' => '400104',
            'payment_gateway' => 'phonepe',
        ])->assertRedirect('/payment/gateway');

        $this->get('/payment/gateway')->assertStatus(200)->assertSee('BRIGHTMERCHANT01')->assertSee('Simulate Payment Success');

        // Test Failed Payment animation screen (cart preserved for retry)
        $this->post('/payment/gateway/complete', [
            'status' => 'failed',
            'failure_reason' => 'Bank declined test UPI transaction.',
        ])->assertRedirect('/order-confirmation?status=failed');

        $this->get('/order-confirmation?status=failed')
            ->assertStatus(200)
            ->assertSee('PAYMENT FAILED')
            ->assertSee('Retry Payment Now');

        // Retry and simulate Payment Success animation screen
        $this->post('/payment/gateway/complete', ['status' => 'success'])
            ->assertRedirect('/order-confirmation?status=success');

        $this->get('/order-confirmation?status=success')
            ->assertStatus(200)
            ->assertSee('THANK YOU, ANAND!')
            ->assertSee('Bright Home Appliances')
            ->assertSee('/order-invoice/', false);

        // Customer Tax Invoice renders clean A4 invoice with GSTIN, HSN, CGST/SGST & words
        $lastOrder = session('last_order');
        $this->assertNotEmpty($lastOrder['order_number'] ?? null);
        $this->get('/order-invoice/' . $lastOrder['order_number'])
            ->assertStatus(200)
            ->assertSee('TAX INVOICE')
            ->assertSee('INV-' . $lastOrder['order_number'])
            ->assertSee('ORIGINAL FOR RECIPIENT')
            ->assertSee('CGST')
            ->assertSee('SGST')
            ->assertSee('Rupees');

        // Admin Orders lists Invoice button & Admin Tax Invoice route renders cleanly
        $this->get('/admin/orders')
            ->assertStatus(200)
            ->assertSee('/admin/orders/' . $lastOrder['order_number'] . '/invoice', false);

        $this->get('/admin/orders/' . $lastOrder['order_number'] . '/invoice')
            ->assertStatus(200)
            ->assertSee('TAX INVOICE')
            ->assertSee($lastOrder['order_number']);

        // Restore default payment gateways config & orders snapshot
        SiteConfigService::savePaymentGateways($origGateways);
        if ($origOrdersRaw !== null) {
            file_put_contents($ordersPath, $origOrdersRaw);
        }
    }

    public function test_admin_redirect_login_and_dashboard_render_cleanly(): void
    {
        $this->artisan('migrate', ['--force' => true]);
        config([
            'auth.admin.email' => 'admin@brighthome.in',
            'auth.admin.password' => 'test-admin-secret',
        ]);

        // Guest requesting /admin should redirect cleanly to /admin/login
        $this->get('/admin')->assertRedirect('/admin/login');

        // Login form seeds default admin account and renders HTTP 200
        $this->get('/admin/login')
            ->assertStatus(200)
            ->assertSee('Admin Sign In');

        // Valid login redirects to /admin and renders dashboard cleanly
        $this->post('/admin/login', [
            'email' => 'admin@brighthome.in',
            'password' => 'test-admin-secret',
        ])->assertRedirect('/admin');

        $this->get('/admin')
            ->assertStatus(200)
            ->assertSee('Active Catalog Products');
    }

    public function test_all_storefront_product_and_admin_get_routes_resolve_without_404(): void
    {
        $publicGetRoutes = [
            '/',
            '/cookware',
            '/story',
            '/seasoning-guide',
            '/heirloom-recipes',
            '/warranty-registration',
            '/about-us',
            '/quality-rd',
            '/our-team',
            '/product-portfolio',
            '/contact',
            '/bulk-order',
            '/cart',
            '/api/products',
            '/api/cart',
            '/admin/login',
        ];

        foreach ($publicGetRoutes as $uri) {
            $response = $this->get($uri);
            $this->assertNotEquals(404, $response->getStatusCode(), "Public route {$uri} returned 404");
            $this->assertEquals(200, $response->getStatusCode(), "Public route {$uri} failed");
        }

        // Empty-cart /checkout and sessionless /order-confirmation cleanly redirect (302, never 404); populated-cart /checkout returns 200
        $this->get('/order-confirmation')->assertStatus(302);
        $this->get('/checkout')->assertStatus(302);
        $this->postJson('/api/cart/add', ['product_id' => 9, 'quantity' => 1])->assertStatus(200);
        $this->get('/checkout')->assertStatus(200);

        // Verify every catalog product slug resolves 200 (never 404)
        $products = SiteConfigService::getProducts();
        $this->assertNotEmpty($products);
        foreach ($products as $product) {
            $slug = $product['slug'];
            $this->get('/cookware/' . $slug)
                ->assertStatus(200);
        }

        // Verify all authenticated admin GET routes resolve 200 (never 404)
        $user = new \App\Models\User([
            'name' => 'Test Admin',
            'email' => 'admin@brighthome.in',
        ]);
        $this->actingAs($user);

        $adminGetRoutes = [
            '/admin',
            '/admin/settings',
            '/admin/content',
            '/admin/pages',
            '/admin/pages/our-team/edit',
            '/admin/pages/about-us/edit',
            '/admin/pages/quality-rd/edit',
            '/admin/pages/product-portfolio/edit',
            '/admin/categories',
            '/admin/products',
            '/admin/products/create',
            '/admin/products/1/edit',
            '/admin/orders',
            '/admin/coupons',
            '/admin/recipes',
            '/admin/payments',
            '/admin/media',
            '/admin/deploy',
            '/admin/account',
        ];

        foreach ($adminGetRoutes as $uri) {
            $response = $this->get($uri);
            $this->assertNotEquals(404, $response->getStatusCode(), "Admin route {$uri} returned 404");
            $this->assertEquals(200, $response->getStatusCode(), "Admin route {$uri} failed");
        }
    }

    public function test_product_specific_gst_rates_and_admin_configuration(): void
    {
        $origSettings = SiteConfigService::getSettings();
        $origCatsExisted = file_exists(SiteConfigService::getCategoriesPath());
        $origCats = $origCatsExisted ? file_get_contents(SiteConfigService::getCategoriesPath()) : null;

        // Verify Non-Stick defaults to 5% GST and Mixer Grinder defaults to 18% GST
        $nonStick = SiteConfigService::findProduct(60);
        $mixer = SiteConfigService::findProduct(143);
        $this->assertEquals(5.0, (float) $nonStick['gst_rate']);
        $this->assertEquals(18.0, (float) $mixer['gst_rate']);

        // Product pages display respective GST rates
        $this->get('/cookware/' . $nonStick['slug'])->assertStatus(200)->assertSee('5% GST');
        $this->get('/cookware/' . $mixer['slug'])->assertStatus(200)->assertSee('18% GST');

        // Mixed cart computes separate 5% & 18% GST breakdown slabs cleanly
        $this->postJson('/api/cart/add', ['product_id' => 60, 'quantity' => 1])->assertStatus(200);
        $mixerAdd = $this->postJson('/api/cart/add', ['product_id' => 143, 'quantity' => 1])->assertStatus(200);
        $cart = $mixerAdd->json('cart');

        $this->assertEquals('inclusive', $cart['gst_mode']);
        $this->assertCount(2, $cart['gst_breakdown']);
        $this->assertEquals(5, $cart['gst_breakdown'][0]['rate']);
        $this->assertEquals(18, $cart['gst_breakdown'][1]['rate']);

        $this->get('/cart')->assertStatus(200)->assertSee('GST @ 5%')->assertSee('GST @ 18%');
        $this->get('/checkout')->assertStatus(200)->assertSee('GST @ 5%')->assertSee('GST @ 18%');

        // Admin panel GST settings page renders & updates exclusive mode + category rate
        $user = new \App\Models\User([
            'name' => 'Test Admin',
            'email' => 'admin@brighthome.in',
        ]);
        $this->actingAs($user);

        $this->get('/admin/coupons')->assertStatus(200)->assertSee('GST Tax Configuration');

        $this->post('/admin/gst', [
            'gst_mode' => 'exclusive',
            'gst_default_rate' => 12,
            'category_gst' => [
                'non-stick' => 5,
                'mixers' => 18,
            ],
        ])->assertRedirect('/admin/coupons');

        // Exclusive GST adds gst_total on top of subtotal + shipping
        $synced = $this->getJson('/api/cart')->assertStatus(200)->json('cart');
        $this->assertEquals('exclusive', $synced['gst_mode']);
        $this->assertEquals(
            round($synced['subtotal'] - $synced['discount'] + $synced['gst_total'] + $synced['shipping'], 2),
            $synced['total']
        );

        // Restore original settings & categories file
        SiteConfigService::saveSettings($origSettings);
        if ($origCatsExisted && $origCats !== null) {
            file_put_contents(SiteConfigService::getCategoriesPath(), $origCats);
            SiteConfigService::clearMemoryCache();
        }
    }

    public function test_visual_redesign_sections_schema_mobile_nav_and_product_duplicate(): void
    {
        // Homepage features visual design brief sections, collections nav, and mobile bottom bar
        $home = $this->get('/')->assertStatus(200);
        $home->assertSee('Be Right Buy Bright')
            ->assertSee('Explore by Construction')
            ->assertSee('Find Your Perfect Collection.')
            ->assertSee('Signature Bright Cookware')
            ->assertSee('Designed Around Quality')
            ->assertSee('THE BRIGHT STORY')
            ->assertSee('Connect with Bright')
            ->assertSee('Explore Cookware Catalog')
            ->assertSee('Mobile Quick Navigation')
            ->assertSee('Collections');

        // Product page includes Product & Breadcrumb JSON-LD structured data
        $prod = SiteConfigService::findProduct(1);
        $this->get('/cookware/' . $prod['slug'])
            ->assertStatus(200)
            ->assertSee('"@type":"Product"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);

        // Catalog page uses 2-col mobile grid & BreadcrumbList schema
        $this->get('/cookware')
            ->assertStatus(200)
            ->assertSee('grid-cols-2 lg:grid-cols-3', false)
            ->assertSee('"@type":"BreadcrumbList"', false);

        // Admin product duplicate works and cleans up
        $user = new \App\Models\User([
            'name' => 'Test Admin',
            'email' => 'admin@brighthome.in',
        ]);
        $this->actingAs($user);

        $beforeCount = count(SiteConfigService::getProducts());
        $dupRes = $this->post('/admin/products/1/duplicate');
        $dupRes->assertRedirect();

        $afterProducts = SiteConfigService::getProducts();
        $this->assertCount($beforeCount + 1, $afterProducts);
        $cloned = collect($afterProducts)->last();
        $this->assertStringContainsString('(Copy)', $cloned['name']);

        // Clean up duplicated item
        SiteConfigService::deleteProduct((int) $cloned['id']);
    }

    public function test_buyer_account_portal_orders_warranties_and_lookup(): void
    {
        $ordersPath = storage_path('app/orders.json');
        $warrantiesPath = storage_path('app/warranties.json');
        $buyersPath = storage_path('app/buyers.json');

        $origOrders = file_exists($ordersPath) ? file_get_contents($ordersPath) : null;
        $origWarranties = file_exists($warrantiesPath) ? file_get_contents($warrantiesPath) : null;
        $origBuyers = file_exists($buyersPath) ? file_get_contents($buyersPath) : null;

        try {
            // Seed a sample order belonging to the test buyer
            $seedOrderNo = 'BRIGHT-BUY901';
            $seedEmail = 'meera.buyer@example.com';
            $seedPhone = '+91 98111 22334';
            SiteConfigService::saveOrder([
                'order_number' => $seedOrderNo,
                'customer' => [
                    'first_name' => 'Meera',
                    'last_name' => 'Nair',
                    'email' => $seedEmail,
                    'phone' => $seedPhone,
                    'address' => '18 Marine Drive',
                    'city' => 'Mumbai',
                    'state' => 'Maharashtra',
                    'pincode' => '400020',
                ],
                'items' => [
                    ['id' => 1, 'name' => 'Bright Tri-Ply Hexa Series Dosa Tawa (28cm)', 'size' => '28 cm', 'quantity' => 2, 'price' => 2450],
                ],
                'subtotal' => 4900,
                'gst_total' => 525,
                'shipping' => 0,
                'total' => 4900,
                'date' => date('d M Y, h:i A'),
                'estimated_delivery' => date('d M Y', strtotime('+3 days')),
                'payment_method' => 'PhonePe (UPI)',
                'payment_status' => 'paid',
                'status' => 'shipped',
            ]);

            // Seed a second pending order for self-serve cancel testing
            $pendingOrderNo = 'BRIGHT-BUY902';
            SiteConfigService::saveOrder([
                'order_number' => $pendingOrderNo,
                'customer' => [
                    'first_name' => 'Meera',
                    'last_name' => 'Nair',
                    'email' => $seedEmail,
                    'phone' => $seedPhone,
                    'address' => '18 Marine Drive',
                    'city' => 'Mumbai',
                    'state' => 'Maharashtra',
                    'pincode' => '400020',
                ],
                'items' => [
                    ['id' => 9, 'name' => 'Bright Hexa-Grid Honeycomb Fry Pan (24cm)', 'size' => '24 cm', 'quantity' => 1, 'price' => 2100],
                ],
                'subtotal' => 2100,
                'gst_total' => 225,
                'shipping' => 0,
                'total' => 2100,
                'date' => date('d M Y, h:i A'),
                'payment_method' => 'Cash on Delivery',
                'payment_status' => 'cod_pending',
                'status' => 'pending',
            ]);

            // 1. Guest landing renders Sign In, Create Account & Quick Lookup
            $this->get('/my-account')
                ->assertStatus(200)
                ->assertSee('Orders, Tracking & Warranty Portal')
                ->assertSee('Quick Order & Warranty Lookup');

            // 2. Quick Passwordless Lookup verifies email + order ID and opens dashboard with correct Qty
            $this->post('/my-account/lookup', [
                'lookup_email' => $seedEmail,
                'lookup_secret' => $seedOrderNo,
            ])->assertRedirect('/my-account');

            $this->get('/my-account')
                ->assertStatus(200)
                ->assertSee($seedOrderNo)
                ->assertSee('SHIPPED')
                ->assertSee('Qty: 2')
                ->assertSee('Bright Tri-Ply Hexa Series Dosa Tawa (28cm)');

            // 3. Verified buyer can print invoice for their own past order
            $this->get('/order-invoice/' . $seedOrderNo)
                ->assertStatus(200)
                ->assertSee('TAX INVOICE')
                ->assertSee($seedOrderNo);

            // 4. 1-Click Buy Again reorders items into Cart and redirects to /cart
            $this->post('/my-account/orders/' . $seedOrderNo . '/reorder')
                ->assertRedirect('/cart');
            $cartJson = $this->getJson('/api/cart')->assertStatus(200)->json('cart');
            $this->assertGreaterThanOrEqual(2, $cartJson['item_count']);

            // 5. Buyer can cancel pending order, but shipped order cannot be cancelled
            $this->post('/my-account/orders/' . $pendingOrderNo . '/cancel')->assertRedirect('/my-account');
            $this->assertEquals('cancelled', SiteConfigService::findOrder($pendingOrderNo)['status']);

            $this->post('/my-account/orders/' . $seedOrderNo . '/cancel')->assertSessionHasErrors('order');
            $this->assertEquals('shipped', SiteConfigService::findOrder($seedOrderNo)['status']);

            // 6. 1-Click Warranty activation from order item generates printable certificate
            $this->post('/my-account/orders/' . $seedOrderNo . '/warranty', [
                'product_name' => 'Bright Tri-Ply Hexa Series Dosa Tawa (28cm)',
            ])->assertRedirect('/my-account?tab=warranties');

            $this->get('/my-account?tab=warranties')
                ->assertStatus(200)
                ->assertSee('Bright Tri-Ply Hexa Series Dosa Tawa (28cm)')
                ->assertSee($seedOrderNo);

            $certs = SiteConfigService::getWarrantiesForBuyer($seedEmail);
            $this->assertNotEmpty($certs);
            $serial = $certs[0]['serial_number'];

            $this->get('/warranty-registration?serial=' . $serial)
                ->assertStatus(200)
                ->assertSee('Certificate of Authenticity')
                ->assertSee($serial);

            // 7. Logout clears buyer session cleanly, then Create Account + Login + Profile update works
            $this->post('/my-account/logout')->assertRedirect('/my-account');
            $this->get('/my-account')->assertDontSee($seedOrderNo);

            $this->post('/my-account/register', [
                'first_name' => 'Meera',
                'last_name' => 'Nair',
                'email' => $seedEmail,
                'phone' => $seedPhone,
                'password' => 'bright2026',
                'password_confirmation' => 'bright2026',
            ])->assertRedirect('/my-account');

            $this->post('/my-account/profile', [
                'first_name' => 'Meera',
                'last_name' => 'Nair',
                'phone' => $seedPhone,
                'address' => '22 Worli Sea Face',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'pincode' => '400018',
            ])->assertRedirect('/my-account?tab=profile');

            // Checkout prefills signed-in buyer's saved address and auto-links newly placed guest/COD orders
            $this->postJson('/api/cart/add', ['product_id' => 9, 'quantity' => 1])->assertStatus(200);
            $this->get('/checkout')
                ->assertStatus(200)
                ->assertSee('22 Worli Sea Face')
                ->assertSee($seedEmail);

            // Wrong password rejects login cleanly and preserves email
            $this->post('/my-account/logout');
            $this->post('/my-account/login', [
                'email' => $seedEmail,
                'password' => 'wrongpass',
            ])->assertSessionHasErrors('login');

            // Valid password logs back in
            $this->post('/my-account/login', [
                'email' => $seedEmail,
                'password' => 'bright2026',
            ])->assertRedirect('/my-account');
            $this->get('/my-account')->assertStatus(200)->assertSee($seedOrderNo);
        } finally {
            if ($origOrders !== null) {
                file_put_contents($ordersPath, $origOrders);
            } elseif (file_exists($ordersPath)) {
                @unlink($ordersPath);
            }
            if ($origWarranties !== null) {
                file_put_contents($warrantiesPath, $origWarranties);
            } elseif (file_exists($warrantiesPath)) {
                @unlink($warrantiesPath);
            }
            if ($origBuyers !== null) {
                file_put_contents($buyersPath, $origBuyers);
            } elseif (file_exists($buyersPath)) {
                @unlink($buyersPath);
            }
            SiteConfigService::clearMemoryCache();
        }
    }

    public function test_admin_product_images_management_and_excel_import_export(): void
    {
        $productsPath = SiteConfigService::getProductsPath();
        $origProductsRaw = file_exists($productsPath) ? file_get_contents($productsPath) : null;
        $tmpXlsx = storage_path('app/test_import_' . uniqid() . '.xlsx');

        try {
            $user = new \App\Models\User([
                'name' => 'Test Admin',
                'email' => 'admin@brighthome.in',
            ]);
            $this->actingAs($user);

            // 1. Products manage page shows Images action & Excel toolbar
            $this->get('/admin/products')
                ->assertStatus(200)
                ->assertSee('Upload / Export Excel')
                ->assertSee('Manage Product Images');

            // 2. Quick image update, reorder, and removal via POST /admin/products/{id}/images
            $this->post('/admin/products/1/images', [
                'existing_images' => ['/images/cast_iron_tawa.jpg', '/images/bright_kadai.jpg'],
                'primary_image' => '/images/cast_iron_tawa.jpg',
                'extra_urls' => "/images/tri_ply_cooker.jpg",
            ])->assertRedirect('/admin/products');

            $updatedProd = SiteConfigService::findProduct(1);
            $this->assertEquals('/images/cast_iron_tawa.jpg', $updatedProd['image']);
            $this->assertEquals([
                '/images/cast_iron_tawa.jpg',
                '/images/bright_kadai.jpg',
                '/images/tri_ply_cooker.jpg',
            ], $updatedProd['images']);

            // Remove one gallery image cleanly
            $this->post('/admin/products/1/images', [
                'existing_images' => ['/images/cast_iron_tawa.jpg'],
            ])->assertRedirect('/admin/products');

            $trimmedProd = SiteConfigService::findProduct(1);
            $this->assertEquals(['/images/cast_iron_tawa.jpg'], $trimmedProd['images']);

            // 3. Download sample Excel (.xlsx) template & catalog export
            $tplRes = $this->get('/admin/products/excel-template')->assertStatus(200);
            $this->assertStringContainsString('bright-products-template.xlsx', (string) $tplRes->headers->get('content-disposition'));

            $expRes = $this->get('/admin/products/excel-export')->assertStatus(200);
            $this->assertStringContainsString('.xlsx', (string) $expRes->headers->get('content-disposition'));

            // 4. Build a valid .xlsx with 1 new product + 1 updated existing product & upload it
            $headers = ['id', 'sku', 'name', 'category', 'series', 'product_type', 'price', 'original_price', 'gst_rate', 'induction_compatible', 'image', 'gallery_images', 'description'];
            $importRows = [
                ['', 'BHA-XL-901', 'Bright Excel Imported Pan 26cm', 'non-stick', 'Classic Series', 'Fry Pan', 1599, 1999, 5, 'yes', '/images/bright_banner_nonstick.jpg', '/images/bright_banner_nonstick.jpg | /images/cast_iron_tawa.jpg', 'Imported straight from Excel'],
                [1, '', $updatedProd['name'], $updatedProd['category'], $updatedProd['series'] ?? 'Tri-Ply', $updatedProd['product_type'] ?? 'Kadai', 2799, 3499, 12, 'yes', '/images/bright_kadai.jpg', '/images/bright_kadai.jpg', 'Updated via Excel'],
            ];
            \App\Services\SpreadsheetService::writeXlsx($tmpXlsx, $headers, $importRows, 'Products');

            $uploadedFile = new \Illuminate\Http\UploadedFile(
                $tmpXlsx,
                'products-batch.xlsx',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                null,
                true
            );

            $this->post('/admin/products/excel-import', [
                'excel_file' => $uploadedFile,
                'import_mode' => 'upsert',
            ])->assertRedirect('/admin/products')
              ->assertSessionHas('success');

            $importedNew = SiteConfigService::findProductBySkuOrSlug('BHA-XL-901');
            $this->assertNotNull($importedNew);
            $this->assertEquals('Bright Excel Imported Pan 26cm', $importedNew['name']);
            $this->assertEquals(1599.0, (float) $importedNew['price']);
            $this->assertCount(2, $importedNew['images']);

            $afterUpsertOne = SiteConfigService::findProduct(1);
            $this->assertEquals(2799.0, (float) $afterUpsertOne['price']);
        } finally {
            if (file_exists($tmpXlsx)) {
                @unlink($tmpXlsx);
            }
            if ($origProductsRaw !== null) {
                file_put_contents($productsPath, $origProductsRaw);
            }
            SiteConfigService::clearMemoryCache();
        }
    }

    public function test_full_bleed_images_sitemap_tight_width_no_cursor_btn_and_verified_buyer_reviews(): void
    {
        $ordersPath = storage_path('app/orders.json');
        $reviewsPath = storage_path('app/reviews.json');
        $origOrders = file_exists($ordersPath) ? file_get_contents($ordersPath) : null;
        $origReviews = file_exists($reviewsPath) ? file_get_contents($reviewsPath) : null;

        try {
            // 1. Cursor change button + header theme switcher + header admin settings button removed; Menu keeps all 4 theme options; tight 1280px max width
            $this->get('/')
                ->assertStatus(200)
                ->assertDontSee('id="cursor-toggle-btn"', false)
                ->assertDontSee('class="theme-switcher-group', false)
                ->assertDontSee('title="Admin Panel"', false)
                ->assertDontSee('max-w-[1600px]', false)
                ->assertSee('max-w-[1280px]', false);

            $this->get('/sitemap')
                ->assertStatus(200)
                ->assertSee('Bright Home Appliances Site Map')
                ->assertSee('/sitemap.xml');

            $this->get('/sitemap.xml')
                ->assertStatus(200)
                ->assertSee('/sitemap', false)
                ->assertSee('/my-account', false);

            // 2. Full width & height product images in catalog and product page
            $prod = SiteConfigService::findProduct(1);
            $this->get('/cookware')
                ->assertStatus(200)
                ->assertSee('w-full h-full object-cover', false);

            $this->get('/cookware/' . $prod['slug'])
                ->assertStatus(200)
                ->assertSee('w-full h-full object-cover', false)
                ->assertSee('Verified Buyers Only');

            // 3. Unverified non-buyer cannot submit rating or review (rejected with 403 / error)
            $this->postJson('/cookware/' . $prod['slug'] . '/review', [
                'rating' => 5,
                'title' => 'Fake Review',
                'comment' => 'Trying to submit without buying.',
                'reviewer_email' => 'faker@example.com',
                'order_number' => 'BRIGHT-FAKE99',
            ])->assertStatus(403);

            $this->assertEmpty(SiteConfigService::getReviews((int) $prod['id']));

            // 4. Real verified buyer who bought this product CAN submit rating & review
            $orderNo = 'BRIGHT-REV701';
            SiteConfigService::saveOrder([
                'order_number' => $orderNo,
                'customer' => [
                    'first_name' => 'Kiran',
                    'last_name' => 'Desai',
                    'email' => 'kiran.buyer@example.com',
                    'phone' => '9876543210',
                    'city' => 'Pune',
                ],
                'items' => [
                    ['id' => (int) $prod['id'], 'slug' => $prod['slug'], 'name' => $prod['name'], 'quantity' => 1, 'price' => $prod['price'] ?? 2000],
                ],
                'total' => 2000,
                'status' => 'delivered',
                'payment_status' => 'paid',
            ]);

            $this->post('/cookware/' . $prod['slug'] . '/review', [
                'rating' => 5,
                'title' => 'Solid Tri-Ply Performance',
                'comment' => 'Heats evenly and cleans up easily after cooking.',
                'reviewer_email' => 'kiran.buyer@example.com',
                'order_number' => $orderNo,
            ])->assertRedirect('/cookware/' . $prod['slug'] . '#verified-reviews')
              ->assertSessionHas('success');

            $savedReviews = SiteConfigService::getReviews((int) $prod['id']);
            $this->assertCount(1, $savedReviews);
            $this->assertTrue($savedReviews[0]['verified_purchase']);

            // Another product that Kiran did NOT buy stays blocked for Kiran
            $otherProd = SiteConfigService::findProduct(2);
            $this->postJson('/cookware/' . $otherProd['slug'] . '/review', [
                'rating' => 1,
                'comment' => 'Never bought this other item',
                'reviewer_email' => 'kiran.buyer@example.com',
                'order_number' => $orderNo,
            ])->assertStatus(403);

            // Product page renders the verified review
            $this->get('/cookware/' . $prod['slug'])
                ->assertStatus(200)
                ->assertSee('Solid Tri-Ply Performance')
                ->assertSee('Kiran D.')
                ->assertSee('(1 Verified Review)');
        } finally {
            if ($origOrders !== null) {
                file_put_contents($ordersPath, $origOrders);
            } elseif (file_exists($ordersPath)) {
                @unlink($ordersPath);
            }
            if ($origReviews !== null) {
                file_put_contents($reviewsPath, $origReviews);
            } elseif (file_exists($reviewsPath)) {
                @unlink($reviewsPath);
            }
            SiteConfigService::clearMemoryCache();
        }
    }
}
