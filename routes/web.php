<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\SellerDashboardController;
use App\Http\Controllers\NegotiationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\RajaOngkirControllerV2;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminController;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Login / Register dengan Google
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Halaman pembayaran Midtrans
Route::get('/orders/{order}/payment', [OrderController::class, 'showPayment'])
    ->name('orders.payment');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/wallet', function () {
    return view('wallet.index');
})->name('wallet.index');



    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/explore', [DashboardController::class, 'explore'])->name('explore');
    Route::get('/my-products', [DashboardController::class, 'myProducts'])->name('my-products');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Products
    Route::resource('products', ProductController::class);
    // Categories routes (clean URL)
Route::get('/categories/{category}', [ProductController::class, 'category'])->name('categories.show');
    
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/update/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{cart}', [CartController::class, 'remove'])->name('cart.remove');
    
    // Orders
    Route::get('/orders/history', [OrderController::class, 'history'])->name('orders.history');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    

// Tambahkan di dalam group middleware auth
Route::get('/store/{user}', [StoreController::class, 'index'])->name('store.show');

Route::middleware('auth')->group(function () {
    Route::get('/seller/setup', [SellerController::class, 'create'])->name('seller.setup');

    Route::post('/seller/setup', [SellerController::class, 'store'])->name('seller.store');
    Route::get('/sell', function () {

        $user = auth()->user();

        if (empty($user->city) || empty($user->address)) {
            return redirect()->route('seller.setup');
        }

        return redirect()->route('products.create');

    })->name('sell.check');
});

Route::post('/nego/store', [NegotiationController::class, 'store'])
    ->name('nego.store')
    ->middleware('auth');

    Route::middleware('auth')->group(function () {

    Route::get('/messages',
        [MessageController::class, 'index'])
        ->name('messages.index');

        Route::post(
    '/nego/store',
    [NegotiationController::class, 'store']
)->name('nego.store');

Route::get(
    '/seller/negotiations',
    [NegotiationController::class, 'inbox']
)->name('negotiations.inbox');

Route::get(
    '/my-negotiations',
    [NegotiationController::class, 'myNegotiations']
)->name('my.negotiations');

Route::post(
    '/negotiation/{id}/checkout',
    [NegotiationController::class, 'checkout']
)->name('negotiation.checkout');

});

Route::post('/negotiation/{id}/accept',
    [NegotiationController::class, 'accept']
)->name('negotiation.accept');

Route::post('/negotiation/{id}/reject',
    [NegotiationController::class, 'reject']
)->name('negotiation.reject');

Route::middleware('auth')->group(function () {

    Route::get(
        '/checkout/negotiation/{id}',
        [NegotiationController::class, 'checkoutForm']
    )->name('checkout.form');

    Route::get('/checkout', [OrderController::class, 'showCheckout'])
    ->name('checkout.show');

Route::post('/checkout/process', [OrderController::class, 'processCheckout'])
    ->name('checkout.process');

});

Route::get(
    '/seller/orders',
    [OrderController::class, 'sellerOrders']
)->name('seller.orders');

Route::get('/seller/dashboard', [SellerDashboardController::class, 'index'])
    ->name('seller.dashboard')
    ->middleware('auth');

Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');         // Terjual
Route::get('/orders/purchases', [OrderController::class, 'purchases'])->name('orders.purchases'); // Dibeli

Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index')->middleware('auth');

Route::post('/orders/{order}/confirm',  [OrderController::class, 'confirm'])->name('orders.confirm');
Route::post('/orders/{order}/ship',     [OrderController::class, 'ship'])->name('orders.ship');
Route::post('/orders/{order}/complete', [OrderController::class, 'complete'])->name('orders.complete');
Route::post('/orders/{order}/cancel',   [OrderController::class, 'cancel'])->name('orders.cancel');
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

// cek_raja_ongkir_v2
Route::get('/cek-ongkir', function () {
    return view('cek-ongkir');
});
Route::get('/ongkir/get-destination', [RajaOngkirControllerV2::class, 'getDestination']);
Route::post('/ongkir/calculate', [RajaOngkirControllerV2::class, 'calculateOngkir']);

// Webhook Midtrans — HARUS di luar middleware auth
Route::post('/midtrans/callback', [OrderController::class, 'handleMidtransCallback'])
    ->name('midtrans.callback');

    Route::get('/negotiation/{id}/checkout', [NegotiationController::class, 'checkoutForm'])
    ->name('negotiation.checkout.form');


Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/beranda', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/products', [AdminController::class, 'products'])->name('products');
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    });