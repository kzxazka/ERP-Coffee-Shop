<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category; // <--- JANGAN LUPA IMPORT INI

class ProductList extends Component
{
    // 1. Variabel buat nyimpen kategori yang lagi dipilih (State)
    // Default null artinya "Tampilkan Semua"
    public $selectedCategory = null;

    // 2. Fungsi yang dipanggil pas tombol kategori diklik
    public function filterCategory($categoryId)
    {
        $this->selectedCategory = $categoryId;
    }

    public function render()
    {
        // 3. Logic Query Database
        // Mulai query produk...
        $query = Product::query()->where('is_active', true);

        // Kalau ada kategori yang dipilih, filter datanya
        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        // Eksekusi ambil data
        $products = $query->get();

        // 4. Kirim semua data ke View
        return view('livewire.product-list', [
            'products' => $products,
            'categories' => Category::all(), // Kirim daftar kategori buat tombol
            'selectedCategory' => $this->selectedCategory // <--- INI OBAT ERRORNYA
        ]);
    }
}