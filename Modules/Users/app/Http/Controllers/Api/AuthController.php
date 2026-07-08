<?php

namespace Modules\Users\Http\Controllers\Api;

use Illuminate\Http\Request;
use Modules\Core\Http\Controllers\Api\BaseApiController;
use Modules\Users\Http\Requests\LoginRequest;
use Modules\Users\Http\Requests\RegisterRequest;
use Modules\Users\Http\Requests\VerifyOtpRequest;
use Modules\Users\Http\Resources\UserResource;
use Modules\Users\Models\User;
use Modules\Users\Services\AuthService;

class AuthController extends BaseApiController
{
    public function __construct(protected AuthService $auth) {}

    public function register(RegisterRequest $request)
    {
        $user = $this->auth->register($request->validated());

        return api_success([
            'user' => new UserResource($user),
            'token' => $user->createToken('api')->plainTextToken,
        ], __('Registered successfully.'), 201);
    }

    public function login(LoginRequest $request)
    {
        $user = $this->auth->attempt($request->string('email'), $request->string('password'));

        if (! $user) {
            return api_error(__('Invalid credentials.'), 401);
        }

        return api_success([
            'user' => new UserResource($user),
            'token' => $user->createToken('api')->plainTextToken,
        ], __('Logged in successfully.'));
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return api_success(message: __('Logged out successfully.'));
    }

    public function me(Request $request)
    {
        return api_success(new UserResource($request->user()));
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['required', 'image', 'max:2048'],
        ]);

        $request->user()->addMediaFromRequest('avatar')->toMediaCollection('avatar');

        return api_success(new UserResource($request->user()), __('Avatar updated.'));
    }

    public function verifyPhone(VerifyOtpRequest $request, User $user)
    {
        if (! $this->auth->verifyPhone($user, $request->string('code'))) {
            return api_error(__('Invalid or expired code.'), 422);
        }

        return api_success(new UserResource($user), __('Phone verified successfully.'));
    }
}
