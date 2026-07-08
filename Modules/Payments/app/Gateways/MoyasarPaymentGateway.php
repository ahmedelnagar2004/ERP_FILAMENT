<?php

namespace Modules\Payments\Gateways;

use Illuminate\Support\Facades\Http;
use Modules\Payments\Gateways\Contracts\PaymentGateway;
use Modules\Payments\Models\Payment;
use RuntimeException;

class MoyasarPaymentGateway implements PaymentGateway
{
    public function charge(Payment $payment, array $options = []): string
    {
        $response = Http::withBasicAuth(config('payments.moyasar.secret_key'), '')
            ->asForm()
            ->post('https://api.moyasar.com/v1/payments', [
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'description' => $options['description'] ?? "Payment #{$payment->id}",
                'source' => $options['source'] ?? [],
                'callback_url' => $options['callback_url'] ?? config('app.url'),
            ]);

        if ($response->failed()) {
            throw new RuntimeException('Moyasar payment failed: '.$response->body());
        }

        return $response->json('id');
    }
}
