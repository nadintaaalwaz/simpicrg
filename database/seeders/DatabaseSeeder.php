<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\DivisionSeeder; // Impor DivisionSeeder

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil DivisionSeeder untuk mengisi tabel divisions
        $this->call([
            DivisionSeeder::class,
            UserSeeder::class,
        ]);

        // Hapus atau komentari bagian ini untuk tidak membuat pengguna
        /*
        User::factory()->create([
            'nama' => 'Test User', // Pastikan nama kolom sesuai dengan yang ada di migrasi
            'email' => 'test@example.com',
        ]);
        */
    }
}
