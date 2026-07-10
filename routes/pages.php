<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontend\PolicyController;

Route::prefix('pages')->name('pages.')->group(function () {
    Route::get('/returns', [PolicyController::class, 'returns'])->name('returns');
    Route::get('/security', [PolicyController::class, 'security'])->name('security');
    Route::get('/shopping-guide', [PolicyController::class, 'shoppingGuide'])->name('shopping-guide');
});
