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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('description'); // Misal: Belanja Susu 10 Liter
            $table->decimal('amount', 15, 2); // Nominal Rp
            $table->date('transaction_date'); // Tanggal pengeluaran
            $table->enum('category', ['bahan_baku', 'operasional', 'gaji', 'lainnya'])->default('bahan_baku');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
