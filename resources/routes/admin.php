<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\BannerSliderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\Admin\GenderBannerController;
use App\Http\Controllers\Admin\HeaderController;
use App\Http\Controllers\Admin\HeaderFooterController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\InnerCategoryController;
use App\Http\Controllers\Admin\OnTrendPickController;
use App\Models\Footer;
use GuzzleHttp\Psr7\Header;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

// 🔐 Authentication (Login)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('login.submit');
});

// 🔒 Protected Routes (After Login)
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {

    // 🔹 Logout
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

    // 🔹 Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Product Management
    |--------------------------------------------------------------------------
    */
    Route::get('products', [ProductController::class, 'products'])->name('products.index');
    Route::get('products/create', [ProductController::class, 'createProduct'])->name('products.create');
    Route::post('products/store', [ProductController::class, 'store'])->name('products.store');
    Route::get('products/edit/{id}', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    // orders routes 
    Route::get('orders', [OrderController::class, 'index'])->name('order.index');
    Route::get('orders/details/{orderId}', [OrderController::class, 'showOrderDetails'])->name('order.details');
    Route::post('orders/mark_shipped', [OrderController::class, 'markShipped'])->name('order.markShipped');
    Route::post('orders/mark_cancel', [OrderController::class, 'markCancel'])->name('order.markCancel');
    Route::get('orders/mark_delivered/{orderId}', [OrderController::class, 'markDelivered'])->name('order.markDelivered');

    Route::get('get-subcategories/{category_id}', [ProductController::class, 'getSubcategories'])->name('get-subcategories');
    Route::get('get-innercategories/{subcategory_id}', [ProductController::class, 'getInnercategories'])->name('get-innercategories');

    /*
    |--------------------------------------------------------------------------
    | Category Management
    |--------------------------------------------------------------------------
    */
    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::post('categories/{id}/toggle', [CategoryController::class, 'toggleStatus'])
        ->name('categories.toggle');

    /*
    |--------------------------------------------------------------------------
    | Sub Category Management
    |--------------------------------------------------------------------------
    */
    Route::get('subcategories', [SubcategoryController::class, 'index'])->name('subcategories.index');
    Route::get('subcategories/create', [SubcategoryController::class, 'create'])->name('subcategories.create');
    Route::post('subcategories', [SubcategoryController::class, 'store'])->name('subcategories.store');
    Route::get('subcategories/{id}/edit', [SubcategoryController::class, 'edit'])->name('subcategories.edit');
    Route::put('subcategories/{id}', [SubcategoryController::class, 'update'])->name('subcategories.update');
    Route::post('subcategories/{id}/toggle', [SubcategoryController::class, 'toggleStatus'])
        ->name('subcategories.toggle');

    /*
    |--------------------------------------------------------------------------
    | Inner Category Management
    |--------------------------------------------------------------------------
    */
    Route::get('innercategories', [InnercategoryController::class, 'index'])->name('innercategories.index');
    Route::get('innercategories/create', [InnercategoryController::class, 'create'])->name('innercategories.create');
    Route::post('innercategories', [InnercategoryController::class, 'store'])->name('innercategories.store');
    Route::get('innercategories/{id}/edit', [InnercategoryController::class, 'edit'])->name('innercategories.edit');
    Route::put('innercategories/{id}', [InnercategoryController::class, 'update'])->name('innercategories.update');
    Route::post('innercategories/{id}/toggle', [InnercategoryController::class, 'toggleStatus'])->name('innercategories.toggle');
    Route::get('get-subcategories/{category_id}', [InnercategoryController::class, 'getSubcategories'])
        ->name('get-subcategories');
});

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {

    Route::get('/footer', [FooterController::class, 'index'])->name('footer');
    Route::post('/footer/store', [FooterController::class, 'store'])->name('footer.store');

    // Banner Slider
    Route::get('/banner-slider', [BannerSliderController::class, 'index'])->name('banner_slider');
    Route::post('/banner-slider/store', [BannerSliderController::class, 'store'])->name('banner_slider.store');

    // On-Trend Picks Routes
    Route::get('/on-trend-picks', [OnTrendPickController::class, 'index'])->name('on_trend_picks');
    Route::post('/on-trend-picks/store', [OnTrendPickController::class, 'store'])->name('on_trend_picks.store');


    // Men & Women Banner
    Route::get('/men-section', [GenderBannerController::class, 'index'])->name('men_section');
    Route::post('/men-section/store', [GenderBannerController::class, 'store'])->name('men_section.store');
    Route::get('/women-section', [GenderBannerController::class, 'showForm'])->name('women_section');
    Route::post('/women-section/save', [GenderBannerController::class, 'saveData'])->name('women_section.save');
});
