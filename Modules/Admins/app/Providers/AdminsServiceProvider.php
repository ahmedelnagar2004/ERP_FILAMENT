<?php

namespace Modules\Admins\Providers;

use Nwidart\Modules\Support\ModuleServiceProvider;
use Illuminate\Console\Scheduling\Schedule;
use Modules\Admins\Repositories\AdminRepositoryInterface;
use Modules\Admins\Repositories\EloquentAdminRepository;

class AdminsServiceProvider extends ModuleServiceProvider
{
    /**
     * The name of the module.
     */
    protected string $name = 'Admins';

    /**
     * The lowercase version of the module name.
     */
    protected string $nameLower = 'admins';

    public function register(): void
    {
        parent::register();

        $this->app->bind(AdminRepositoryInterface::class, EloquentAdminRepository::class);
    }

    /**
     * Command classes to register.
     *
     * @var string[]
     */
    // protected array $commands = [];

    /**
     * Provider classes to register.
     *
     * @var string[]
     */
    protected array $providers = [
        EventServiceProvider::class,
        RouteServiceProvider::class,
    ];

    /**
     * Define module schedules.
     * 
     * @param $schedule
     */
    // protected function configureSchedules(Schedule $schedule): void
    // {
    //     $schedule->command('inspire')->hourly();
    // }
}
