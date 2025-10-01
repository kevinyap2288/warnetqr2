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
        Schema::create('activation_sessions', function (Blueprint $table) {
            $table->id('id_aktivasi');
            $table->foreignId('id_user')->nullable()->constrained('users','id')->nullOnDelete();
            $table->foreignId('id_komputer')->nullable()->constrained('computers','id_komputer')->nullOnDelete();
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai')->nullable();
            $table->unsignedInteger('durasi')->nullable(); // menit
            $table->enum('status', ['pending','aktif','berakhir','batal'])->default('pending');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('activation_sessions'); }
};
// database/migrations/xxxx_xx_xx_create_activation_sessions_table.php
