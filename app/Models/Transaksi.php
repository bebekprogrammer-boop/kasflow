<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;
    protected $fillable = ['kode_transaksi', 'tanggal', 'waktu', 'total_harga', 'jenis', 'keterangan','meja_id'];

     // Relasi dengan meja
    public function meja()
    {
        return $this->belongsTo(Meja::class);
    }
    
    // Relasi one-to-many dengan transaksi items
    public function items()
    {
        return $this->hasMany(TransaksiItem::class);
    }

    // Scope untuk filter tanggal
    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal', today());
    }

    public function scopeMingguIni($query)
    {
        return $query->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeBulanIni($query)
    {
        return $query->whereMonth('tanggal', now()->month)
                    ->whereYear('tanggal', now()->year);
    }

    // Generate kode transaksi
    public static function generateKodeTransaksi()
    {
        $date = now()->format('Ymd');
        $lastTransaction = self::where('kode_transaksi', 'like', "TRX-$date-%")->latest()->first();

        $number = $lastTransaction ? (int) substr($lastTransaction->kode_transaksi, -3) + 1 : 1;
        return "TRX-$date-" . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}
