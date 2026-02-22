<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class PayPalClient
{
    public function createOrder(array $payload): array
    {
        $response = $this->request()->post($this->baseUrl() . '/v2/checkout/orders', $payload);

        $this->ensureSuccess($response, 'create order');

        return $response->json();
    }

    public function captureOrder(string $orderId): array
    {
        $response = $this->request()->post($this->baseUrl() . "/v2/checkout/orders/{$orderId}/capture");

        $this->ensureSuccess($response, 'capture order');

        return $response->json();
    }

    private function request()
    {
        $token = $this->getAccessToken();

        return Http::withToken($token)
            ->acceptJson()
            ->asJson();
    }

    private function getAccessToken(): string
    {
        $response = Http::withBasicAuth(
            config('services.paypal.client_id'),
            config('services.paypal.secret')
        )
            ->asForm()
            ->post($this->baseUrl() . '/v1/oauth2/token', [
                'grant_type' => 'client_credentials',
            ]);

        $this->ensureSuccess($response, 'get access token');

        return $response->json('access_token');
    }

    private function baseUrl(): string
    {
        return rtrim(config('services.paypal.base_url'), '/');
    }

    private function ensureSuccess(Response $response, string $action): void
    {
        if ($response->successful()) {
            return;
        }

        $message = $response->json('message') ?? $response->body();
        throw new \RuntimeException("PayPal {$action} failed: {$message}");
    }
}
