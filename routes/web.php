<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\ProductTypeController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductMaterialController;
use App\Http\Controllers\Admin\OrderController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'owner'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('customers', AdminCustomerController::class)
            ->only(['index', 'show', 'edit', 'update']);
        Route::resource('product-types', ProductTypeController::class)->except(['show']);
        Route::resource('materials', MaterialController::class)->except(['show']);
        Route::resource('products', ProductController::class)->except(['show']);
        Route::get('products/{product}/custom-rules', [ProductMaterialController::class, 'index'])->name('products.custom-rules.index');
        Route::post('products/{product}/custom-rules', [ProductMaterialController::class, 'store'])->name('products.custom-rules.store');
        Route::get('products/{product}/custom-rules/{rule}/edit', [ProductMaterialController::class, 'edit'])->name('products.custom-rules.edit');
        Route::put('products/{product}/custom-rules/{rule}', [ProductMaterialController::class, 'update'])->name('products.custom-rules.update');
        Route::delete('products/{product}/custom-rules/{rule}', [ProductMaterialController::class, 'destroy'])->name('products.custom-rules.destroy');
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/create-offline', [OrderController::class, 'createOffline'])->name('orders.create');
        Route::post('orders/store-offline', [OrderController::class, 'storeOffline'])->name('orders.store');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/payment', [OrderController::class, 'addPayment'])->name('orders.payment');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
