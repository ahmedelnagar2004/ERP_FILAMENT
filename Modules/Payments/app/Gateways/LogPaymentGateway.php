<?php

namespace Modules\Payments\Gateways;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Modules\Payments\Gateways\Contracts\PaymentGateway;
use Modules\Payments\Models\Payment;

class LogPaymentGateway implements PaymentGateway
{
    public function charge(Payment $payment, array $options = []): string
    {
        $transactionId = 'log_'.Str::uuid();

        Log::info("[payments:log-driver] charged payment #{$payment->id} amount={$payment->amount} {$payment->currency} transaction_id={$transactionId}");

        return $transactionId;
    }
}
