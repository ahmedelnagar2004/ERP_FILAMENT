<?php

namespace Modules\UserNotifications\Models;

use Illuminate\Notifications\DatabaseNotification;
use Spatie\Translatable\HasTranslations;

class UserNotification extends DatabaseNotification
{
    use HasTranslations;

    protected $table = 'user_notifications';

    public array $translatable = ['title', 'body'];

    protected $casts = [
        'title' => 'array',
        'body' => 'array',
        'data' => 'array',
        'read_at' => 'datetime',
    ];
}
