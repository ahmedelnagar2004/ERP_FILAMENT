<?php

namespace Modules\AdminNotifications\Models;

use Illuminate\Notifications\DatabaseNotification;
use Spatie\Translatable\HasTranslations;

class AdminNotification extends DatabaseNotification
{
    use HasTranslations;

    protected $table = 'admin_notifications';

    public array $translatable = ['title', 'body'];

    protected $casts = [
        'title' => 'array',
        'body' => 'array',
        'data' => 'array',
        'read_at' => 'datetime',
    ];
}
