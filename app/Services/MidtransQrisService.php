<?php

namespace App\Services;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Models\Order;

class MidtransQrisService
{
    protected string $serverKey;
    protected bool $isProduction;

    public function __construct()
    {
        $this->serverKey = (string) Config::get('services.midtrans.server_key');
        $this->isProduction = (bool) Config::get('services.midtrans.is_production', false);
    }

    public function isConfigured(): bool
    {
        return !empty($this->serverKey);
    }

    /**
     * Create a QRIS charge via Midtrans Core API (scaffold).
     * Returns array: [provider_ref, qr_string, qr_url]
     */
    public function createCharge(Order $order, float $amount): array
    {
        if (!$this->isConfigured()) {
            throw new \RuntimeException('Midtrans server key not configured');
        }

        $baseUrl = $this->isProduction ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';
        $endpoint = $baseUrl . '/v2/charge';

        $orderId = $order->order_number . '-' . Str::random(6);

        $payload = [
            'payment_type' => 'qris',
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) round($amount),
            ],
        ];

        $auth = base64_encode($this->serverKey . ':');
        $resp = Http::withHeaders([
            'Authorization' => 'Basic ' . $auth,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->post($endpoint, $payload);

        if (!$resp->successful()) {
            throw new \RuntimeException('Midtrans charge failed: ' . $resp->body());
        }

        $data = $resp->json();

        // Try to get QR info from common fields
        $providerRef = $data['transaction_id'] ?? $data['order_id'] ?? $orderId;
        $qrString = $data['qris']['qr_string'] ?? $data['qr_string'] ?? null;
        $qrUrl = $data['actions'][0]['url'] ?? ($data['qr_url'] ?? null);

        return [
            'provider_ref' => $providerRef,
            'qr_string' => $qrString,
            'qr_url' => $qrUrl,
        ];
    }

    /**
     * Parse webhook payload and map to status string: pending|success|failed
     */
    public function mapWebhookStatus(array $payload): string
    {
        $status = $payload['transaction_status'] ?? $payload['status_code'] ?? null;
        if (in_array($status, ['settlement', 'capture', 'success', '200'])) return 'success';
        if (in_array($status, ['pending', '201'])) return 'pending';
        return 'failed';
    }
}
