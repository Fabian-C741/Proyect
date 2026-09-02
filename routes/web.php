<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ShippingController;

// Páginas públicas
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tienda', [ShopController::class, 'index'])->name('shop.index');
Route::get('/tienda/{slug}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/categoria/{slug}', [ShopController::class, 'category'])->name('shop.category');

// Carrito (público)
Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrito/agregar/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/carrito/actualizar/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/carrito/eliminar/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/carrito/vaciar', [CartController::class, 'clear'])->name('cart.clear');

// Rutas autenticadas
Route::middleware(['auth'])->group(function () {
    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/envio', [CheckoutController::class, 'calculateShipping'])->name('checkout.shipping');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/pago/{order}', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/checkout/pago/{order}', [CheckoutController::class, 'processPayment'])->name('checkout.process');

    // Mis pedidos
    Route::get('/mis-pedidos', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/mis-pedidos/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/mis-pedidos/{order}/cancelar', [OrderController::class, 'cancel'])->name('orders.cancel');
});

// Panel de administración
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        // Categorías
        Route::resource('categories', AdminCategoryController::class)->except(['show']);

        // Productos
        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::patch('products/{product}/stock', [AdminProductController::class, 'updateStock'])->name('products.stock');

        // Pedidos
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

        // Zonas de envío
        Route::resource('shipping', ShippingController::class)->except(['show']);
    });

require __DIR__ . '/auth.php';