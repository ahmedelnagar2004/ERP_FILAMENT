<?php

namespace Modules\ActivityLogs\Listeners;

use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

class LogAuthenticationActivity
{
    public function handleLogin(Login $event): void
    {
        activity('auth')
            ->causedBy($event->user)
            ->withProperties(['guard' => $event->guard])
            ->log('logged in');
    }

    public function handleLogout(Logout $event): void
    {
        if (! $event->user) {
            return;
        }

        activity('auth')
            ->causedBy($event->user)
            ->withProperties(['guard' => $event->guard])
            ->log('logged out');
    }

    public function handleFailed(Failed $event): void
    {
        activity('auth')
            ->withProperties([
                'guard' => $event->guard,
                'email' => $event->credentials['email'] ?? null,
            ])
            ->log('login failed');
    }
}
