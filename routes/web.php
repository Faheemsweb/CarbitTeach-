<?php

use App\Http\Controllers\backend\AuthController as adminAuth;
use App\Http\Controllers\backend\backendController;
use App\Http\Controllers\Frontend\authController;
use App\Http\Controllers\Frontend\cartController;
use App\Http\Controllers\Frontend\HomeController;
use Illuminate\Support\Facades\Route;

// Frontend Routes
Route::name('frontend.')->group(function () {

    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/index_2', [HomeController::class, 'index2'])->name('index-2');
    Route::get('/index_3', [HomeController::class, 'index3'])->name('index-3');
    Route::get('/wishlist', [HomeController::class, 'wishlist'])->name('wishlist');
    Route::get('/cart', [HomeController::class, 'cart'])->name('cart');
    Route::get('/checkout', [HomeController::class, 'checkout'])->name('checkout');
    Route::get('/product/{id}', [HomeController::class, 'product'])->name('product.show');
    Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
    Route::get('/about', [HomeController::class, 'about'])->name('about');
    Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
    Route::get('/blog-detail', [HomeController::class, 'blogDetail'])->name('blog-detail');
    Route::get('/blog-left-sidebar', [HomeController::class, 'blogLeftSidebar'])->name('blog-left-sidebar');
    Route::get('/blog-masonry', [HomeController::class, 'blogMasonry'])->name('blog-masonry');
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/blog-right-sidebar', [HomeController::class, 'blogRightSidebar'])->name('blog-right-sidebar');
    Route::get('/dash-edit-profile', [HomeController::class, 'dash_edit_profile'])->name('dash-edit-profile');
    Route::get('/dash-address-book', [HomeController::class, 'dash_address_book'])->name('dash-address-book');
    Route::get('/dash-my-order', [HomeController::class, 'dash_my_order'])->name('dash-my-order');
    Route::get('/dash-payment-option', [HomeController::class, 'dash_payment_option'])->name('dash-payment-option');
    Route::get('/dash-track-order', [HomeController::class, 'dash_track_order'])->name('dash-track-order');
    Route::get('/empty-card', [HomeController::class, 'empty_card'])->name('empty-card');
    Route::get('/empty-search', [HomeController::class, 'empty_search'])->name('empty-search');
    Route::get('/empty-wishlist', [HomeController::class, 'empty_wishlist'])->name('empty-wishlist');
    Route::get('/shop-grid-full', [HomeController::class, 'shop_grid_full'])->name('shop-grid-full');
    Route::get('/shop-grid-left', [HomeController::class, 'shop_grid_left'])->name('shop-grid-left');
    Route::get('/shop-grid-right', [HomeController::class, 'shop_grid_right'])->name('shop-grid-right');
    Route::get('/shop-list-full', [HomeController::class, 'shop_list_full'])->name('shop-list-full');
    Route::get('/shop-list-right', [HomeController::class, 'shop_list_right'])->name('shop-list-right');
    Route::get('/shop-list-left', [HomeController::class, 'shop_list_left'])->name('shop-list-left');
    Route::get('/shop-side-version-2', [HomeController::class, 'shop_side_version_2'])->name('shop-side-version-2');
    Route::get('/product-detail', [HomeController::class, 'product_detail'])->name('product_detail');
    Route::get('/product-detail-variable', [HomeController::class, 'product_detail_variable'])->name('product_detail_variable');
    Route::get('/product-detail-affiliate', [HomeController::class, 'product_detail_affiliate'])->name('product_detail_affiliate');
    Route::get('/signin', [authController::class, 'signin'])->name('signin');
    Route::get('/signup', [authController::class, 'signup'])->name('signup');
    Route::get('/lost-password', [authController::class, 'lostPassword'])->name('lost-password');
    Route::post('/cart/add', [cartController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update', [cartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove', [cartController::class, 'remove'])->name('cart.remove');
    Route::post('/filter-products', [HomeController::class, 'filterProducts'])->name('filter_products');

});
Route::prefix('admin')->name('backend.')->group(function () {
    Route::get('/login', [adminAuth::class, 'showLoginForm'])->name('login');
    Route::post('/login', [adminAuth::class, 'login'])->name('login.post');
});

Route::middleware(['admin'])->prefix('admin')->name('backend.')->group(function () {

    Route::get('/', [BackendController::class, 'index'])->name('home');
    // Category
    Route::get('/category', [BackendController::class, 'show_categories'])->name('show_categories');
    Route::get('/add_category', [BackendController::class, 'show_add_categories'])->name('show_add_categories');
    Route::post('/store_categories', [BackendController::class, 'store_categories'])->name('store_categories');
    Route::get('/categories/{id}/edit', [BackendController::class, 'edit'])->name('categories_edit');
    Route::put('/categories/{id}', [BackendController::class, 'update'])->name('categories_update');
    Route::delete('/categories/{id}', [BackendController::class, 'destroy'])->name('categories_destroy');
    Route::put('/categories/{id}/status', [BackendController::class, 'updateStatus'])->name('categories_status');
    // End Category

    // Brands Routes
    Route::get('/brands', [BackendController::class, 'show_brands'])->name('show_brands');
    Route::get('/add_brand', [BackendController::class, 'show_add_brands'])->name('show_add_brands');
    Route::post('/store_brands', [BackendController::class, 'store_brands'])->name('store_brands');
    Route::get('/brands/{id}/edit', [BackendController::class, 'edit_brand'])->name('brands_edit');
    Route::put('/brands/{id}', [BackendController::class, 'update_brand'])->name('brands_update');
    Route::delete('/brands/{id}', [BackendController::class, 'destroy_brand'])->name('brands_destroy');
    Route::put('/brands/{id}/status', [BackendController::class, 'update_brand_status'])->name('brands_status');
    // Brands Routes

    // Product Routes
    Route::get('/products', [BackendController::class, 'show_products'])->name('show_products');
    Route::get('/add_product', [BackendController::class, 'show_add_products'])->name('show_add_products');
    Route::post('/store_product', [BackendController::class, 'store_products'])->name('store_products');
    Route::get('/products/{id}/edit', [BackendController::class, 'edit_product'])->name('products_edit');
    Route::put('/products/{id}', [BackendController::class, 'update_product'])->name('products_update');
    Route::delete('/products/{id}', [BackendController::class, 'destroy_product'])->name('products_destroy');
    Route::put('/products/{id}/status', [BackendController::class, 'update_product_status'])->name('products_status');
    Route::post('/logout', [adminAuth::class, 'logout'])->name('logout');
    // Banners
    Route::get('/banners', [BackendController::class, 'show_banners'])->name('show_banners');
    Route::get('/banners/add', [BackendController::class, 'show_add_banner'])->name('show_add_banner');
    Route::post('/banners/store', [BackendController::class, 'store_banner'])->name('store_banner');
    Route::get('/banners/{id}/edit', [BackendController::class, 'edit_banner'])->name('banners_edit');
    Route::put('/banners/{id}', [BackendController::class, 'update_banner'])->name('banners_update');
    Route::delete('/banners/{id}', [BackendController::class, 'destroy_banner'])->name('banners_destroy');
    // Deal Routes
    Route::get('/deals', [BackendController::class, 'show_deals'])->name('show_deals');
    Route::get('/add_deal', [BackendController::class, 'show_add_deals'])->name('show_add_deals');
    Route::post('/store_deal', [BackendController::class, 'store_deals'])->name('store_deals');
    Route::get('/deals/{id}/edit', [BackendController::class, 'edit_deal'])->name('deals_edit');
    Route::put('/deals/{id}', [BackendController::class, 'update_deal'])->name('deals_update');
    Route::delete('/deals/{id}', [BackendController::class, 'destroy_deal'])->name('deals_destroy');
    Route::put('/deals/{id}/status', [BackendController::class, 'update_deal_status'])->name('deals_status');
    // Poster Routes
    Route::get('/posters', [BackendController::class, 'show_posters'])->name('show_posters');
    Route::get('/add_poster', [BackendController::class, 'show_add_posters'])->name('show_add_posters');
    Route::post('/store_poster', [BackendController::class, 'store_posters'])->name('store_posters');
    Route::get('/posters/{id}/edit', [BackendController::class, 'edit_poster'])->name('posters_edit');
    Route::put('/posters/{id}', [BackendController::class, 'update_poster'])->name('posters_update');
    Route::delete('/posters/{id}', [BackendController::class, 'destroy_poster'])->name('posters_destroy');
    Route::get('/posters/{id}/view', [BackendController::class, 'view_poster'])->name('posters_view');
    // Client Review Routes
    Route::get('/client-reviews', [BackendController::class, 'show_client_reviews'])->name('show_client_reviews');
    Route::get('/add-client-review', [BackendController::class, 'show_add_client_reviews'])->name('show_add_client_reviews');
    Route::post('/store-client-review', [BackendController::class, 'store_client_reviews'])->name('store_client_reviews');
    Route::get('/client-reviews/{id}/edit', [BackendController::class, 'edit_client_review'])->name('client_reviews_edit');
    Route::put('/client-reviews/{id}', [BackendController::class, 'update_client_review'])->name('client_reviews_update');
    Route::delete('/client-reviews/{id}', [BackendController::class, 'destroy_client_review'])->name('client_reviews_destroy');
    Route::put('/client-reviews/{id}/status', [BackendController::class, 'update_client_review_status'])->name('client_reviews_status');
    Route::get('/client-reviews/{id}/view', [BackendController::class, 'view_client_review'])->name('client_reviews_view');

});
