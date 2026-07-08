<?php

namespace Modules\Core\Support\Concerns;

use Modules\Core\Models\OtpCode;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasOtpCodes
{
    public function otpCodes(): MorphMany
    {
        return $this->morphMany(OtpCode::class, 'otpable');
    }
}
