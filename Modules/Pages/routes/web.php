<?php

use Illuminate\Support\Facades\Route;
use Modules\Pages\Http\Controllers\Api\PageController;

Route::middleware(['web'])->group(function () {
    Route::prefix('pages')->group(function () {
        Route::get('/', [PageController::class, 'index'])->name('pages.index');
        Route::get('/{key}', [PageController::class, 'show'])->name('pages.show');
    });
});