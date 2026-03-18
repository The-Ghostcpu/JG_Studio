<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class StripeClient
{
    public function createPaymentIntent(array $payload): array
    {
        $response = $this->request()->asForm()->post(
            $this->baseUrl() . '/v1/payment_intents',
            $payload
        );

        $this->ensureSuccess($response, 'create payment intent');

        return $response->json();
    }

    public function retrievePaymentIntent(string $paymentIntentId): array
    {
        $response = $this->request()->get(
            $this->baseUrl() . "/v1/payment_intents/{$paymentIntentId}",
            ['expand[]' => 'latest_charge']
        );

        $this->ensureSuccess($response, 'retrieve payment intent');

        return $response->json();
    }

    private function request()
    {
        return Http::withToken(config('services.stripe.secret_key'))
            ->connectTimeout(2)
            ->timeout(8)
            ->acceptJson();
    }

    private function baseUrl(): string
    {
        return 'https://api.stripe.com';
    }

    private function ensureSuccess(Response $response, string $action): void
    {
        if ($response->successful()) {
            return;
        }

        $message = $response->json('error.message') ?? $response->body();
        throw new \RuntimeException("Stripe {$action} failed: {$message}");
    }
}
