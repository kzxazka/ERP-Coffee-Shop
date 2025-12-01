<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MidtransService
{
    protected $serverKey;
    protected $isProduction;
    protected $isSanitized;
    protected $is3ds;

    public function __construct()
    {
        $this->serverKey = config('services.midtrans.server_key');
        $this->isProduction = config('services.midtrans.is_production');
        $this->isSanitized = true;
        $this->is3ds = true;
    }

    public function getSnapToken($order)
    {
        // 1. Tentukan URL API (Sandbox vs Production)
        $baseUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        // 2. Siapkan Data (Sama kayak sebelumnya)
        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->total_price,
            ],
            'customer_details' => [
                'first_name' => $order->user->name,
                'email' => $order->user->email,
                'phone' => $order->user->phone,
            ],
            'credit_card' => [
                'secure' => true
            ]
        ];

        // 3. TEMBAK LANGSUNG PAKE LARAVEL HTTP (Bypass Library Midtrans)
        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])
                ->withoutVerifying() // <--- INI KUNCI BIAR WINDOWS GAK REWEL SSL
                ->post($baseUrl, $params);

            // Cek jika request gagal
            if ($response->failed()) {
                dd([
                    'STATUS' => 'REQUEST DITOLAK MIDTRANS',
                    'RESPONSE BODY' => $response->json(),
                    'SERVER KEY' => $this->serverKey
                ]);
            }

            // Ambil token dari response JSON
            $result = $response->json();
            return $result['token'];

        } catch (\Exception $e) {
            dd([
                'STATUS' => 'KONEKSI GAGAL TOTAL',
                'ERROR' => $e->getMessage()
            ]);
        }
    }
}