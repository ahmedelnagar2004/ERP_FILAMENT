<?php

namespace Modules\Core\Support\Otp;

use Modules\Core\Support\Otp\Contracts\SmsChannel;
use InvalidArgumentException;

class OtpManager
{
    public function driver(?string $name = null): SmsChannel
    {
        $name ??= config('otp.driver', 'log');

        $class = config("otp.channels.{$name}.driver");

        if (! $class) {
            throw new InvalidArgumentException("OTP driver [{$name}] is not configured.");
        }

        return app($class);
    }
}
