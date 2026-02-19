<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Saldo extends Model
{
    use HasFactory;
    protected $fillable = ['total_saldo', 'total_pendapatan', 'total_pengeluaran', 'tanggal_update'];

    // Update saldo berdasarkan transaksi baru
    public static function updateSaldo($jumlah, $jenis)
    {
        $saldo = self::latest()->first() ?? new self();

        if ($jenis === 'pendapatan') {
            $saldo->total_pendapatan += $jumlah;
            $saldo->total_saldo += $jumlah;
        } else {
            $saldo->total_pengeluaran += $jumlah;
            $saldo->total_saldo -= $jumlah;
        }

        $saldo->tanggal_update = now();
        $saldo->save();

        return $saldo;
    }

    // Get saldo berdasarkan periode
    public static function getSaldoHariIni()
    {
        $pendapatan = Transaksi::hariIni()->where('jenis', 'pendapatan')->sum('total_harga');
        $pengeluaran = Transaksi::hariIni()->where('jenis', 'pengeluaran')->sum('total_harga');

        return [
            'pendapatan' => $pendapatan,
            'pengeluaran' => $pengeluaran,
            'saldo' => $pendapatan - $pengeluaran
        ];
    }

    public static function getSaldoMingguIni()
    {
        $pendapatan = Transaksi::mingguIni()->where('jenis', 'pendapatan')->sum('total_harga');
        $pengeluaran = Transaksi::mingguIni()->where('jenis', 'pengeluaran')->sum('total_harga');

        return [
            'pendapatan' => $pendapatan,
            'pengeluaran' => $pengeluaran,
            'saldo' => $pendapatan - $pengeluaran
        ];
    }

    public static function getSaldoBulanIni()
    {
        $pendapatan = Transaksi::bulanIni()->where('jenis', 'pendapatan')->sum('total_harga');
        $pengeluaran = Transaksi::bulanIni()->where('jenis', 'pengeluaran')->sum('total_harga');

        return [
            'pendapatan' => $pendapatan,
            'pengeluaran' => $pengeluaran,
            'saldo' => $pendapatan - $pengeluaran
        ];
    }
}
