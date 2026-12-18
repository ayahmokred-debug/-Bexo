<?php

use App\Http\Controllers\PurchasesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/paypal/create-payment', [PurchasesController::class, 'createPayment']);
Route::post('/paypal/execute-payment', [PurchasesController::class, 'executePayment']);