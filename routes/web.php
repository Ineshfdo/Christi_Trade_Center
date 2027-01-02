<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\SuperAdminLoginController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CosmeticController;
use App\Http\Controllers\CustomSectionController;
use App\Http\Controllers\GiftBoxController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PerfumeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SuperAdminPosController;
use App\Http\Controllers\ToyController;
use Illuminate\Support\Facades\Route;

// index - Show all listings
// show - Show single listing
// create - Show form to create new listing
// store - Store new listing
// edit - Show form to edit listing
// update - Update listing
// destroy - Delete listing

// Show HomePage
Route::get('/', [HomeController::class, 'index']);

// About Us Page
Route::view('/about', 'about')->name('about');

// Show Products Page
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Show Single Product
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Perfumes, Toys & Cosmetics
Route::get('/perfumes', [PerfumeController::class, 'index'])->name('perfumes.index');
Route::get('/perfumes/{perfume}', [PerfumeController::class, 'show'])->name('perfumes.show');
Route::get('/toys', [ToyController::class, 'index'])->name('toys.index');
Route::get('/toys/{toy}', [ToyController::class, 'show'])->name('toys.show');
Route::get('/cosmetics', [CosmeticController::class, 'index'])->name('cosmetics.index');
Route::get('/cosmetics/{cosmetic}', [CosmeticController::class, 'show'])->name('cosmetics.show');

// Admin-Defined Storefront Categories (e.g. /category/cloths)
Route::get('/category/{section:slug}', [CustomSectionController::class, 'index'])->name('custom-sections.index');
Route::get('/category/{section:slug}/{customProduct}', [CustomSectionController::class, 'show'])->name('custom-sections.show');

// Custom Gift Boxes & Bags
Route::get('/gift-boxes', [GiftBoxController::class, 'index'])->name('gift-boxes.index');
Route::post('/gift-boxes/add-to-cart', [GiftBoxController::class, 'addToCart'])->name('gift-boxes.add-to-cart');

// Shopping Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/add-item/{type}/{id}', [CartController::class, 'addItem'])
    ->whereIn('type', ['perfume', 'toy', 'cosmetic', 'custom'])
    ->name('cart.add-item');
Route::patch('/cart/update/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{key}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/gift-box/{uid}', [CartController::class, 'removeGiftBox'])->name('cart.remove-gift-box');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Google OAuth (normal customers only)
Route::middleware(['guest'])->group(function () {
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
});

// Checkout & Orders (requires authenticated user)
Route::middleware(['auth'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/checkout', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/checkout/geocode', [OrderController::class, 'geocode'])->name('orders.geocode');
    Route::post('/checkout/delivery-fee', [OrderController::class, 'calculateDeliveryFee'])->name('orders.delivery-fee');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/received', [OrderController::class, 'confirmReceived'])->name('orders.received');
    Route::get('/orders/{order}/receipt', [OrderController::class, 'receipt'])->name('orders.receipt');
});

// Admin Dashboard
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/banners/{slot}', [AdminController::class, 'updateBanner'])->name('admin.banners.update');
    Route::post('/admin/settings/snowflakes', [AdminController::class, 'toggleSnowflakes'])->name('admin.settings.snowflakes');
    Route::post('/admin/settings/halloween', [AdminController::class, 'toggleHalloween'])->name('admin.settings.halloween');
    Route::post('/admin/settings/new-year', [AdminController::class, 'toggleNewYear'])->name('admin.settings.new-year');
    Route::post('/admin/settings/database', [AdminController::class, 'toggleDatabase'])->name('admin.settings.database');
    Route::post('/admin/settings/database/sync', [AdminController::class, 'syncSecondaryDatabase'])->name('admin.settings.database.sync');
    Route::post('/admin/settings/about-images', [AdminController::class, 'updateAboutImages'])->name('admin.settings.about-images');

    // Collection Gallery (Homepage 2-row marquee)
    Route::post('/admin/gallery', [AdminController::class, 'storeGalleryItem'])->name('admin.gallery.store');
    Route::post('/admin/gallery/{galleryItem}', [AdminController::class, 'updateGalleryItem'])->name('admin.gallery.update');
    Route::delete('/admin/gallery/{galleryItem}', [AdminController::class, 'destroyGalleryItem'])->name('admin.gallery.destroy');

    // Catalog CRUD (foods, perfumes, toys, cosmetics)
    Route::post('/admin/catalog/{type}', [AdminController::class, 'storeCatalogItem'])
        ->whereIn('type', ['foods', 'perfumes', 'toys', 'cosmetics'])
        ->name('admin.catalog.store');
    Route::put('/admin/catalog/{type}/{id}', [AdminController::class, 'updateCatalogItem'])
        ->whereIn('type', ['foods', 'perfumes', 'toys', 'cosmetics'])
        ->name('admin.catalog.update');
    Route::delete('/admin/catalog/{type}/{id}', [AdminController::class, 'destroyCatalogItem'])
        ->whereIn('type', ['foods', 'perfumes', 'toys', 'cosmetics'])
        ->name('admin.catalog.destroy');

    // Admin-Defined Storefront Links & Custom Products
    Route::post('/admin/sections', [AdminController::class, 'storeCustomSection'])->name('admin.sections.store');
    Route::put('/admin/sections/{section}', [AdminController::class, 'updateCustomSection'])->name('admin.sections.update');
    Route::delete('/admin/sections/{section}', [AdminController::class, 'destroyCustomSection'])->name('admin.sections.destroy');
    Route::post('/admin/sections/{section}/products', [AdminController::class, 'storeCustomProduct'])->name('admin.sections.products.store');
    Route::put('/admin/sections/{section}/products/{customProduct}', [AdminController::class, 'updateCustomProduct'])->name('admin.sections.products.update');
    Route::delete('/admin/sections/{section}/products/{customProduct}', [AdminController::class, 'destroyCustomProduct'])->name('admin.sections.products.destroy');

    // Order Status & Management
    Route::patch('/admin/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.status');
    Route::delete('/admin/orders/{order}', [AdminController::class, 'destroyOrder'])->name('admin.orders.destroy');
    Route::delete('/admin/completed-orders/{acceptedOrder}', [AdminController::class, 'destroyCompletedOrder'])->name('admin.completed-orders.destroy');

    // Expiring Products Email Alert
    Route::post('/admin/expiring-products/email', [AdminController::class, 'sendExpiryAlertEmail'])->name('admin.expiring.email');

    // User Management (Name, Email, Profile Photo, Role, POS Access)
    Route::put('/admin/customers/{user}', [AdminController::class, 'updateCustomer'])->name('admin.customers.update');
    Route::patch('/admin/users/{user}/role', [AdminController::class, 'toggleUserRole'])->name('admin.users.toggle-role');
    Route::patch('/admin/users/{user}/pos-access', [AdminController::class, 'togglePosAccess'])->name('admin.users.toggle-pos-access');
    Route::delete('/admin/customers/{user}', [AdminController::class, 'destroyCustomer'])->name('admin.customers.destroy');
});

