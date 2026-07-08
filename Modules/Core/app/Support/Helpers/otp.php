<?php

use Modules\Core\Models\OtpCode;
use Modules\Core\Support\Otp\OtpService;
use Illuminate\Database\Eloquent\Model;

if (! function_exists('send_otp')) {
    function send_otp(Model $otpable, string $to, ?string $channel = null): OtpCode
    {
        return app(OtpService::class)->send($otpable, $to, $channel);
    }
}

if (! function_exists('verify_otp')) {
    function verify_otp(Model $otpable, string $code): bool
    {
        return app(OtpService::class)->verify($otpable, $code);
    }
}
