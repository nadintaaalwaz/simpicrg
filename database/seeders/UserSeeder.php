<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Pastikan untuk mengimpor model User
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Menambahkan pengguna Karyawan
        User::create([
            'nama' => 'Nadinta',
            'email' => 'nadintazahira@gmail.com',
            'jenis_kelamin' => 'Perempuan',
            'divisi_id' => 1,
            'password' => Hash::make('password'), // Password di-hash menggunakan Bcrypt
            'foto_profile' => null,
            'role' => 'karyawan',
        ]);

        // Menambahkan pengguna Superadmin
        User::create([
            'nama' => 'Superadmin',
            'email' => 'superadmin@gmail.com',
            'jenis_kelamin' => 'Laki-laki',
            'divisi_id' => 1,
            'password' => Hash::make('password'), // Password di-hash menggunakan Bcrypt
            'foto_profile' => null,
            'role' => 'superadmin',
        ]);

        // Menambahkan pengguna Admin
        User::create([
            'nama' => 'Admin',
            'email' => 'admin@gmail.com',
            'jenis_kelamin' => 'Perempuan',
            'divisi_id' => 1,
            'password' => Hash::make('password'), // Password di-hash menggunakan Bcrypt
            'foto_profile' => null,
            'role' => 'admin',
        ]);
    }
}
