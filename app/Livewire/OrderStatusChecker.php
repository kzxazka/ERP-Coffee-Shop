<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class OrderStatusChecker extends Component
{
    public $orderId;
    public $currentStatus;

    public function mount()
    {
        // Cari order terakhir yang masih aktif (belum completed/cancelled)
        // Kita cari berdasarkan User Login ATAU Session Guest
        $user = Auth::user();
        
        if ($user) {
            $order = Order::where('user_id', $user->id)->latest()->first();
        } else {
            // Kalau guest, logicnya agak tricky, biasanya kita simpan order_id di session pas checkout
            // Tapi untuk sekarang kita skip guest dulu, fokus ke user login/register
            return;
        }

        if ($order) {
            $this->orderId = $order->id;
            $this->currentStatus = $order->status;
        }
    }

    // Fungsi ini jalan tiap 5 detik (Polling)
    public function checkStatus()
    {
        if (!$this->orderId) return;

        $order = Order::find($this->orderId);
        
        // Cek apakah status berubah?
        if ($order && $order->status !== $this->currentStatus) {
            
            $newStatus = $order->status;
            $this->currentStatus = $newStatus; // Update status di memory

            // Kirim Sinyal ke Frontend buat munculin Popup
            $this->dispatch('status-updated', status: $newStatus);
        }
    }

    public function render()
    {
        return view('livewire.order-status-checker');
    }
}