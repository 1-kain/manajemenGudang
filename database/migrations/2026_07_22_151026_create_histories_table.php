<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('histories', function (Blueprint $table) {
            $table->id();
            // Isolasi histori per gudang
            $table->foreignId('warehouse_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('set null');
            
            // Simpan snapshot nama produk jika suatu saat produk dihapus/diubah
            $table->string('product_name'); 
            
            // Jenis aksi: 'tambah', 'kurang', 'transfer_masuk', 'transfer_keluar'
            $table->enum('type', ['tambah', 'kurang', 'transfer_masuk', 'transfer_keluar']);
            $table->integer('amount'); // Jumlah perubahan (+5 atau -3)
            $table->text('description')->nullable(); // Keterangan/Catatan tambahan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('histories');
    }
};
