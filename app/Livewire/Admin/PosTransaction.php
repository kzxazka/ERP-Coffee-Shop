<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class PosTransaction extends Component
{
    public $cart = [];
    public $search = '';
    public $customerName = 'Walk-in Customer'; // Default nama tamu
    public $paymentMethod = 'cash'; // cash, qris_manual, transfer
    public $paidAmount = 0; // Uang yang diterima
    public $changeAmount = 0; // Kembalian

    // Menambah Item ke Keranjang
    public function addToCart($productId)
    {
        $product = Product::find($productId);
        
        if (isset($this->cart[$productId])) {
            $this->cart[$productId]['quantity']++;
        } else {
            $this->cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
            ];
        }
        $this->calculateChange(); // Recalculate kembalian
    }

    public function removeFromCart($productId)
    {
        unset($this->cart[$productId]);
        $this->calculateChange();
    }

    public function updateQuantity($productId, $qty)
    {
        if ($qty > 0) {
            $this->cart[$productId]['quantity'] = $qty;
        } else {
            unset($this->cart[$productId]);
        }
        $this->calculateChange();
    }

    // Hitung Kembalian Otomatis
    public function updatedPaidAmount()
    {
        $this->calculateChange();
    }

    public function calculateChange()
    {
        $total = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $this->cart));
        
        if ($this->paidAmount >= $total) {
            $this->changeAmount = $this->paidAmount - $total;
        } else {
            $this->changeAmount = 0;
        }
    }

    public function submitOrder()
    {
        if (empty($this->cart)) {
            session()->flash('error', 'Keranjang masih kosong!');
            return;
        }

        $total = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $this->cart));

        if ($this->paymentMethod == 'cash' && $this->paidAmount < $total) {
            session()->flash('error', 'Uang pembayaran kurang!');
            return;
        }

        DB::transaction(function () use ($total) {
            // 1. Cari/Buat User Tamu Default
            $user = User::firstOrCreate(
                ['email' => 'walkin@sore.com'],
                ['name' => 'Walk-in Customer', 'password' => bcrypt('password'), 'role' => 'customer']
            );

            // 2. Buat Order (Langsung Paid/Processing)
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'POS-' . time(), // Kode POS beda dikit biar tau
                'total_price' => $total,
                'status' => 'processing', // Langsung diproses karena udah bayar di kasir
            ]);

            // 3. Masukkan Item
            foreach ($this->cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            // 4. Potong Stok Otomatis
            StockService::deductStock($order);
        });

        // Reset Kasir
        $this->cart = [];
        $this->paidAmount = 0;
        $this->changeAmount = 0;
        
        session()->flash('success', 'Transaksi Berhasil! Stok terpotong.');
    }

    public function render()
    {
        $products = Product::where('is_active', true)
            ->where('name', 'like', '%' . $this->search . '%')
            ->get();

        $grandTotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $this->cart));

        return view('livewire.admin.pos-transaction', [
            'products' => $products,
            'grandTotal' => $grandTotal
        ]);
    }
}