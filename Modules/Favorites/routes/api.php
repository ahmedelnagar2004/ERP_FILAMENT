<?php

use Illuminate\Support\Facades\Route;
use Modules\Favorites\Http\Controllers\Api\FavoriteController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::get('favorites', [FavoriteController::class, 'index']);
    Route::post('favorites/toggle', [FavoriteController::class, 'toggle']);
});
