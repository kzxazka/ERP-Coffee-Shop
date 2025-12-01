<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Order;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use App\Services\StockService;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class OrderIndex extends Component
{
    use WithPagination;

    // Fungsi Proteksi: Cuma Admin yang boleh buka halaman ini
    public function mount()
    {
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
    }

    // Fungsi Update Status (Diklik dari tombol di tabel nanti)
    public function updateStatus($orderId, $status)
    {
        $order = Order::find($orderId);
        
        if ($order) {
            // Cek status lama. Jangan potong stok dua kali kalau statusnya udah paid sebelumnya.
            $oldStatus = $order->status;

            $order->update(['status' => $status]);

            // Kalau admin ubah jadi 'paid' atau 'processing' DARI status pending
            if (($status == 'paid' || $status == 'processing') && $oldStatus == 'pending') {
                StockService::deductStock($order);
                session()->flash('success', "Order #{$order->order_number} lunas & stok terpotong otomatis!");
            } else {
                session()->flash('success', "Order #{$order->order_number} status changed to {$status}");
            }
        }
    }

    public function render()
    {
        // Ambil data order, urutkan dari yang terbaru
        $orders = Order::with('user')->latest()->paginate(10);

        return view('livewire.admin.order-index', [
            'orders' => $orders
        ]);
    }
}