<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    public static function send($target, $message)
    {
        // Ambil settingan dari .env
        $mode = env('WHATSAPP_DRIVER', 'log'); 
        $token = env('FONNTE_TOKEN');

        // --- MODE 1: SIMULASI (LOG) ---
        if ($mode == 'log') {
            Log::info("[SIMULASI WA] Ke: $target | Pesan: $message");
            return true;
        }

        // --- MODE 2: KIRIM BENERAN (FONNTE) ---
        if ($mode == 'fonnte') {
            try {
                $response = Http::withHeaders([
                    'Authorization' => $token,
                ])
                ->withoutVerifying()
                ->post('https://api.fonnte.com/send', [
                    'target' => $target,
                    'message' => $message,
                ]);

                // Cek respon Fonnte
                if ($response->successful()) {
                    return true;
                } else {
                    Log::error("Fonnte Error: " . $response->body());
                    return false;
                }
            } catch (\Exception $e) {
                Log::error("Gagal konek Fonnte: " . $e->getMessage());
                return false;
            }
        }
    }
}