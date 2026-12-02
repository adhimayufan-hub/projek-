<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Memanggil semua seeder yang dibutuhkan
        $this->call([
            AdminSeeder::class,       // Untuk membuat akun admin
             // Untuk membuat kategori (Family, Party, dll)
            GameListSeeder::class,    // Untuk memasukkan 80+ game dari klien
             // Untuk kategori makanan/minuman
                    // Untuk data menu makanan/minuman
        ]);
    }
}