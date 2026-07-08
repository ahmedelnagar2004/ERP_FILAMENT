<?php

namespace Modules\Core\Support\Otp\Contracts;

interface SmsChannel
{
    public function send(string $to, string $message): bool;
}
