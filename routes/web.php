
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminManagementController;


// ==========================================
// CONTACT ROUTES
// ==========================================

Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.submit');


// ==========================================
// CUSTOMER / STORE ROUTES
// ==========================================

Route::get('/', [ProductController::class, 'index'])
    ->name('home');

Route::get('/shop', [ProductController::class, 'shop'])
    ->name('shop');

Route::get('/products/{id}', [ProductController::class, 'show'])
    ->name('products.show');


// ==========================================
// CART ROUTES
// ==========================================

Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart/add/{id}', [CartController::class, 'add'])
    ->name('cart.add');

Route::post('/cart/update/{id}', [CartController::class, 'update'])
    ->name('cart.update');

Route::post('/cart/remove/{id}', [CartController::class, 'remove'])
    ->name('cart.remove');


// ==========================================
// CHECKOUT ROUTES
// ==========================================

Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout.index');

Route::post('/checkout', [CheckoutController::class, 'place'])
    ->name('checkout.place');

Route::get('/order-success/{number}', [CheckoutController::class, 'success'])
    ->name('checkout.success');


// ==========================================
// CUSTOMER AUTHENTICATION
// ==========================================

Route::get('/login', [CustomerAuthController::class, 'loginForm'])
    ->name('login');

Route::post('/login', [CustomerAuthController::class, 'login'])
    ->name('login.post');

Route::get('/register', [CustomerAuthController::class, 'registerForm'])
    ->name('register');

Route::post('/register', [CustomerAuthController::class, 'register'])
    ->name('register.post');

Route::post('/logout', [CustomerAuthController::class, 'logout'])
    ->name('logout');

Route::get('/account', [CustomerAuthController::class, 'account'])
    ->name('account');


// ==========================================
// ADMIN ROUTES
// ==========================================

Route::prefix('admin')->name('admin.')->group(function () {

    // Admin Login / Logout

    Route::get('/login', [AdminController::class, 'loginForm'])
        ->name('login');

    Route::post('/login', [AdminController::class, 'login'])
        ->name('login.post');

    Route::post('/logout', [AdminController::class, 'logout'])
        ->name('logout');


    // Admin Dashboard

    Route::get('/', [AdminController::class, 'dashboard'])
        ->name('dashboard');


    // Order Management

    Route::get('/orders', [AdminController::class, 'orders'])
        ->name('orders');

    Route::get('/orders/{id}', [AdminController::class, 'order'])
        ->name('orders.show');

    Route::post('/orders/{id}/status', [AdminController::class, 'updateOrder'])
        ->name('orders.update');


    // Product Management (Superadmin only - controller protected)

    Route::get('/products', [AdminProductController::class, 'index'])
        ->name('products');

    Route::get('/products/create', [AdminProductController::class, 'create'])
        ->name('products.create');

    Route::post('/products', [AdminProductController::class, 'store'])
        ->name('products.store');

    Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])
        ->name('products.edit');

    Route::put('/products/{id}', [AdminProductController::class, 'update'])
        ->name('products.update');

    Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])
        ->name('products.destroy');


    // ======================================
    // SUBADMIN MANAGEMENT (SUPERADMIN ONLY)
    // ======================================

    Route::get('/subadmins', [AdminManagementController::class, 'index'])
        ->name('subadmins');

    Route::get('/subadmins/create', [AdminManagementController::class, 'create'])
        ->name('subadmins.create');

    Route::post('/subadmins', [AdminManagementController::class, 'store'])
        ->name('subadmins.store');

    Route::get('/subadmins/{id}/edit', [AdminManagementController::class, 'edit'])
        ->name('subadmins.edit');

    Route::put('/subadmins/{id}', [AdminManagementController::class, 'update'])
        ->name('subadmins.update');

    Route::post('/subadmins/{id}/toggle-status', [AdminManagementController::class, 'toggleStatus'])
        ->name('subadmins.toggle');

    Route::post('/subadmins/{id}/reset-password', [AdminManagementController::class, 'resetPassword'])
        ->name('subadmins.reset-password');

});
