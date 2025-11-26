<?php

namespace Database\Seeders;

use App\Models\Sales;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SalesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Sales::create([
            'nama' => 'Budi Santoso',
            'phone' => '081234567890',
        ]);

        Sales::create([
            'nama' => 'Rina Wati',
            'phone' => '081298765432',
        ]);

        Sales::create([
            'nama' => 'Andi Prasetyo',
            'phone' => '082112223334',
        ]);

        Sales::create([
            'nama' => 'Dewi Lestari',
            'phone' => '085266778899',
        ]);

        Sales::create([
            'nama' => 'Fajar Setiawan',
            'phone' => '087812345678',
        ]);
    }
}
