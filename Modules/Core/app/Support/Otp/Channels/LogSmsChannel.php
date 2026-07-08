<?php

namespace Modules\Core\Support\Otp\Channels;

use Modules\Core\Support\Otp\Contracts\SmsChannel;
use Illuminate\Support\Facades\Log;

class LogSmsChannel implements SmsChannel
{
    public function send(string $to, string $message): bool
    {
        Log::info("[otp:log-driver] to={$to} message={$message}");

        return true;
    }
}
