<?php

use Illuminate\Support\Facades\Route;
use Modules\Payments\Http\Controllers\Api\PaymentController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::get('payments', [PaymentController::class, 'index']);
});
