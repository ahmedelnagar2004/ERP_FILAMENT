<?php

namespace Modules\UserNotifications\Http\Controllers\Api;

use Illuminate\Http\Request;
use Modules\Core\Http\Controllers\Api\BaseApiController;
use Modules\UserNotifications\Http\Resources\NotificationResource;

class NotificationController extends BaseApiController
{
    public function index(Request $request)
    {
        return api_success(NotificationResource::collection($request->user()->notifications()->paginate(20)));
    }

    public function markAsRead(Request $request, string $notification)
    {
        $record = $request->user()->notifications()->findOrFail($notification);
        $record->markAsRead();

        return api_success(message: __('Notification marked as read.'));
    }
}
