<?php

return [

    // Which driver from `channels` below is used to actually deliver the OTP.
    'driver' => env('OTP_DRIVER', 'log'),

    'channels' => [
        'log' => [
            'driver' => \Modules\Core\Support\Otp\Channels\LogSmsChannel::class,
        ],
    ],

    'length' => env('OTP_LENGTH', 6),

    'expires_in_minutes' => env('OTP_EXPIRES_IN_MINUTES', 5),

    // Fixed code used whenever APP_ENV is not "production" (dev/staging/testing),
    // so testers can always verify with the same code without a real SMS.
    'fake_code' => env('OTP_FAKE_CODE', '123456'),

    'message' => 'Your verification code is :code. It expires in :minutes minutes.',
];
