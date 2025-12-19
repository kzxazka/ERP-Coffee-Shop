<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log; // Pastikan ada ini

class MidtransService
{
    protected $serverKey;
    protected $isProduction;

    public function __construct()
    {
        // Pastikan ngambil dari config, bukan env() langsung
        $this->serverKey = config('services.midtrans.server_key');
        $this->isProduction = config('services.midtrans.is_production');
    }

    public function getSnapToken($order)
    {
        // 1. Tentukan URL API
        $baseUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        // 2. Siapkan Data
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

        // 3. TEMBAK API (Versi Aman Production)
        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])
                // ->withoutVerifying() <--- BARIS INI GUA HAPUS (BAHAYA)
                ->post($baseUrl, $params);

            // Cek jika request gagal (4xx atau 5xx)
            if ($response->failed()) {
                // Catat error di storage/logs/laravel.log (Bukan di layar user)
                Log::error('MIDTRANS API ERROR', [
                    'status' => $response->status(),
                    'body' => $response->json(),
                    'order_id' => $order->order_number
                ]);

                // Lempar pesan sopan ke user
                throw new \Exception('Gagal menghubungi Midtrans. Silakan coba lagi.');
            }

            // Ambil token
            $result = $response->json();
            
            if (!isset($result['token'])) {
                 Log::error('MIDTRANS NO TOKEN', ['response' => $result]);
                 throw new \Exception('Token pembayaran tidak ditemukan.');
            }

            return $result['token'];

        } catch (\Exception $e) {
            // Catat error koneksi
            Log::error('MIDTRANS CONNECTION ERROR: ' . $e->getMessage());
            
            // Lempar pesan sopan ke Controller
            throw new \Exception('Terjadi kesalahan koneksi pembayaran.');
        }
    }
}