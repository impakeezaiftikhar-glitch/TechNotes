<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class SafepayService
{
    /**
     * Create a Safepay payment tracker.
     */
    public function createPaymentTracker(int $amountInPaisa, int $orderId): string
    {
        $response = Http::acceptJson()
            ->withHeaders([
                'X-SFPY-MERCHANT-SECRET' => config('safepay.secret_key'),
            ])
            ->post(
                rtrim(config('safepay.base_url'), '/') . '/order/payments/v3/',
                [
                    'merchant_api_key' => config('safepay.public_key'),
                    'intent' => 'CYBERSOURCE',
                    'mode' => 'payment',
                    'entry_mode' => 'raw',
                    'currency' => 'PKR',
                    'amount' => $amountInPaisa,
                    'metadata' => [
                        'order_id' => (string) $orderId,
                    ],
                    'include_fees' => false,
                ]
            );

        $response->throw();

        $trackerToken = $response->json('data.tracker.token');

        if (!$trackerToken) {
            throw new RuntimeException('Safepay did not return a payment tracker token.');
        }

        return $trackerToken;
    }


    /**
     * Generate a Safepay authentication token.
     */
    public function createAuthToken(): string
    {
        $response = Http::acceptJson()
            ->withHeaders([
                'X-SFPY-MERCHANT-SECRET' => config('safepay.secret_key'),
            ])
            ->post(
                rtrim(config('safepay.base_url'), '/') . '/client/passport/v1/token',
                []
            );

        $response->throw();

        $authToken = $response->json('data');

        if (!$authToken) {
            throw new RuntimeException('Safepay did not return an authentication token.');
        }

        return $authToken;
    }


    /**
     * Generate the hosted Safepay checkout URL.
     */
    public function createCheckoutUrl(
        string $trackerToken,
        string $authToken,
        string $redirectUrl,
        string $cancelUrl
    ): string {
        $checkoutUrl = rtrim(config('safepay.base_url'), '/')
            . '/checkout/pay';

        $parameters = [
            'tracker' => $trackerToken,
            'tbt' => $authToken,
            'environment' => config('safepay.environment'),
            'source' => 'hosted',
            'redirect_url' => $redirectUrl,
            'cancel_url' => $cancelUrl,
        ];

        return $checkoutUrl . '?' . http_build_query($parameters);
    }


/**
 * Fetch payment tracker status from Safepay.
 */
public function fetchPaymentTracker(string $trackerToken): array
{
    $response = Http::acceptJson()
        ->withHeaders([
            'X-SFPY-MERCHANT-SECRET' => config('safepay.secret_key'),
        ])
        ->get(
            rtrim(config('safepay.base_url'), '/') .
            '/reporter/api/v1/payments/' . urlencode($trackerToken)
        );

    $response->throw();

    return $response->json();
}



}
