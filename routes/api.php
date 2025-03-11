<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\Api\DishController;
use App\Http\Controllers\Api\OrderController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/orders', [OrderController::class, 'index']);
Route::get('/orders/{id}', [OrderController::class, 'show']);

//Route::get('/dishes', [DishController::class, 'index']);
//Route::get('/dishes/{id}', [DishController::class, 'show']);
//Route::post('/dishes', [DishController::class, 'store']);
//Route::put('/dishes/{id}', [DishController::class, 'update']);
//Route::delete('/dishes/{id}', [DishController::class, 'destroy']);

Route::post('/webhook/stripe', [WebhookController::class, 'handleStripeWebhook']);


