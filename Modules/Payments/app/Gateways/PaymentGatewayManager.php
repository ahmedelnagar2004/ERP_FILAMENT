<?php

namespace Modules\Payments\Gateways;

use InvalidArgumentException;
use Modules\Payments\Gateways\Contracts\PaymentGateway;

class PaymentGatewayManager
{
    public function driver(?string $name = null): PaymentGateway
    {
        $name ??= config('payments.gateway', 'log');

        $class = config("payments.gateways.{$name}");

        if (! $class) {
            throw new InvalidArgumentException("Payment gateway [{$name}] is not configured.");
        }

        return app($class);
    }
}
