<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\SendOtpMail; // <--- Import Mail Kita
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail; // <--- Import Facade Mail
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Carbon\Carbon; // <--- Import Carbon buat waktu

class RegisteredUserController extends Controller
{
    /**
     * Tampilkan form daftar.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Proses Daftar & Kirim OTP
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'max:15'], 
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 1. Generate OTP
        $otp = rand(100000, 999999);

        // 2. Simpan User (Belum Login)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'customer',
            'otp_code' => $otp, // Simpan OTP
            'otp_expires_at' => Carbon::now()->addMinutes(10), // Berlaku 10 menit
        ]);

        // 3. Kirim Email
        try {
            Mail::to($user->email)->send(new SendOtpMail($otp));
        } catch (\Exception $e) {
            // Kalau email gagal, gapapa lanjut dulu (nanti bisa resend)
        }

        // 4. Redirect ke Halaman Verifikasi (Bukan Login)
        // Kita bawa email-nya via session biar user gak perlu ketik ulang
        return redirect()->route('otp.verify')->with('email', $user->email);
    }

    /**
     * Tampilkan Halaman Input OTP
     */
    public function showVerifyForm()
    {
        return view('auth.verify-otp');
    }

    /**
     * Proses Cek Kode OTP
     */
    public function verifyOtp(Request $request)
    {
        // 1. Cek Data yang Dikirimin Form
        // Kalau email kosong di sini, berarti masalah di Input Form Blade
        if (!$request->email || !$request->otp) {
            dd("STOP! Data Email atau OTP Kosong.", $request->all());
        }

        // 2. Cari User
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            dd("STOP! User dengan email ini GAK KETEMU di Database.", $request->email);
        }

        // 3. Cek Kode OTP di Database vs Inputan
        // Kita intip isi database dan inputan user
        if ($user->otp_code != $request->otp) {
            dd([
                'STATUS' => 'STOP! Kode OTP Salah.',
                'Inputan Kamu' => $request->otp,
                'Yang Ada di Database' => $user->otp_code,
                'Email User' => $user->email
            ]);
        }

        // 4. Cek Kadaluarsa
        if (\Carbon\Carbon::now()->greaterThan($user->otp_expires_at)) {
            dd("STOP! Kode OTP Sudah Kadaluarsa.");
        }

        // 5. Update Database
        $user->update([
            'otp_code' => null,
            'otp_expires_at' => null,
            'email_verified_at' => now(),
        ]);

        // 6. Login
        Auth::login($user);
        
        return redirect()->route('home');
    }

    public function resendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }

        // 1. Generate OTP Baru
        $newOtp = rand(100000, 999999);

        // 2. Update Database (Reset timer jadi 10 menit lagi)
        $user->update([
            'otp_code' => $newOtp,
            'otp_expires_at' => Carbon::now()->addMinutes(10),
        ]);

        // 3. Kirim Email Lagi
        try {
            Mail::to($user->email)->send(new SendOtpMail($newOtp));
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Gagal kirim email: ' . $e->getMessage()]);
        }

        // 4. Balik ke halaman tadi dengan pesan sukses
        return back()->with('status', 'Kode OTP baru berhasil dikirim ulang! Cek email kamu.');
    }
}