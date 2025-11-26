<?php

namespace Database\Seeders;

use App\Models\Expense;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Expense::create([
            'product_name' => 'Solar untuk mesin giling',
            'quantity' => 20,
            'price' => 15000, // per liter
            'date' => '2025-11-09',
        ]);

        // 2. Pengeluaran bahan pendukung (Karung plastik)
        Expense::create([
            'product_name' => 'Karung plastik ukuran 25kg',
            'quantity' => 50,
            'price' => 3000, // per karung
            'date' => '2025-11-09',
        ]);

        // 3. Pengeluaran transportasi (Bensin untuk truk)
        Expense::create([
            'product_name' => 'Bensin truk pengangkut',
            'quantity' => 30,
            'price' => 12000, // per liter
            'date' => '2025-11-10',
        ]);

        // 4. Pengeluaran tenaga kerja
        Expense::create([
            'product_name' => 'Upah pekerja giling & angkut',
            'quantity' => 5, // 5 orang
            'price' => 100000, // per orang
            'date' => '2025-11-10',
        ]);

        // 5. Pengeluaran perawatan mesin
        Expense::create([
            'product_name' => 'Servis mesin penggilingan',
            'quantity' => 1,
            'price' => 250000,
            'date' => '2025-11-11',
        ]);
    }
}
