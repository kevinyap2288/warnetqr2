<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('payments', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->foreignId('id_user')->constrained('users','id')->cascadeOnDelete();
            $table->foreignId('id_aktivitas')->nullable()->constrained('activation_sessions','id_aktivasi')->nullOnDelete();
            $table->string('metode_pembayaran', 50)->nullable(); // cash, qris, e-wallet
            $table->unsignedInteger('harga');
            $table->dateTime('waktu_bayar')->nullable();
            $table->enum('status', ['menunggu','valid','batal'])->default('menunggu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
// database/migrations/xxxx_xx_xx_create_payments_table.php
