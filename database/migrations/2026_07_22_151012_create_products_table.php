<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // Produk terikat pada satu gudang tertentu
            $table->foreignId('warehouse_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('code');
            $table->string('size')->nullable();
            $table->string('type')->nullable();
            $table->string('color')->nullable();
            $table->decimal('price', 15, 2); // Menampung harga hingga ratusan miliar
            $table->string('photo')->nullable(); // Menyimpan path/lokasi gambar
            $table->integer('stock')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
