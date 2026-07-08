<?php

namespace Modules\Admins\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Modules\Admins\Database\Factories\AdminFactory;
use Modules\Core\Support\Concerns\HasDeviceTokens;
use Modules\Core\Support\Concerns\HasOtpCodes;
use Modules\Core\Support\Concerns\LogsSystemActivity;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<AdminFactory> */
    use HasDeviceTokens, HasFactory, HasOtpCodes, HasRoles, LogsSystemActivity, Notifiable;

    protected string $guard_name = 'admin';

    protected $fillable = [
        'name',
        'email',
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
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function notifications()
    {
        return $this->morphMany(\Modules\AdminNotifications\Models\AdminNotification::class, 'notifiable')->latest();
    }

    protected static function newFactory(): Factory
    {
        return AdminFactory::new();
    }
}
