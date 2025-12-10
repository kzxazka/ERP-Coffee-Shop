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
        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul Promo (misal: Diskon Gajian)
            $table->text('message'); // Isi pesan WA/Email
            $table->string('voucher_code')->nullable(); // Kode voucher (opsional)
            $table->string('target_audience')->default('all'); // all, loyal_customer, inactive
            $table->enum('status', ['draft', 'sending', 'sent'])->default('draft');
            $table->timestamp('scheduled_at')->nullable(); // Kalau mau dijadwalkan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promos');
    }
};
