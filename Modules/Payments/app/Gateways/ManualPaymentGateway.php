<?php

namespace Modules\Payments\Gateways;

use Illuminate\Support\Str;
use Modules\Payments\Gateways\Contracts\PaymentGateway;
use Modules\Payments\Models\Payment;

class ManualPaymentGateway implements PaymentGateway
{
    public function charge(Payment $payment, array $options = []): string
    {
        return 'manual_'.Str::uuid();
    }
}
