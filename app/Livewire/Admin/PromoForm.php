<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Promo;
use App\Jobs\SendPromoBlast; 
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class PromoForm extends Component
{
    public $title;
    public $message;
    public $voucher_code;

    public function sendPromo()
    {
        // --- PERBAIKAN DI SINI ---
        // Hapus " . $id" karena ini bikin baru, belum ada ID-nya.
        // Cukup teks string saja buat ngetes kabel.
        
        // 1. Validasi Input
        $this->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'voucher_code' => 'nullable|string|max:20',
        ]);

        // 2. Simpan ke Database (Status: Sending)
        $promo = Promo::create([
            'title' => $this->title,
            'message' => $this->message,
            'voucher_code' => $this->voucher_code,
            'target_audience' => 'all', 
            'status' => 'sending',
        ]);

        // 3. PANGGIL ROBOT PENGIRIM (Job Queue)
        SendPromoBlast::dispatch($promo);

        // 4. Reset & Notif
        $this->reset();
        session()->flash('success', 'Promo berhasil dibuat! Sistem sedang mengirim pesan ke seluruh pelanggan.');
    }

    public function render()
    {
        return view('livewire.admin.promo-form');
    }
}