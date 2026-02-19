<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;
    protected $fillable = ['nama_menu', 'harga', 'deskripsi', 'kategori', 'tersedia'];

    // Relasi many-to-many dengan stok barang
    public function bahanBaku()
    {
        return $this->belongsToMany(StokBarang::class, 'menu_stok_barang')
                    ->withPivot('jumlah', 'satuan')
                    ->withTimestamps();
    }
}
