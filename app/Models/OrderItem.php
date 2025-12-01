<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // <--- Import ini

class OrderItem extends Model
{
    protected $guarded = [];

    // Relasi ke Order Induknya
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi ke Produk (INI PENTING BUAT STOK)
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}