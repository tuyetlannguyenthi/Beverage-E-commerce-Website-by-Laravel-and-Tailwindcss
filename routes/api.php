<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;

Route::get('/products', [ProductController::class, 'getAllProducts']);
Route::get('/products/search', [ProductController::class, 'searchProducts']);
Route::get('/products/{slug}', [ProductController::class, 'getProductBySlug']);

Route::prefix('n8n')->group(function () {
    Route::get('/ping', [\App\Http\Controllers\Api\N8nController::class, 'ping']);
    Route::get('/orders/{order}', [\App\Http\Controllers\Api\N8nController::class, 'order']);
    Route::post('/subscribers', [\App\Http\Controllers\Api\N8nController::class, 'subscribe']);
});
