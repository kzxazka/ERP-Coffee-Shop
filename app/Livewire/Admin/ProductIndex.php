<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Product;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class ProductIndex extends Component
{
    use WithPagination;

    public function delete($id)
    {
        try {
            $product = Product::findOrFail($id);
            $product->delete();
            
            session()->flash('success', 'Produk berhasil dihapus.');
            
        } catch (\Illuminate\Database\QueryException $e) {
            // Cek error code 23000 (Integrity constraint violation)
            if ($e->getCode() == "23000") {
                session()->flash('error', 'Gagal menghapus! Produk ini sudah ada di riwayat transaksi. Silakan non-aktifkan saja statusnya.');
            } else {
                session()->flash('error', 'Terjadi kesalahan sistem.');
            }
        }
    }

    public function render()
    {
        return view('livewire.admin.product-index', [
            'products' => Product::with('category')->latest()->paginate(10)
        ]);
    }
}