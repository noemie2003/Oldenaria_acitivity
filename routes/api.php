<?php

use App\Http\Controllers\Api\ApiProductController;
use Illuminate\Support\Facades\Route;

// Public API — no authentication required
Route::prefix('v1')->group(function () {
    Route::get('/products', [ApiProductController::class, 'index']);
    Route::get('/products/{id}', [ApiProductController::class, 'show']);
});