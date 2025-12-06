<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User; // <--- Tambah ini biar bisa bikin user baru
use App\Services\MidtransService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class Checkout extends Component
{
    // Form Input
    public $name;
    public $email;
    public $phone;

    public $cartItems = [];
    public $total = 0;

    public function mount()
    {
        $this->cartItems = session()->get('cart', []);
        
        if(empty($this->cartItems)) {
            return redirect()->route('home');
        }

        foreach($this->cartItems as $item) {
            $this->total += $item['price'] * $item['quantity'];
        }

        if(Auth::check()) {
            $this->name = Auth::user()->name;
            $this->email = Auth::user()->email;
            $this->phone = Auth::user()->phone; 
        }
    }

    public function processCheckout()
    {
        // 1. VALIDASI INPUT (Wajib biar gak error database)
        $this->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|numeric',
        ]);

        DB::beginTransaction();
        try {
            // 2. LOGIC USER (ANTI ERROR FOREIGN KEY)
            $user = Auth::user();

            if (!$user) {
                // Kalau Guest, cari user berdasarkan email inputan
                // Kalau gak ada, buatkan user baru
                $user = User::firstOrCreate(
                    ['email' => $this->email], 
                    [
                        'name' => $this->name,
                        'phone' => $this->phone,
                        'password' => bcrypt('password'), // Password default
                        'role' => 'customer' 
                    ]
                );
            }

            // 3. SIMPAN ORDER
            $order = Order::create([
                'user_id' => $user->id, // <--- PASTI AMAN, KARENA USER SUDAH ADA
                'order_number' => 'INV-' . time() . rand(100,999),
                'total_price' => $this->total,
                'status' => 'pending',
            ]);

            // 4. SIMPAN ITEM
            foreach($this->cartItems as $id => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            // 5. MIDTRANS
            $midtrans = new MidtransService();
            $snapToken = $midtrans->getSnapToken($order);

            // Simpan token
            $order->snap_token = $snapToken;
            $order->save();

            DB::commit();

            // 6. KOSONGKAN KERANJANG
            session()->forget('cart');

            // 7. KIRIM SINYAL KE FRONTEND (POPUP)
            $this->dispatch('trigger-payment', token: $snapToken, orderId: $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            // Tampilkan error di layar biar ketahuan kalau ada salah
            dd("ERROR TERTANGKAP: " . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.checkout');
    }
}