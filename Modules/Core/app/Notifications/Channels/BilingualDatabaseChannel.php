<?php

namespace Modules\Core\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

/**
 * Database channel that writes bilingual notifications to the notifiable's
 * own notifications table (user_notifications / admin_notifications) with
 * separate json `title` and `body` columns.
 *
 * The notification must implement toBilingualDatabase($notifiable) returning:
 * ['title' => ['ar' => ..., 'en' => ...], 'body' => [...], 'data' => [...]]
 */
class BilingualDatabaseChannel
{
    public function send(mixed $notifiable, Notification $notification): void
    {
        if (! method_exists($notification, 'toBilingualDatabase')) {
            return;
        }

        $payload = $notification->toBilingualDatabase($notifiable);

        $notifiable->notifications()->create([
            'id' => $notification->id ?? (string) Str::uuid(),
            'type' => $notification::class,
            'title' => $payload['title'],
            'body' => $payload['body'],
            'data' => $payload['data'] ?? null,
            'read_at' => null,
        ]);
    }
}
