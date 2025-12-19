<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    public static function send($target, $message)
    {
        $token = config('services.fonnte.token'); // ✅ Pake Config, bukan Env

        if (!$token) {
            Log::error('WA Error: Token Fonnte belum diset di .env');
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->post('https://api.fonnte.com/send', [
                'target' => $target,
                'message' => $message,
            ]);

            // Cek response
            if ($response->successful()) {
                return true;
            } else {
                Log::error('WA Gagal Kirim: ' . $response->body());
                return false;
            }
        } catch (\Exception $e) {
            Log::error('WA Exception: ' . $e->getMessage());
            return false;
        }
    }
}