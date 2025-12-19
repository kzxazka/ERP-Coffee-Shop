<?php

namespace App\Jobs;

use App\Models\Promo;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendPromoBlast implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $promo;

    /**
     * Terima data promo dari Form
     */
    public function __construct(Promo $promo)
    {
        $this->promo = $promo;
    }

    /**
     * Logic Eksekusi Pengiriman
     */
    public function handle()
    {
        Log::info("--- START JOB PROMO BLAST: " . $this->promo->title . " ---");

        // 1. Ambil semua user (bisa difilter yang punya email/hp saja)
        $users = User::all();
        
        foreach ($users as $user) {
            try {
                // ==========================
                // BAGIAN 1: KIRIM EMAIL
                // ==========================
                if ($user->email) {
                    // Pastikan setting .env MAIL_... sudah benar
                    Mail::raw($this->promo->message . "\n\nKode Voucher: " . $this->promo->voucher_code, function ($msg) use ($user) {
                        $msg->to($user->email)
                            ->subject("Promo Sore Coffee: " . $this->promo->title);
                    });
                    Log::info("✅ Email terkirim ke: " . $user->email);
                }

                // ==========================
                // BAGIAN 2: KIRIM WA (FONNTE)
                // ==========================
                if ($user->phone_number) {
                    // Format nomor HP: Ubah 08xx jadi 628xx
                    $target = $user->phone_number;
                    if (substr($target, 0, 1) == '0') {
                        $target = '62' . substr($target, 1);
                    }

                    // Request ke API Fonnte
                    $response = Http::withHeaders([
                        'Authorization' => config('services.fonnte.token'), // <--- GANTI TOKEN INI !!!
                    ])->post('https://api.fonnte.com/send', [
                        'target' => $target,
                        'message' => "Halo Kak {$user->name}!\n\n" . $this->promo->message . "\n\nKode Voucher: *" . $this->promo->voucher_code . "*\n\nYuk ke Sore Coffee sekarang!",
                        'countryCode' => '62', 
                    ]);

                    if ($response->successful()) {
                        Log::info("✅ WA terkirim ke: " . $target);
                    } else {
                        Log::error("❌ Gagal kirim WA ke $target. Response: " . $response->body());
                    }
                }

            } catch (\Exception $e) {
                // Tangkap error per user supaya loop tidak berhenti
                Log::error("⚠️ Gagal kirim ke user " . $user->name . ": " . $e->getMessage());
            }
        }

        // Update status promo jadi 'sent'
        $this->promo->update(['status' => 'sent']);
        Log::info("--- FINISH JOB PROMO BLAST ---");
    }
}