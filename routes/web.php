<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\AddressController;
use App\Http\Controllers\User\ProfileController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CarouselController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DiscountController;

use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\Product\CartController;
use App\Http\Controllers\Product\CheckoutController;
use App\Http\Controllers\Product\InvoiceController;
use App\Http\Controllers\Product\OrderController;

use App\Http\Controllers\Auth\GoogleController;

//////////////////////////////////////
// 🌐 PUBLIC / GUEST
//////////////////////////////////////

Route::get('/', [ProductController::class, 'shop']);
Route::get('/about', fn() => view('guest/about'));

// product (public view)
Route::resource('product', ProductController::class);
Route::post('/product/addToCart{id}', [ProductController::class, 'addToCart'])->name('product.addToCart');

//////////////////////////////////////
// 🔐 AUTH (LOGIN REQUIRED)
//////////////////////////////////////

Route::middleware(['auth'])->group(function () {

    //////////////////////////////////////
    // 👤 PROFILE
    //////////////////////////////////////
    Route::get('/profile', [ProfileController::class, 'profile']);
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('/profile/address', AddressController::class);

    //////////////////////////////////////
    // 🛒 CART
    //////////////////////////////////////
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart/plus/{id}', [CartController::class, 'plus']);
    Route::get('/cart/minus/{id}', [CartController::class, 'minus']);
    Route::post('/cart/update/{id}', [CartController::class, 'update']);
    Route::get('/cart/remove/{id}', [CartController::class, 'remove']);

    //////////////////////////////////////
    // 💳 CHECKOUT
    //////////////////////////////////////
    Route::get('/checkout', [CheckoutController::class, 'index']);
    Route::post('/payment', [CheckoutController::class, 'payment']);
    Route::get('/invoice/pdf/{id}', [CheckoutController::class, 'exportPdf']);

    //////////////////////////////////////
    // 🧾 INVOICE
    //////////////////////////////////////
    Route::post('/pay', [CartController::class, 'pay']);
    Route::get('/invoice/{id}', [InvoiceController::class, 'invoice']);

    //////////////////////////////////////
    // 📦 MY ORDERS (USER)
    //////////////////////////////////////
    Route::get('/my-orders', [OrderController::class, 'myOrders']);

    //////////////////////////////////////
    // ⏳ PROCESSING
    //////////////////////////////////////
    Route::get('/processing/{id}', fn($id) => view('processing', compact('id')));
});

//////////////////////////////////////
// 👑 ADMIN & SUPER ADMIN
//////////////////////////////////////

Route::middleware(['auth', 'admin'])->group(function () {
//Discounts
    Route::resource('discount', DiscountController::class);


    Route::get('/users/create', [UserController::class, 'create']);
    Route::post('/users/store', [UserController::class, 'store']);

    //////////////////////////////////////
    // 📊 DASHBOARD
    //////////////////////////////////////
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');
    //////////////////////////////////////
    // 📦 ORDER MANAGEMENT
    //////////////////////////////////////
    Route::get('/orders', [OrderController::class, 'index']);
    Route::delete('/orders/{id}', [OrderController::class, 'destroy']);
    Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus']);

    //////////////////////////////////////
    // 👤 USER MANAGEMENT
    //////////////////////////////////////
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/edit/{id}', [UserController::class, 'edit']);
    Route::put('/users/update/{id}', [UserController::class, 'update']);
    Route::delete('/users/delete/{id}', [UserController::class, 'destroy']);

    //////////////////////////////////////
    // 📦 PRODUCT MANAGEMENT
    //////////////////////////////////////
    Route::resource('product', ProductController::class)->except(['index', 'show']);

    //////////////////////////////////////
    // 🗂️ CATEGORY
    //////////////////////////////////////
    Route::resource('category', CategoryController::class);

    //////////////////////////////////////
    // 🎞️ CAROUSEL
    //////////////////////////////////////
    Route::resource('carousel', CarouselController::class);
});

//////////////////////////////////////
// 🔐 SUPER ADMIN ONLY (LEVEL TERTINGGI)
//////////////////////////////////////

Route::middleware(['auth', 'super_admin'])->group(function () {

    // contoh:
    Route::post('/users/{id}/change-role', [UserController::class, 'changeRole']);

    // bisa tambah:
    // - setting website
    // - hapus admin
});

//////////////////////////////////////
// 🔐 DASHBOARD DEFAULT
//////////////////////////////////////

Route::get('/dashboard', fn() => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

//////////////////////////////////////
// 🌐 GOOGLE LOGIN
//////////////////////////////////////

Route::get('auth/google', [GoogleController::class, 'redirect'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'callback']);

//////////////////////////////////////
// 🔐 AUTH DEFAULT
//////////////////////////////////////

require __DIR__ . '/auth.php';