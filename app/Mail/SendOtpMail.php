<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope; // Hapus jika error di Laravel lama, sesuaikan
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;

class SendOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $code; // Variabel buat nampung kode

    public function __construct($code)
    {
        $this->code = $code;
    }

    public function build()
    {
        return $this->subject('Kode OTP Verifikasi Sore Coffee')
                    ->view('emails.otp'); // Kita akan buat view ini
    }
}