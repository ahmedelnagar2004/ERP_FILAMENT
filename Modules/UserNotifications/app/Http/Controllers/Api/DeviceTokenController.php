<?php

namespace Modules\UserNotifications\Http\Controllers\Api;

use Illuminate\Http\Request;
use Modules\Core\Http\Controllers\Api\BaseApiController;
use Modules\UserNotifications\Http\Requests\RegisterDeviceTokenRequest;

class DeviceTokenController extends BaseApiController
{
    public function store(RegisterDeviceTokenRequest $request)
    {
        $request->user()->deviceTokens()->updateOrCreate(
            ['token' => $request->string('token')],
            ['device_type' => $request->string('device_type'), 'last_used_at' => now()],
        );

        return api_success(message: __('Device registered.'), code: 201);
    }

    public function destroy(Request $request, string $token)
    {
        $request->user()->deviceTokens()->where('token', $token)->delete();

        return api_success(message: __('Device unregistered.'));
    }
}
