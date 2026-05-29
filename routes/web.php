<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;


/*
|--------------------------------------------------------------------------
| PUBLIC PAGES
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

/*
|--------------------------------------------------------------------------
| CART + CHECKOUT (USER)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/add/{id}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::get('/cart/remove/{id}', [CartController::class, 'remove'])
        ->name('cart.remove');

    Route::get('/checkout', [CartController::class, 'checkout'])
        ->name('checkout');

    Route::post('/checkout/process', [CartController::class, 'processCheckout'])
        ->name('checkout.process');
});

/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('admin.dashboard');

        Route::get('/products', [ProductController::class, 'adminIndex'])
            ->name('admin.products');

        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('products.create');

        Route::post('/products/store', [ProductController::class, 'store'])
            ->name('products.store');

        Route::get('/products/edit/{id}', [ProductController::class, 'edit'])
            ->name('products.edit');

        Route::post('/products/update/{id}', [ProductController::class, 'update'])
            ->name('products.update');

        Route::get('/products/delete/{id}', [ProductController::class, 'delete'])
            ->name('products.delete');
    });

/*
|--------------------------------------------------------------------------
| PROFILE (DEFAULT LARAVEL)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| CLEAR CART TEMPORARY ROUTE
|--------------------------------------------------------------------------
*/

Route::get('/clear-cart', function () {

    session()->forget('cart');

    return 'Cart Cleared';
});

Route::get('/admin/orders', [App\Http\Controllers\OrderController::class, 'index']);
Route::get('/admin/orders/{id}', [App\Http\Controllers\OrderController::class, 'show']);
Route::middleware(['auth'])->group(function () {

    Route::get('/admin/orders', [App\Http\Controllers\OrderController::class, 'index']);

    Route::get('/admin/orders/{id}', [App\Http\Controllers\OrderController::class, 'show']);

});

Route::get('/admin/profile', function () {
    return view('admin.profile');
})->middleware('auth');

Route::delete('/delete-account', [UserController::class, 'delete'])
    ->name('account.delete');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';