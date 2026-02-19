<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokBarang extends Model
{
    use HasFactory;
    protected $fillable = ['nama_barang', 'kategori', 'stok', 'satuan'];

    // Relasi many-to-many dengan menu
    public function menu()
    {
        return $this->belongsToMany(Menu::class, 'menu_stok_barang')
                    ->withPivot('jumlah', 'satuan')
                    ->withTimestamps();
    }
}
