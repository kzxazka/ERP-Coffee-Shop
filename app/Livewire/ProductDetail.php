<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use Livewire\Attributes\Layout;

class ProductDetail extends Component
{
    public $product;
    public $quantity = 1;

    // Menangkap data dari URL
    public function mount($slug)
    {
        // Cari produk berdasarkan slug, kalau gak ketemu tampilkan 404
        $this->product = Product::where('slug', $slug)->firstOrFail();
    }

    public function incrementQuantity()
    {
        $this->quantity++;
    }

    public function decrementQuantity()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }
    
    public function addToCart()
    {
        // 1. Ambil keranjang lama dari session (kalau kosong, bikin array baru)
        $cart = session()->get('cart', []);

        // 2. Cek apakah produk ini udah ada di keranjang?
        if(isset($cart[$this->product->id])) {
            // Kalau udah ada, tambahin jumlahnya aja
            $cart[$this->product->id]['quantity'] += $this->quantity;
        } else {
            // Kalau belum, masukin data baru
            $cart[$this->product->id] = [
                'name' => $this->product->name,
                'price' => $this->product->price,
                'quantity' => $this->quantity,
                'image' => $this->product->image, // Nanti kepake pas udah ada upload
                'slug' => $this->product->slug
            ];
        }

        // 3. Simpan balik ke session
        session()->put('cart', $cart);

        // 4. Kasih notif & Redirect ke halaman Cart
        return redirect()->route('cart')->with('success', 'Produk berhasil masuk keranjang!');
        // (Kita pake redirect nanti setelah bikin rutenya)
        
        // Sementara kita dd dulu buat ngecek datanya masuk gak
        dd(session()->get('cart'));
    }

    public function render()
    {
        return view('livewire.product-detail');
    }
}