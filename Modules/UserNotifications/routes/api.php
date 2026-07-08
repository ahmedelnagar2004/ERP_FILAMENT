<?php

use Illuminate\Support\Facades\Route;
use Modules\UserNotifications\Http\Controllers\Api\DeviceTokenController;
use Modules\UserNotifications\Http\Controllers\Api\NotificationController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::get('notifications', [NotificationController::class, 'index']);
    Route::post('notifications/{notification}/read', [NotificationController::class, 'markAsRead']);

    Route::post('device-tokens', [DeviceTokenController::class, 'store']);
    Route::delete('device-tokens/{token}', [DeviceTokenController::class, 'destroy']);
});
