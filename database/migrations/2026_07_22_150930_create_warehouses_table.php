<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            // Relasi ke user pembuat (tiap user punya gudangnya masing-masing)
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->string('name')->unique(); // Nama gudang wajib unik
            $table->text('address');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouses');
    }
};