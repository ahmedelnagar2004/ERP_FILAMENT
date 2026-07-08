<?php

namespace Modules\Users\Services;

use Illuminate\Support\Facades\Hash;
use Modules\Core\Support\Otp\OtpService;
use Modules\Users\Models\User;
use Modules\Users\Repositories\UserRepositoryInterface;

class AuthService
{
    public function __construct(
        protected UserRepositoryInterface $users,
        protected OtpService $otp,
    ) {}

    public function register(array $attributes): User
    {
        $attributes['password'] = Hash::make($attributes['password']);

        /** @var User $user */
        $user = $this->users->create($attributes);

        if ($user->phone) {
            $this->otp->send($user, $user->phone);
        }

        return $user;
    }

    public function attempt(string $email, string $password): ?User
    {
        $user = $this->users->findByEmail($email);

        if (! $user || ! Hash::check($password, $user->password)) {
            return null;
        }

        return $user;
    }

    public function verifyPhone(User $user, string $code): bool
    {
        if (! $this->otp->verify($user, $code)) {
            return false;
        }

        $user->forceFill(['phone_verified_at' => now()])->save();

        return true;
    }
}
