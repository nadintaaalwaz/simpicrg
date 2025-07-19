<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DivisionSeeder extends Seeder {
    public function run(): void {
        DB::table('divisions')->insert([
            ['name' => 'Digital Marketing'],
            ['name' => 'Interior Consultant'],
            ['name' => 'Administrasi'],
            ['name' => 'Cleaning Service'],
        ]);
    }
}
