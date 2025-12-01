<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: Susu UHT, Espresso Beans, Gula Aren
            $table->string('unit'); // gram, ml, pcs
            $table->integer('stock')->default(0); // Stok saat ini (misal: 5000 ml)
            $table->integer('min_stock')->default(100); // Batas aman (kalo dibawah ini, alert admin)
            $table->decimal('cost_per_unit', 10, 2); // Harga modal per gram/ml (Penting buat laporan profit!)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};
