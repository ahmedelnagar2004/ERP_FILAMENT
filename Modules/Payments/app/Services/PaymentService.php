<?php

namespace Modules\Payments\Services;

use Illuminate\Database\Eloquent\Model;
use Modules\Payments\Gateways\PaymentGatewayManager;
use Modules\Payments\Models\Payment;
use Modules\Payments\Repositories\PaymentRepositoryInterface;
use Throwable;

class PaymentService
{
    public function __construct(
        protected PaymentRepositoryInterface $payments,
        protected PaymentGatewayManager $gateways,
    ) {}

    public function charge(Model $payable, int $amount, string $currency = 'SAR', ?string $gateway = null, array $options = []): Payment
    {
        $gateway ??= config('payments.gateway', 'log');

        /** @var Payment $payment */
        $payment = $this->payments->create([
            'payable_type' => $payable->getMorphClass(),
            'payable_id' => $payable->getKey(),
            'gateway' => $gateway,
            'amount' => $amount,
            'currency' => $currency,
        ]);

        try {
            $transactionId = $this->gateways->driver($gateway)->charge($payment, $options);

            $this->payments->update($payment, [
                'status' => 'paid',
                'transaction_id' => $transactionId,
            ]);
        } catch (Throwable $e) {
            $this->payments->update($payment, ['status' => 'failed']);

            throw $e;
        }

        return $payment->refresh();
    }
}
