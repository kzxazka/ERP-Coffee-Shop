<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Ingredient;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Kurangi stok berdasarkan Order yang sudah lunas
     */
    public static function deductStock(Order $order)
    {
        // Bungkus dalam transaksi database biar aman
        DB::transaction(function () use ($order) {
            
            // 1. Loop setiap item yang dibeli (Misal: 2x Kopi Susu)
            foreach ($order->orderItems as $item) {
                $product = $item->product;
                $qtyBought = $item->quantity;

                // 2. Cek apakah produk ini punya resep?
                // Kita ambil resep via relasi 'recipes'
                foreach ($product->recipes as $recipe) {
                    $ingredient = $recipe->ingredient;
                    $qtyNeededPerUnit = $recipe->quantity;

                    // 3. Hitung total bahan yang harus dipotong
                    // Rumus: Jumlah Beli x Takaran Resep
                    $totalDeduction = $qtyBought * $qtyNeededPerUnit;

                    // 4. Update Stok di Database
                    $ingredient->decrement('stock', $totalDeduction);
                    
                    // (Optional) Nanti disini bisa tambah log 'StockHistory'
                }
            }
        });
    }
}