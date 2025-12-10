<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use App\Models\Product;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\ProductRecipe;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Log;

#[Layout('components.layouts.admin')]
class ProductForm extends Component
{
    use WithFileUploads;

    public $productId;
    
    // Data Produk
    public $name, $price, $category_id, $description;
    public $image, $newImage; 
    public $is_active = true;

    // Data Resep
    public $recipeItems = []; 

    // debugging 
    public function updatedNewImage()
    {
        // 1. Cek apakah properti terisi
        if (!$this->newImage) {
            Log::error('DEBUG UPLOAD: Method updatedNewImage jalan, tapi $this->newImage KOSONG/NULL.');
            return;
        }

        try {
            // 2. Cek apakah ada error bawaan PHP
            if ($this->newImage->getError() !== 0) {
                Log::error('DEBUG UPLOAD: Ada Error PHP. Code: ' . $this->newImage->getError());
                // Code 1 = Upload Max Filesize (php.ini)
                // Code 2 = Max File Size (HTML Form)
                return;
            }

            // 3. Log detail file yang berhasil masuk temp
            Log::info('DEBUG UPLOAD SUKSES: ', [
                'Nama File' => $this->newImage->getClientOriginalName(),
                'Ukuran (KB)' => $this->newImage->getSize() / 1024,
                'Tipe Mime' => $this->newImage->getMimeType(),
                'Path Temp' => $this->newImage->getRealPath(),
            ]);

        } catch (\Exception $e) {
            // 4. Tangkap error sistem lain
            Log::error('DEBUG UPLOAD CRASH: ' . $e->getMessage());
        }
    }

    public function mount($id = null)
    {
        // ... (Bagian mount ini biarkan seperti kode sebelumnya) ...
        if ($id) {
            $this->productId = $id;
            $product = Product::with('recipes')->findOrFail($id);
            $this->name = $product->name;
            $this->price = $product->price;
            $this->category_id = $product->category_id;
            $this->description = $product->description;
            $this->image = $product->image;
            $this->is_active = $product->is_active;

            foreach($product->recipes as $recipe) {
                $this->recipeItems[] = [
                    'ingredient_id' => $recipe->ingredient_id,
                    'quantity' => $recipe->quantity
                ];
            }
        } else {
            $this->recipeItems[] = ['ingredient_id' => '', 'quantity' => ''];
        }
    }

    public function addIngredient()
    {
        $this->recipeItems[] = ['ingredient_id' => '', 'quantity' => ''];
    }

    public function removeIngredient($index)
    {
        unset($this->recipeItems[$index]);
        $this->recipeItems = array_values($this->recipeItems);
    }

    public function save()
    {
        // 1. BERSIHKAN RESEP KOSONG DULU
        // Kita buang baris yang ingredient_id-nya kosong/null
        $this->recipeItems = array_values(array_filter($this->recipeItems, function($item) {
            return !empty($item['ingredient_id']) && !empty($item['quantity']);
        }));

        // 2. VALIDASI KETAT
        $this->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id', // WAJIB ADA DI TABEL KATEGORI
            'newImage' => 'nullable|image|max:10240', // Max 2MB
            // Validasi resep (boleh kosong kalau emang gak ada resep)
            'recipeItems.*.ingredient_id' => 'required',
            'recipeItems.*.quantity' => 'required|numeric|min:1',
        ]);

        // 3. EKSEKUSI DATABASE
        DB::beginTransaction();
        try {
            $data = [
                'name' => $this->name,
                'slug' => Str::slug($this->name), // <--- INI OBATNYA! (Generate slug otomatis)
                'price' => $this->price,
                'category_id' => $this->category_id,
                'description' => $this->description,
                'is_active' => $this->is_active,
            ];

            if ($this->newImage) {
                $path = $this->newImage->store('products', 'public');
                $data['image'] = $path;
            }

            if ($this->productId) {
                $product = Product::find($this->productId);
                $product->update($data);
                $product->recipes()->delete(); // Reset resep lama
            } else {
                $product = Product::create($data);
            }

            // Simpan Resep Baru
            foreach ($this->recipeItems as $item) {
                ProductRecipe::create([
                    'product_id' => $product->id,
                    'ingredient_id' => $item['ingredient_id'],
                    'quantity' => $item['quantity']
                ]);
            }

            DB::commit(); // Simpan permanen

            session()->flash('success', 'Menu berhasil disimpan!');
            return redirect()->route('admin.products');

        } catch (\Exception $e) {
            DB::rollBack(); // Batalkan semua kalau error
            
            // --- JEBAKAN DEBUG: MUNCULIN ERROR DI LAYAR ---
            session()->flash('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.admin.product-form', [
            'categories' => Category::all(),
            'ingredients' => Ingredient::orderBy('name')->get()
        ]);
    }
}