$hiddenAdminLoginPath = '/ctc-auth-portal-88050f831a74db16fc5fff20888a2a72/restricted-gateway-163a7fd1fef48feb656fd3e5481b7dcc/private-vault-9126158ad0d86216a048e24dab07834e/admin-pos-entry-a45db8257b754b7155045115b23898f3/session-verify-cb58856320d976da7f2d237709c82e41/login';

Route::get(
    $hiddenAdminLoginPath,
    [SuperAdminLoginController::class, 'show']
)->name('superadmin.login');

Route::post(
    $hiddenAdminLoginPath,
    [SuperAdminLoginController::class, 'store']
)->middleware('throttle:10,1')->name('superadmin.login.store');

foreach (config('decoy_logins', []) as $decoyIndex => $decoyLoginPath) {
    if (! is_string($decoyLoginPath) || $decoyLoginPath === '' || $decoyLoginPath === $hiddenAdminLoginPath) {
        continue;
    }

    Route::get(
        $decoyLoginPath,
        [SuperAdminLoginController::class, 'showDecoy']
    )->name("superadmin.decoy.login.{$decoyIndex}");

    Route::post(
        $decoyLoginPath,
        [SuperAdminLoginController::class, 'storeDecoy']
    )->middleware('throttle:10,1')->name("superadmin.decoy.login.store.{$decoyIndex}");
}

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'superadmin',
    'throttle:60,1',
])->group(function () {
    Route::get('/pos', [SuperAdminPosController::class, 'index'])->name('pos.index');
    Route::get('/pos/labels', [SuperAdminPosController::class, 'labels'])->name('pos.labels');
    Route::get('/pos/information', [SuperAdminPosController::class, 'information'])->name('pos.information');
    Route::get('/pos/bills/{posBill}/receipt', [SuperAdminPosController::class, 'receipt'])->name('pos.bills.receipt');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'superadmin',
    'throttle:180,1',
])->prefix('pos')->name('pos.')->group(function () {
    Route::get('/catalog', [SuperAdminPosController::class, 'catalog'])->name('catalog');
    Route::post('/labels/sinhala-name', [SuperAdminPosController::class, 'saveSinhalaName'])->name('labels.sinhala-name');
    Route::post('/labels/settings', [SuperAdminPosController::class, 'saveLabelSettings'])->name('labels.settings.save');
    Route::delete('/labels/settings', [SuperAdminPosController::class, 'resetLabelSettings'])->name('labels.settings.reset');
    Route::get('/products/generate-code', [SuperAdminPosController::class, 'generateProductCode'])->name('products.generate-code');
    Route::post('/products', [SuperAdminPosController::class, 'storeProduct'])->name('products.store');
    Route::patch('/products/{type}/{id}/price', [SuperAdminPosController::class, 'updateProductPrice'])
        ->whereIn('type', ['product', 'perfume', 'toy', 'cosmetic', 'custom'])
        ->name('products.update-price');
    Route::get('/bills', [SuperAdminPosController::class, 'bills'])->name('bills.index');
    Route::post('/bills', [SuperAdminPosController::class, 'storeBill'])->name('bills.store');
    Route::post('/bills/email-daily', [SuperAdminPosController::class, 'emailDailySales'])->name('bills.email-daily');
    Route::post('/bills/{posBill}/void', [SuperAdminPosController::class, 'voidBill'])->name('bills.void');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
});
