<?php

namespace Modules\Core\Support\Otp;

use Modules\Core\Models\OtpCode;
use Illuminate\Database\Eloquent\Model;

class OtpService
{
    public function __construct(protected OtpManager $manager) {}

    public function generate(Model $otpable, ?string $channel = null): OtpCode
    {
        $channel ??= config('otp.driver', 'log');

        return $otpable->otpCodes()->create([
            'code' => $this->newCode(),
            'channel' => $channel,
            'expires_at' => now()->addMinutes((int) config('otp.expires_in_minutes', 5)),
        ]);
    }

    /**
     * Outside production a fixed code is used so testers never need a real
     * SMS; switching APP_ENV=production enables the random code.
     */
    protected function newCode(): string
    {
        if (! app()->isProduction()) {
            return (string) config('otp.fake_code', '123456');
        }

        $length = (int) config('otp.length', 6);

        return str_pad((string) random_int(0, 10 ** $length - 1), $length, '0', STR_PAD_LEFT);
    }

    public function send(Model $otpable, string $to, ?string $channel = null): OtpCode
    {
        $otp = $this->generate($otpable, $channel);

        $message = __(config('otp.message'), [
            'code' => $otp->code,
            'minutes' => config('otp.expires_in_minutes', 5),
        ]);

        $this->manager->driver($otp->channel)->send($to, $message);

        return $otp;
    }

    public function verify(Model $otpable, string $code): bool
    {
        $otp = $otpable->otpCodes()
            ->where('code', $code)
            ->whereNull('consumed_at')
            ->latest()
            ->first();

        if (! $otp || $otp->isExpired()) {
            return false;
        }

        $otp->update(['consumed_at' => now()]);

        return true;
    }
    public function resend(Model $otpable, string $to, ?string $channel = null): OtpCode
    {
        return $this->send($otpable, $to, $channel);
    }
}
