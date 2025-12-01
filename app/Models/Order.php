<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany; // <--- Import ini

class Order extends Model
{
    protected $guarded = [];

    // Relasi ke User (Pembeli)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Item Belanjaan (INI YANG HILANG TADI)
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}