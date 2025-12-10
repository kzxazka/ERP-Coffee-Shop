<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <--- Cek ini ada
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model {
    use SoftDeletes;
    use HasFactory;
    protected $guarded = [];

    public function category() { return $this->belongsTo(Category::class); }
    
    // Produk punya banyak resep (bahan baku)
    public function recipes() { return $this->hasMany(ProductRecipe::class); }
}