<?php

namespace Modules\ActivityLogs\Providers;

use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\ActivityLogs\Listeners\LogAuthenticationActivity;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array<string, array<int, string>>
     */
    protected $listen = [
        Login::class => [
            [LogAuthenticationActivity::class, 'handleLogin'],
        ],
        Logout::class => [
            [LogAuthenticationActivity::class, 'handleLogout'],
        ],
        Failed::class => [
            [LogAuthenticationActivity::class, 'handleFailed'],
        ],
    ];

    /**
     * Indicates if events should be discovered.
     *
     * @var bool
     */
    protected static $shouldDiscoverEvents = false;

    /**
     * Configure the proper event listeners for email verification.
     */
    protected function configureEmailVerification(): void {}
}
