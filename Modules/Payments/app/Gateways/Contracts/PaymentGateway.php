<?php

namespace Modules\Payments\Gateways\Contracts;

use Modules\Payments\Models\Payment;

interface PaymentGateway
{
    /**
     * Charge the given payment and return the gateway's transaction id.
     *
     * @param  array<string, mixed>  $options  Gateway-specific data (e.g. a card source token).
     */
    public function charge(Payment $payment, array $options = []): string;
}
