<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('logs', function (Blueprint $table) {
            $table->id(); // primary key auto increment
            $table->unsignedBigInteger('worker_id')->nullable();
            $table->string('worker_name')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('photo_url')->nullable();
            $table->timestamp('timestamp')->nullable(); // dari API
            $table->string('status')->nullable();       // checkin/checkout
            $table->unsignedBigInteger('machine_id')->nullable();
            $table->timestamps(); // created_at, updated_at Laravel
            
            $table->boolean('is_synced')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logs');
    }
};
