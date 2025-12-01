<?php

namespace App\Livewire;

use Livewire\Component;

class Cart extends Component
{
    public $cartItems = [];
    public $total = 0;

    public function mount()
    {
        // Ambil data dari session pas halaman dibuka
        $this->cartItems = session()->get('cart', []);
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $this->total = 0;
        foreach($this->cartItems as $item) {
            $this->total += $item['price'] * $item['quantity'];
        }
    }

    public function removeItem($id)
    {
        $cart = session()->get('cart');
        
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        // Update tampilan
        $this->cartItems = $cart;
        $this->calculateTotal();
    }

    public function render()
    {
        return view('livewire.cart');
    }
}