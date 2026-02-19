<?php
namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Meja;

class MejaSeeder extends Seeder
{
    public function run(): void
    {
        $mejas = [
            ['nomor_meja' => '1', 'kapasitas' => 4],
            ['nomor_meja' => '2', 'kapasitas' => 4],
            ['nomor_meja' => '3', 'kapasitas' => 2],
            ['nomor_meja' => '4', 'kapasitas' => 6],
            ['nomor_meja' => 'VIP-1', 'kapasitas' => 8],
        ];

        foreach ($mejas as $meja) {
            Meja::create($meja);
        }
    }
}
