<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Beras',
            'stock' => 100,
            'price' => 18000,
            'description' => 'Beras kualitas premium hasil panen lokal.',
        ]);

        Product::create([
            'name' => 'Dedak',
            'stock' => 50,
            'price' => 10000,
            'description' => 'Dedak halus hasil penggilingan padi.',
        ]);
    }
}
