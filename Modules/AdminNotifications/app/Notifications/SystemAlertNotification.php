<?php

namespace Modules\AdminNotifications\Notifications;

use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FcmNotification;
use Modules\Core\Notifications\Channels\BilingualDatabaseChannel;
use Modules\Core\Notifications\Channels\FcmChannel;
use Modules\Core\Support\Concerns\HasBilingualContent;

class SystemAlertNotification extends Notification
{
    use HasBilingualContent, Queueable;

    /**
     * $title / $body: plain string, or ['ar' => '...', 'en' => '...'].
     */
    public function __construct(
        protected string|array $title,
        protected string|array $body,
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
            // Snapshot in Filament's format so the panel bell can render it.
            'data' => FilamentNotification::make()
                ->title($this->translated($this->title))
                ->body($this->translated($this->body))
                ->getDatabaseMessage(),
        ];
    }

    public function toFcm(object $notifiable): CloudMessage
    {
        return CloudMessage::new()->withNotification(FcmNotification::create(
            $this->translated($this->title),
            $this->translated($this->body),
        ));
    }
}
