<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads; // Wajib buat upload foto
use Livewire\Attributes\Layout;
use App\Models\Product;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\ProductRecipe;
use Illuminate\Support\Facades\DB;

#[Layout('components.layouts.admin')]
class ProductForm extends Component
{
    use WithFileUploads;

    public $productId; // Kalau mode edit
    
    // Data Produk
    public $name, $price, $category_id, $description;
    public $image, $newImage; // $image buat data lama, $newImage buat upload baru
    public $is_active = true;

    // Data Resep (Dynamic Input)
    public $recipeItems = []; 

    public function mount($id = null)
    {
        if ($id) {
            // MODE EDIT
            $this->productId = $id;
            $product = Product::with('recipes')->findOrFail($id);

            $this->name = $product->name;
            $this->price = $product->price;
            $this->category_id = $product->category_id;
            $this->description = $product->description;
            $this->image = $product->image; // Simpan path gambar lama
            $this->is_active = $product->is_active;

            // Load Resep Lama ke Inputan
            foreach($product->recipes as $recipe) {
                $this->recipeItems[] = [
                    'ingredient_id' => $recipe->ingredient_id,
                    'quantity' => $recipe->quantity
                ];
            }
        } else {
            // MODE CREATE: Kasih 1 baris kosong biar gak bingung
            $this->recipeItems[] = ['ingredient_id' => '', 'quantity' => ''];
        }
    }

    // Fungsi Tambah Baris Bahan
    public function addIngredient()
    {
        $this->recipeItems[] = ['ingredient_id' => '', 'quantity' => ''];
    }

    // Fungsi Hapus Baris Bahan
    public function removeIngredient($index)
    {
        unset($this->recipeItems[$index]);
        $this->recipeItems = array_values($this->recipeItems); // Re-index array
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'category_id' => 'required',
            'newImage' => 'nullable|image|max:1024', // Max 1MB
            'recipeItems.*.ingredient_id' => 'required', // Validasi array
            'recipeItems.*.quantity' => 'required|numeric|min:1',
        ]);

        DB::transaction(function () {
            // 1. Simpan / Update Produk Utama
            $data = [
                'name' => $this->name,
                'price' => $this->price,
                'category_id' => $this->category_id,
                'description' => $this->description,
                'is_active' => $this->is_active,
            ];

            // Cek ada upload gambar baru gak?
            if ($this->newImage) {
                $path = $this->newImage->store('products', 'public');
                $data['image'] = $path;
            }

            if ($this->productId) {
                $product = Product::find($this->productId);
                $product->update($data);
                // Hapus resep lama dulu biar gak duplikat, nanti diisi ulang
                $product->recipes()->delete();
            } else {
                $product = Product::create($data);
            }

            // 2. Simpan Resep (Looping)
            foreach ($this->recipeItems as $item) {
                if(!empty($item['ingredient_id']) && !empty($item['quantity'])) {
                    ProductRecipe::create([
                        'product_id' => $product->id,
                        'ingredient_id' => $item['ingredient_id'],
                        'quantity' => $item['quantity']
                    ]);
                }
            }
        });

        session()->flash('success', 'Menu berhasil disimpan!');
        return redirect()->route('admin.products'); // Nanti kita arahkan ke halaman list menu
    }

    public function render()
    {
        return view('livewire.admin.product-form', [
            'categories' => Category::all(),
            'ingredients' => Ingredient::orderBy('name')->get()
        ]);
    }
}