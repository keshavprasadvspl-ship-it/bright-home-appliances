<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CookwareController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;

// Main navigation routes
Route::get('/', [CookwareController::class, 'index'])->name('home');
Route::get('/cookware', [CookwareController::class, 'catalog'])->name('catalog');
Route::get('/cookware/{slug}', [CookwareController::class, 'show'])->name('product.show');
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
Route::get('/order-confirmation', [CookwareController::class, 'orderConfirmation'])->name('order.confirmation');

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
use App\Http\Middleware\AdminAuthMiddleware;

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
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::get('/products/{id}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::post('/products/{id}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::post('/products/{id}/delete', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
    Route::post('/products/{id}/make-default', [AdminController::class, 'makeDefaultProduct'])->name('admin.products.make-default');
    Route::post('/products/{id}/toggle-visibility', [AdminController::class, 'toggleProductVisibility'])->name('admin.products.toggle-visibility');
    
    // Reset to official defaults
    Route::post('/reset-defaults', [AdminController::class, 'resetDefaults'])->name('admin.reset.defaults');
});
