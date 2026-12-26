
<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ShopController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [ShopController::class, 'home'])->name('home');

Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');

Route::get('/shop/{product:slug}', [ShopController::class, 'show'])
    ->name('shop.show');

Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/shipping', 'pages.shipping')->name('shipping');
Route::view('/returns', 'pages.returns')->name('returns');
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/faq', 'pages.faq')->name('faq');

/*
|--------------------------------------------------------------------------
| Contact Form
|--------------------------------------------------------------------------
*/

Route::post('/contact', function (Request $request) {

    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email'],
        'message' => ['required', 'string', 'max:2000'],
    ]);

    return back()->with(
        'success',
        'Thank you. Our team will contact you soon.'
    );

})->name('contact.submit');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest');

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
    ->middleware(['guest', 'throttle:6,1'])
    ->name('password.email');

Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])
    ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->middleware(['guest', 'throttle:6,1'])
    ->name('password.update');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Shopping Cart Routes
|--------------------------------------------------------------------------
*/

Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart/{product}', [CartController::class, 'store'])
    ->name('cart.store');

Route::patch('/cart/{cartItem}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])
    ->name('cart.destroy');

/*
|--------------------------------------------------------------------------
| Checkout Routes
|--------------------------------------------------------------------------
*/

Route::get('/checkout', [CheckoutController::class, 'index'])
    ->middleware('auth')
    ->name('checkout.index');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->middleware('auth')
    ->name('checkout.store');

Route::get('/checkout/{order}/success', [CheckoutController::class, 'success'])
    ->name('checkout.success');

Route::get('/checkout/{order}/invoice', [CheckoutController::class, 'invoice'])
    ->middleware('auth')
    ->name('checkout.invoice');

Route::post('/checkout/{order}/invoice/email', [CheckoutController::class, 'emailInvoice'])
    ->middleware('auth')
    ->name('checkout.invoice.email');

/*
|--------------------------------------------------------------------------
| Customer Account Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('account')
    ->name('account.')
    ->group(function () {

        Route::get('/', [AccountController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/profile', [AccountController::class, 'profile'])
            ->name('profile');

        Route::put('/profile', [AccountController::class, 'updateProfile'])
            ->name('profile.update');

        Route::put('/password', [AccountController::class, 'password'])
            ->name('password.update');

        Route::get('/addresses', [AccountController::class, 'addresses'])
            ->name('addresses');

        Route::post('/addresses', [AccountController::class, 'storeAddress'])
            ->name('addresses.store');

        Route::get('/orders', [AccountController::class, 'orders'])
            ->name('orders');

        Route::get('/orders/{order}', [AccountController::class, 'order'])
            ->name('orders.show');

        Route::post('/orders/{order}/cancel', [AccountController::class, 'cancelOrder'])
            ->name('orders.cancel');

        Route::get('/wishlist', [AccountController::class, 'wishlist'])
            ->name('wishlist');

        Route::post('/wishlist/{productId}', [AccountController::class, 'toggleWishlist'])
            ->name('wishlist.toggle');

        Route::post('/products/{productId}/reviews', [AccountController::class, 'storeReview'])
            ->name('reviews.store');

    });

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // Products
        Route::get('/products', [AdminController::class, 'products'])
            ->name('products');

        Route::get('/products/export', [AdminController::class, 'exportProducts'])
            ->name('products.export');

        // ADD PRODUCT WITH IMAGE UPLOAD
        Route::post('/products', [AdminController::class, 'storeProduct'])
            ->name('products.store');

        Route::post('/products/bulk', [AdminController::class, 'bulkUpdateProducts'])
            ->name('products.bulk');

        Route::put('/products/{product}', [AdminController::class, 'updateProduct'])
            ->name('products.update');

        Route::delete('/products/{product}', [AdminController::class, 'destroyProduct'])
            ->name('products.destroy');

        // Orders
        Route::get('/orders', [AdminController::class, 'orders'])
            ->name('orders');

        Route::put('/orders/{order}', [AdminController::class, 'updateOrder'])
            ->name('orders.update');

        // Customers
        Route::get('/customers', [AdminController::class, 'customers'])
            ->name('customers');

        // Inventory
        Route::get('/inventory', [AdminController::class, 'inventory'])
            ->name('inventory');

        Route::patch('/inventory/{product}/stock', [AdminController::class, 'updateStock'])
            ->name('inventory.stock');

        // Reports
        Route::get('/reports', [AdminController::class, 'reports'])
            ->name('reports');

        // Coupons
        Route::get('/coupons', [AdminController::class, 'coupons'])
            ->name('coupons');

        Route::post('/coupons', [AdminController::class, 'storeCoupon'])
            ->name('coupons.store');

        // Settings
        Route::get('/settings', [AdminController::class, 'settings'])
            ->name('settings');

    });
