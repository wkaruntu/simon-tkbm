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
        Schema::create('machines', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama mesin agar mudah diidentifikasi
            $table->string('ip_address')->unique(); // IP Address harus unik
            $table->string('username');
            $table->text('password'); // Tipe text untuk menampung hasil enkripsi
            $table->string('status')->default('active'); // Contoh: active, inactive
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('machines');
    }
};
