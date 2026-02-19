<?php
// database/seeders/UserSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Bos Utama',
            'email' => 'bos@example.com',
            'password' => Hash::make('password'),
            'role' => 'bos',
        ]);

        User::create([
            'name' => 'Karyawan Kasir',
            'email' => 'karyawan@example.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
        ]);
    }
}
