<?php

namespace Modules\Settings\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public string $site_name;

    public ?string $site_logo = null;

    public bool $maintenance_mode = false;

    public static function group(): string
    {
        return 'general';
    }
}
