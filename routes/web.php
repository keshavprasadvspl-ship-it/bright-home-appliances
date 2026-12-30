<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CookwareController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BuyerController;

// SEO XML & Human-Readable HTML Sitemaps
Route::get('/sitemap.xml', [CookwareController::class, 'sitemap'])->name('sitemap');
Route::get('/sitemap', [CookwareController::class, 'sitemapHtml'])->name('sitemap.html');

// Main navigation routes
Route::get('/', [CookwareController::class, 'index'])->name('home');
Route::get('/cookware', [CookwareController::class, 'catalog'])->name('catalog');
Route::get('/cookware/{slug}', [CookwareController::class, 'show'])->name('product.show');
Route::post('/cookware/{slug}/review', [CookwareController::class, 'submitReview'])->name('product.review');
Route::get('/story', [CookwareController::class, 'story'])->name('story');
Route::get('/seasoning-guide', [CookwareController::class, 'seasoning'])->name('seasoning');
Route::get('/heirloom-recipes', [CookwareController::class, 'recipes'])->name('recipes');
Route::match(['get', 'post'], '/warranty-registration', [CookwareController::class, 'warranty'])->name('warranty');

// Official brighthomeappliances.in header routes
Route::get('/about-us', [CookwareController::class, 'aboutUs'])->name('about.profile');
Route::get('/quality-rd', [CookwareController::class, 'qualityRd'])->name('about.quality');
Route::get('/our-team', [CookwareController::class, 'ourTeam'])->name('about.team');
Route::get('/product-portfolio', [CookwareController::class, 'productPortfolio'])->name('about.portfolio');
Route::get('/contact', [CookwareController::class, 'contact'])->name('contact');
Route::post('/contact/submit', [CookwareController::class, 'submitContact'])->name('contact.submit');
Route::get('/bulk-order', [CookwareController::class, 'bulkOrder'])->name('bulk.order');
Route::post('/bulk-order/submit', [CookwareController::class, 'submitBulkOrder'])->name('bulk.order.submit');


// Cart & Checkout flow
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/checkout', [CookwareController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [CookwareController::class, 'processCheckout'])->name('checkout.process');
Route::get('/payment/gateway', [CookwareController::class, 'paymentGateway'])->name('payment.gateway');
Route::post('/payment/gateway/complete', [CookwareController::class, 'completePayment'])->name('payment.complete');
Route::get('/order-confirmation', [CookwareController::class, 'orderConfirmation'])->name('order.confirmation');
Route::get('/order-invoice/{orderNumber?}', [CookwareController::class, 'orderInvoice'])->name('order.invoice');

// Buyer Account Portal (Order History, Live Tracking, Invoices & My Warranties)
Route::get('/my-account', [BuyerController::class, 'index'])->name('buyer.account');
Route::post('/my-account/login', [BuyerController::class, 'login'])->name('buyer.login');
Route::post('/my-account/register', [BuyerController::class, 'register'])->name('buyer.register');
Route::post('/my-account/lookup', [BuyerController::class, 'lookup'])->name('buyer.lookup');
Route::post('/my-account/profile', [BuyerController::class, 'updateProfile'])->name('buyer.profile.update');
Route::post('/my-account/orders/{orderNumber}/warranty', [BuyerController::class, 'activateOrderWarranty'])->name('buyer.order.warranty');
Route::post('/my-account/orders/{orderNumber}/reorder', [BuyerController::class, 'reorderOrder'])->name('buyer.order.reorder');
Route::post('/my-account/orders/{orderNumber}/cancel', [BuyerController::class, 'cancelOrder'])->name('buyer.order.cancel');
Route::post('/my-account/logout', [BuyerController::class, 'logout'])->name('buyer.logout');

// Catalog & Product JSON APIs
Route::get('/api/products', [CookwareController::class, 'apiProducts'])->name('api.products');
Route::get('/api/products/{slug}', [CookwareController::class, 'apiProductShow'])->name('api.products.show');
Route::post('/api/theme', [CookwareController::class, 'setTheme'])->name('api.theme');

// Cart API endpoints
Route::get('/api/cart', [CartController::class, 'getJson'])->name('cart.json');
Route::post('/api/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/api/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/api/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/api/coupon/apply', [CartController::class, 'applyCoupon'])->name('coupon.apply');

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDeployController;
use App\Http\Middleware\AdminAuthMiddleware;

// Automated Git Deploy Webhook (verified via secret signature/token)
Route::post('/api/deploy/webhook', [AdminDeployController::class, 'webhook'])->name('deploy.webhook');

