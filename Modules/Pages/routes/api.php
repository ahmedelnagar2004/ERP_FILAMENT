<?php

use Illuminate\Support\Facades\Route;
use Modules\Pages\Http\Controllers\Api\PageController;

Route::prefix('v1')->group(function () {
    Route::get('pages', [PageController::class, 'index']);
    Route::get('pages/{key}', [PageController::class, 'show']);
});
