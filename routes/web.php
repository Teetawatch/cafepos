<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\PaymentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\DeliveryLocationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;

// ===== Home =====
Route::get('/', function () {
    return redirect()->route('menu.index');
});

// ===== Auth Routes =====
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ===== Customer Routes =====
Route::middleware(['check.shop.open', 'expire.orders'])->group(function () {
    Route::get('/order', [MenuController::class, 'index'])->name('menu.index');
    Route::get('/order/product/{product}', [MenuController::class, 'show'])->name('product.show');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/update-quantity', [CartController::class, 'updateQuantity'])->name('cart.updateQuantity');
    Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
    Route::post('/orders', [OrderController::class, 'store'])->name('order.store');
    Route::get('/orders/{order}/payment', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/orders/{order}/expire', [OrderController::class, 'expire'])->name('order.expire');
    Route::post('/orders/{order}/slip', [PaymentController::class, 'uploadSlip'])->name('payment.uploadSlip');
    Route::get('/orders/{order}/success', [OrderController::class, 'success'])->name('order.success');
    Route::get('/orders/{order}/track', [OrderController::class, 'track'])->name('order.track');
});

// ===== Admin Routes =====
Route::prefix('admin')->middleware(['auth', 'expire.orders'])->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('/products', ProductController::class);
    Route::post('/products/{product}/adjust-stock', [ProductController::class, 'adjustStock'])->name('products.adjustStock');

    Route::resource('/categories', CategoryController::class);

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

    Route::resource('/delivery-locations', DeliveryLocationController::class);

    Route::get('/reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
    Route::get('/reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/shop/toggle', [SettingController::class, 'toggleShop'])->name('shop.toggle');
});
