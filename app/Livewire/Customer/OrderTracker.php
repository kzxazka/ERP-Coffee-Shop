<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use App\Models\Order;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

#[Layout('components.layouts.app')]
class OrderTracker extends Component
{
    public $orderId;

    public function mount($orderId)
    {
        $this->orderId = $orderId;
        
        // Security Check: Pastikan order ini punya user yang login
        $order = Order::findOrFail($orderId);
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
    }

    public function render()
    {
        $order = Order::with('orderItems.product')->find($this->orderId);

        return view('livewire.customer.order-tracker', [
            'order' => $order
        ]);
    }
}