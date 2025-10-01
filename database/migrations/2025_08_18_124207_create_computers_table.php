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
        Schema::create('computers', function (Blueprint $table) {
            $table->id('id_komputer');
            $table->string('nomor_pc')->unique();
            $table->string('qr_code')->nullable(); // path/teks QR
            $table->enum('status', ['ready','booked','using','selesai'])->default('ready');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('computers'); }
    
};
// database/migrations/xxxx_xx_xx_create_computers_table.php
