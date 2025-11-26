<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Transaction::create([
            'sales_id' => 1, // Budi Santoso
            'product_id' => 1, // Beras
            'date' => '2025-11-10',
            'quantity' => 50,
            'amount' => 50 * 18000, // Total harga
        ]);

        Transaction::create([
            'sales_id' => 2, // Rina Wati
            'product_id' => 2, // Dedak
            'date' => '2025-11-11',
            'quantity' => 30,
            'amount' => 30 * 10000,
        ]);

        Transaction::create([
            'sales_id' => 3, // Andi Prasetyo
            'product_id' => 1, // Beras
            'date' => '2025-11-12',
            'quantity' => 20,
            'amount' => 20 * 18000,
        ]);

        Transaction::create([
            'sales_id' => 4, // Dewi Lestari
            'product_id' => 2, // Dedak
            'date' => '2025-11-12',
            'quantity' => 15,
            'amount' => 15 * 10000,
        ]);

        Transaction::create([
            'sales_id' => 5, // Fajar Setiawan
            'product_id' => 1, // Beras
            'date' => '2025-11-12',
            'quantity' => 10,
            'amount' => 10 * 18000,
        ]);
    }
}