// Admin Authentication Routes (Public)
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Protected Admin Panel Routes
Route::prefix('admin')->middleware(AdminAuthMiddleware::class)->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
    
    // Homepage & Sections Content management
    Route::get('/content', [AdminController::class, 'content'])->name('admin.content');
    Route::post('/content', [AdminController::class, 'updateContent'])->name('admin.content.update');

    // Pages & WYSIWYG Editor
    Route::get('/pages', [AdminController::class, 'pages'])->name('admin.pages');
    Route::get('/pages/{slug}/edit', [AdminController::class, 'editPage'])->name('admin.pages.edit');
    Route::post('/pages/{slug}', [AdminController::class, 'updatePage'])->name('admin.pages.update');
    Route::post('/pages/{slug}/reset', [AdminController::class, 'resetPage'])->name('admin.pages.reset');

    // Category, Series & Product Type management
    Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::post('/categories/{slug}/delete', [AdminController::class, 'deleteCategory'])->name('admin.categories.delete');
    Route::post('/series', [AdminController::class, 'storeSeries'])->name('admin.series.store');
    Route::post('/series/{slug}/delete', [AdminController::class, 'deleteSeries'])->name('admin.series.delete');
    Route::post('/product-types', [AdminController::class, 'storeProductType'])->name('admin.product-types.store');
    Route::post('/product-types/{slug}/delete', [AdminController::class, 'deleteProductType'])->name('admin.product-types.delete');

    // Product management
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/products/excel-template', [AdminController::class, 'downloadProductExcelTemplate'])->name('admin.products.excel-template');
    Route::get('/products/excel-export', [AdminController::class, 'exportProductsExcel'])->name('admin.products.excel-export');
    Route::post('/products/excel-import', [AdminController::class, 'importProductsExcel'])->name('admin.products.excel-import');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::get('/products/{id}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::post('/products/{id}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::post('/products/{id}/images', [AdminController::class, 'updateProductImages'])->name('admin.products.images');
    Route::post('/products/{id}/delete', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
    Route::post('/products/{id}/duplicate', [AdminController::class, 'duplicateProduct'])->name('admin.products.duplicate');
    Route::post('/products/{id}/make-default', [AdminController::class, 'makeDefaultProduct'])->name('admin.products.make-default');
    Route::post('/products/{id}/toggle-visibility', [AdminController::class, 'toggleProductVisibility'])->name('admin.products.toggle-visibility');
    
    // Reset to official defaults
    Route::post('/reset-defaults', [AdminController::class, 'resetDefaults'])->name('admin.reset.defaults');

    // Orders, Bulk Inquiries, Contacts & Warranties CRM
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/orders/{orderNumber}/invoice', [AdminController::class, 'orderInvoice'])->name('admin.orders.invoice');
    Route::post('/orders/{orderNumber}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.status');
    Route::get('/orders/export', [AdminController::class, 'exportOrdersCsv'])->name('admin.orders.export');
    Route::post('/bulk-inquiries/{id}/status', [AdminController::class, 'updateBulkInquiryStatus'])->name('admin.bulk.status');
    Route::post('/contacts/{id}/delete', [AdminController::class, 'deleteContact'])->name('admin.contacts.delete');

    // Coupons, Shipping Threshold & GST Tax Rules
    Route::get('/coupons', [AdminController::class, 'coupons'])->name('admin.coupons');
    Route::post('/coupons', [AdminController::class, 'storeCoupon'])->name('admin.coupons.store');
    Route::post('/coupons/shipping', [AdminController::class, 'updateShippingThreshold'])->name('admin.coupons.shipping');
    Route::post('/coupons/{code}/delete', [AdminController::class, 'deleteCoupon'])->name('admin.coupons.delete');
    Route::post('/gst', [AdminController::class, 'updateGstSettings'])->name('admin.gst.update');

    // Culinary Recipes
    Route::get('/recipes', [AdminController::class, 'recipes'])->name('admin.recipes');
    Route::post('/recipes', [AdminController::class, 'storeRecipe'])->name('admin.recipes.store');
    Route::post('/recipes/{id}/delete', [AdminController::class, 'deleteRecipe'])->name('admin.recipes.delete');

    // Payment Gateways Manager
    Route::get('/payments', [AdminController::class, 'payments'])->name('admin.payments');
    Route::post('/payments', [AdminController::class, 'updatePayments'])->name('admin.payments.update');

    // Media Library
    Route::get('/media', [AdminController::class, 'media'])->name('admin.media');
    Route::post('/media/upload', [AdminController::class, 'uploadMedia'])->name('admin.media.upload');
    Route::post('/media/delete', [AdminController::class, 'deleteMedia'])->name('admin.media.delete');

    // Git Deploy, Artisan Caches, Maintenance & Backup Center
    Route::get('/deploy', [AdminDeployController::class, 'index'])->name('admin.deploy');
    Route::post('/deploy/config', [AdminDeployController::class, 'saveConfig'])->name('admin.deploy.config');
    Route::post('/deploy/pull', [AdminDeployController::class, 'pullDeploy'])->name('admin.deploy.pull');
    Route::post('/deploy/artisan', [AdminDeployController::class, 'runArtisan'])->name('admin.deploy.artisan');
    Route::get('/backup/download', [AdminDeployController::class, 'downloadBackup'])->name('admin.backup.download');
    Route::post('/backup/restore', [AdminDeployController::class, 'restoreBackup'])->name('admin.backup.restore');

    // Admin Account & Team Users
    Route::get('/account', [AdminController::class, 'account'])->name('admin.account');
    Route::post('/account', [AdminController::class, 'updateAccount'])->name('admin.account.update');
    Route::post('/account/users', [AdminController::class, 'storeAdminUser'])->name('admin.account.users.store');
    Route::post('/account/users/{id}/delete', [AdminController::class, 'deleteAdminUser'])->name('admin.account.users.delete');
});
