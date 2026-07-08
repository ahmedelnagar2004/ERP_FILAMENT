<?php

namespace Modules\Core\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\CloudMessage;
use Modules\Core\Models\DeviceToken;
use Throwable;

class FcmChannel
{
    public function send(mixed $notifiable, Notification $notification): void
    {
        if (! method_exists($notification, 'toFcm')) {
            return;
        }

        $tokens = $notifiable->routeNotificationForFcm();

        if (empty($tokens)) {
            return;
        }

        /** @var CloudMessage $message */
        $message = $notification->toFcm($notifiable);

        try {
            $report = app(Messaging::class)->sendMulticast($message, $tokens);
        } catch (Throwable $e) {
            // Firebase credentials missing or unreachable — don't block the
            // other notification channels (e.g. database) over a push failure.
            Log::warning('FCM push skipped: '.$e->getMessage());

            return;
        }

        foreach ($report->invalidTokens() as $invalidToken) {
            DeviceToken::where('token', $invalidToken)->delete();
        }
    }
}
