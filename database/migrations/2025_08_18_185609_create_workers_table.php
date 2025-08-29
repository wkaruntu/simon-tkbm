<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('workers', function (Blueprint $table) {
        $table->id();
        $table->string('worker_name')->unique();
        $table->string('employee_id')->nullable();
        $table->string('employee_type')->nullable();
        $table->date('start_date')->nullable();
        $table->date('end_date')->nullable();
        $table->string('photo')->nullable();
        $table->unsignedBigInteger('machine_id')->nullable();
        $table->timestamps();
    });
}


    public function down(): void
    {
        Schema::dropIfExists('workers');
    }
};
