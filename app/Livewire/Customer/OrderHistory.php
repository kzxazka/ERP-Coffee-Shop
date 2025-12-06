<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.app')]
class OrderHistory extends Component
{
    public function render()
    {
        // Ambil order milik user yang login
        $orders = Order::where('user_id', Auth::id())
                    ->with('orderItems.product') // Load item & produknya
                    ->latest()
                    ->get();

        return view('livewire.customer.order-history', [
            'orders' => $orders
        ]);
    }
}