<?php

return [
    'gateway' => env('PAYMENT_GATEWAY', 'log'),

    'gateways' => [
        'log' => \Modules\Payments\Gateways\LogPaymentGateway::class,
        'manual' => \Modules\Payments\Gateways\ManualPaymentGateway::class,
        'moyasar' => \Modules\Payments\Gateways\MoyasarPaymentGateway::class,
    ],

    'moyasar' => [
        'secret_key' => env('MOYASAR_SECRET_KEY'),
    ],
];
