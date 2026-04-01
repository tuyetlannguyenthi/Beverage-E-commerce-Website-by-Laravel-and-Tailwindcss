<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;

Route::get('/products', [ProductController::class, 'getAllProducts']);
Route::get('/products/search', [ProductController::class, 'searchProducts']);
Route::get('/products/{slug}', [ProductController::class, 'getProductBySlug']);
