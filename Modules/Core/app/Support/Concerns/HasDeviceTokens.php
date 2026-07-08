<?php

namespace Modules\Core\Support\Concerns;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Core\Models\DeviceToken;

trait HasDeviceTokens
{
    public function deviceTokens(): MorphMany
    {
        return $this->morphMany(DeviceToken::class, 'tokenable');
    }

    public function routeNotificationForFcm(): array
    {
        return $this->deviceTokens()->pluck('token')->all();
    }
}
