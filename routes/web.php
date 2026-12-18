<?php

use App\Http\Controllers\AgroProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CoffeeController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HoneyController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\PurchasesController;
use Illuminate\Support\Facades\Route;

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashbord', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::get('/', [GalleryController::class, 'index'])->name('gallery');
Route::get('/search', [GalleryController::class, 'search'])->name('search');

Route::get('/product/{product}', [ProductsController::class, 'details'])->name('product.details');
Route::post('/product/{product}/rate', [ProductsController::class, 'rateProduct'])->name('product.rate');

Route::get('/Types' , function(){
    return view('types.index');
})->name('Types');
Route::post('/rate/price/{product}', [ProductsController::class, 'ratePrice'])
    ->name('ratePrice');

// تقييم الجودة
Route::post('/rate/quality/{product}', [ProductsController::class, 'rateQuality'])
    ->name('rateQuality');

// تقييم الطعم
Route::post('/rate/taste/{product}', [ProductsController::class, 'rateTaste'])
    ->name('rateTaste');
Route::get('/coffee', [CoffeeController::class, 'list'])->name('coffee.index');
Route::get('/coffee/search', [CoffeeController::class, 'search'])->name('coffee.search');
Route::get('/coffee/{coffeeType}', [CoffeeController::class, 'result'])->name('coffee.show');
Route::get('/allcoffee',[ CoffeeController::class, 'allcoffee'])->name('allcoffee');

Route::get('/honey', [HoneyController::class, 'list'])->name('honey.index');
Route::get('/honey/search', [HoneyController::class, 'search'])->name('honey.search');
Route::get('/honey/{honeyType}', [HoneyController::class, 'result'])->name('honey.show');
Route::get('/allhoney', [HoneyController::class, 'allhoney'])->name('allhoney');

Route::get('/agroProduct', [AgroProductController::class, 'list'])->name('agroProduct.index');
Route::get('/agroProduct/search', [AgroProductController::class, 'search'])->name('agroProduct.search');
Route::get('/agroProduct/{agroProduct}', [AgroProductController::class, 'result'])->name('agroProduct.show');
Route::get('/allagro',[AgroProductController::class, 'allAgro'])->name('allAgro');

Route::post('/cart', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [CartController::class, 'viewCart'])
    ->middleware('auth.toast')->name('cart.view');

Route::post('/removeOne/{product}', [CartController::class, 'removeOne'])->name('cart.remove_one');
Route::post('/removeAll/{product}', [CartController::class, 'removeAll'])->name('cart.remove_all');
Route::get('/checkout', [PaymentController::class, 'creditCheckout'])->name('credit.checkout');
Route::post('/checkout', [PaymentController::class, 'purchase'])->name('products.purchase');

Route::get('/myproduct', [PaymentController::class, 'myProduct'])->name('my.product');

Route::get('/notifications', [NotificationsController::class, 'index'])
    ->middleware('auth')->name('notifications');