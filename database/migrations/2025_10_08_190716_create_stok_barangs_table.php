<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_barangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang'); // Contoh: "Kopi Sachet", "Mie Goreng", "Telur"
            $table->string('kategori'); // Contoh: "Minuman", "Mie", "Bahan Tambahan"
            $table->integer('stok');
            $table->string('satuan'); // Contoh: "pcs", "bungkus", "kg"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_barangs');
    }
};
