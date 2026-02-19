<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meja extends Model
{
    use HasFactory;
    protected $fillable = ['nomor_meja', 'kapasitas', 'status', 'pesanan_aktif', 'total_sementara'];

    protected $casts = [
        'pesanan_aktif' => 'array',
    ];

    // Scope untuk meja tersedia
    public function scopeTersedia($query)
    {
        return $query->where('status', 'tersedia');
    }

    public function scopeTerpakai($query)
    {
        return $query->where('status', 'terpakai');
    }

    // Tambah pesanan ke meja
    public function tambahPesanan($menuId, $quantity, $harga, $namaMenu)
    {
        $pesanan = $this->pesanan_aktif ?? [];

        // Cek apakah menu sudah ada di pesanan
        $existingIndex = collect($pesanan)->search(function ($item) use ($menuId) {
            return $item['menu_id'] == $menuId;
        });

        if ($existingIndex !== false) {
            // Update quantity jika sudah ada
            $pesanan[$existingIndex]['quantity'] += $quantity;
            $pesanan[$existingIndex]['subtotal'] = $pesanan[$existingIndex]['quantity'] * $pesanan[$existingIndex]['harga_satuan'];
        } else {
            // Tambah pesanan baru
            $pesanan[] = [
                'menu_id' => $menuId,
                'nama_menu' => $namaMenu,
                'quantity' => $quantity,
                'harga_satuan' => $harga,
                'subtotal' => $harga * $quantity,
            ];
        }

        $this->pesanan_aktif = $pesanan;
        $this->total_sementara = collect($pesanan)->sum('subtotal');
        $this->status = 'terpakai';
        $this->save();
    }

    // Hapus pesanan dari meja
    public function hapusPesanan($index)
    {
        $pesanan = $this->pesanan_aktif ?? [];

        if (isset($pesanan[$index])) {
            unset($pesanan[$index]);
            $pesanan = array_values($pesanan); // Reset array keys

            $this->pesanan_aktif = $pesanan;
            $this->total_sementara = collect($pesanan)->sum('subtotal');

            // Jika tidak ada pesanan, kembalikan status ke tersedia
            if (empty($pesanan)) {
                $this->status = 'tersedia';
                $this->total_sementara = 0;
            }

            $this->save();
        }
    }

    // Kosongkan meja setelah bayar
    public function kosongkanMeja()
    {
        $this->pesanan_aktif = null;
        $this->total_sementara = 0;
        $this->status = 'tersedia';
        $this->save();
    }

    // Pindah pesanan ke meja lain
    public function pindahKeMeja($mejaTujuanId)
    {
        $mejaTujuan = self::find($mejaTujuanId);

        if ($mejaTujuan && $mejaTujuan->status == 'tersedia') {
            $mejaTujuan->pesanan_aktif = $this->pesanan_aktif;
            $mejaTujuan->total_sementara = $this->total_sementara;
            $mejaTujuan->status = 'terpakai';
            $mejaTujuan->save();

            $this->kosongkanMeja();
            return true;
        }

        return false;
    }
}
