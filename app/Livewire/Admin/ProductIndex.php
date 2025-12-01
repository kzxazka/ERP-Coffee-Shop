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
        $product = Product::find($id);
        if ($product) {
            $product->delete();
            session()->flash('success', 'Menu berhasil dihapus!');
        }
    }

    public function render()
    {
        return view('livewire.admin.product-index', [
            'products' => Product::with('category')->latest()->paginate(10)
        ]);
    }
}