<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\MenuController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ProductController;


Route::get('/', function () {
    return view('user.home');
})->name('home');

Route::get('/location', function () {
    return view('user.location');
})->name('location');


// Admin Panel 
Route::get('/admin/login', function () {
    return view('admin.login');
});

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.process');

Route::get('/admin/register', function () {
        return view('admin.register');
    })->name('admin.register');
    
Route::post('/admin/register', [AuthController::class, 'register'])
    ->name('admin.register.process');

Route::post('/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');

Route::middleware(['auth:admin'])->group(function () {
Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

  // Menu Sidebar Admin
  Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/products', [ProductController::class, 'index'])
        ->name('products');
    
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');

    Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');

    Route::get('/customers', [AuthController::class, 'customers'])
        ->name('customers');

    Route::get('/orders', [AuthController::class, 'orders'])
        ->name('orders');

    Route::get('/reports', [AuthController::class, 'reports'])
        ->name('reports');

    Route::get('/settings', [AuthController::class, 'settings'])
        ->name('settings');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});


Route::get('/menu', [MenuController::class, 'index'])->name('menu');

Route::get('/menu/makanan', [MenuController::class, 'makanan'])
    ->name('menu.makanan');

Route::get('/menu/makanan/{id}', [MenuController::class, 'detailMakanan'])->name('menu.detail-makanan');

Route::get('/menu/minuman', [MenuController::class, 'minuman'])
    ->name('menu.minuman');

Route::get('/menu/pastry', [MenuController::class, 'pastry'])
    ->name('menu.pastry');

Route::get('/menu/pastry/{id}', [MenuController::class, 'detailPastry'])->name('menu.pastry.detail');

/* ================= ORDER ================= */

Route::get('/order/konfirmasi/{id}', [OrderController::class, 'index'])->name('order.konfirmasi');

Route::get('/pembayaran', function () {
    return view('user.pembayaran');
})->name('pembayaran');

/* ================= CART ================= */

Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'updateQuantity'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/cart', [CartController::class, 'getCart'])->name('cart.get');