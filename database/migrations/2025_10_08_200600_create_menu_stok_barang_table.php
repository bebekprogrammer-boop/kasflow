<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_stok_barang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained()->onDelete('cascade');
            $table->foreignId('stok_barang_id')->constrained()->onDelete('cascade');
            $table->integer('jumlah'); // Jumlah bahan yang dibutuhkan
            $table->string('satuan'); // Satuan bahan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_stok_barang');
    }
};
