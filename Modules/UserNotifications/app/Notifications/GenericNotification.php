<?php

namespace Modules\UserNotifications\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FcmNotification;
use Modules\Core\Notifications\Channels\BilingualDatabaseChannel;
use Modules\Core\Notifications\Channels\FcmChannel;
use Modules\Core\Support\Concerns\HasBilingualContent;

class GenericNotification extends Notification
{
    use HasBilingualContent, Queueable;

    /**
     * $title / $body: plain string, or ['ar' => '...', 'en' => '...'].
     */
    public function __construct(
        protected string|array $title,
        protected string|array $body,
        protected array $data = [],
    ) {}

    public function via(object $notifiable): array
    {
        return [BilingualDatabaseChannel::class, FcmChannel::class];
    }

    public function toBilingualDatabase(object $notifiable): array
    {
        return [
            'title' => $this->toTranslations($this->title),
            'body' => $this->toTranslations($this->body),
            'data' => $this->data,
        ];
    }

    public function toFcm(object $notifiable): CloudMessage
    {
        return CloudMessage::new()
            ->withNotification(FcmNotification::create(
                $this->translated($this->title),
                $this->translated($this->body),
            ))
            ->withData($this->data);
    }
}
