<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductRecipe extends Model {
    protected $guarded = [];
    // Relasi ke Ingredient (biar tau ini bahan apa)
    public function ingredient() { return $this->belongsTo(Ingredient::class); }
}
