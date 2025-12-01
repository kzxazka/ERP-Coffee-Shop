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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Siapa yang beli
            $table->string('order_number')->unique(); // INV-2024...
            $table->decimal('total_price', 15, 2); // Total bayar
            // Tambahkan 'processing' dan 'completed' ke dalam array
            $table->enum('status', ['pending', 'paid', 'processing', 'completed', 'failed', 'cancelled'])->default('pending');
            $table->string('snap_token')->nullable(); // Token Midtrans
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
