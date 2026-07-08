<?php

namespace Modules\Pages\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\Support\Concerns\LogsSystemActivity;
use Modules\Pages\Enums\PageEnum;
use Spatie\Translatable\HasTranslations;

class Page extends Model
{
    use HasTranslations, LogsSystemActivity;

    public array $translatable = ['title', 'content'];

    protected $fillable = [
        'key',
        'title',
        'content',
        'is_active',
    ];

    protected $casts = [
        'key' => PageEnum::class,
        'is_active' => 'boolean',
    ];
}
