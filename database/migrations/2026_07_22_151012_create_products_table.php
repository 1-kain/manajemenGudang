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
            
            // Relasi ke gudang (sudah otomatis ter-index dari bawaan Laravel)
            $table->foreignId('warehouse_id')->constrained()->onDelete('cascade');
            
            // --- KOLOM DATA ---
            $table->string('name');
            $table->string('code');
            $table->string('size')->nullable();
            $table->string('type')->nullable();
            $table->string('color')->nullable();
            $table->decimal('price', 15, 2);
            $table->string('photo')->nullable();
            $table->integer('stock')->default(0);
            $table->timestamps();

            // --- OPTIMASI: MENAMBAHKAN INDEX ---
            // Karena kita sering melakukan pencarian (search) berdasarkan nama dan kode
            $table->index('name');
            $table->index('code');
            
            // Karena kita sering melakukan pengurutan (sorting) berdasarkan harga dan stok
            $table->index('price');
            $table->index('stock');
            
            // Catatan: Jangan pasang index di semua kolom! Hanya kolom yang masuk 
            // ke dalam query ->where() atau ->orderBy() di controller saja.
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};