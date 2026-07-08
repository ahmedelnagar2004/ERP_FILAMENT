<?php

namespace Modules\Users\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Modules\Core\Support\Concerns\HasDeviceTokens;
use Modules\Core\Support\Concerns\HasOtpCodes;
use Modules\Core\Support\Concerns\LogsSystemActivity;
use Modules\Users\Database\Factories\UserFactory;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements HasMedia
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasDeviceTokens, HasFactory, HasOtpCodes, HasRoles, InteractsWithMedia, LogsSystemActivity, Notifiable;

    protected string $guard_name = 'sanctum';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('avatar')->singleFile();
    }

    public function notifications()
    {
        return $this->morphMany(\Modules\UserNotifications\Models\UserNotification::class, 'notifiable')->latest();
    }

    protected static function newFactory(): Factory
    {
        return UserFactory::new();
    }
}
