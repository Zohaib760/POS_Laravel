<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Creates demo users and sample products.
     */
    public function run(): void
    {
        // ── Create Users ────────────────────────
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@pos.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Cashier User',
            'email'    => 'cashier@pos.com',
            'password' => Hash::make('password'),
            'role'     => 'cashier',
        ]);

        // ── Create Sample Products ──────────────
        $products = [
            ['name' => 'Coca Cola 500ml',       'price' => 1.50,  'quantity' => 120, 'barcode' => '8901234560001', 'low_stock_threshold' => 15],
            ['name' => 'Pepsi 500ml',            'price' => 1.50,  'quantity' => 95,  'barcode' => '8901234560002', 'low_stock_threshold' => 15],
            ['name' => 'Mineral Water 1L',       'price' => 0.75,  'quantity' => 200, 'barcode' => '8901234560003', 'low_stock_threshold' => 20],
            ['name' => 'Lays Classic Chips',     'price' => 2.25,  'quantity' => 60,  'barcode' => '8901234560004', 'low_stock_threshold' => 10],
            ['name' => 'Oreo Cookies Pack',      'price' => 3.00,  'quantity' => 45,  'barcode' => '8901234560005', 'low_stock_threshold' => 10],
            ['name' => 'Instant Noodles',        'price' => 0.50,  'quantity' => 300, 'barcode' => '8901234560006', 'low_stock_threshold' => 30],
            ['name' => 'White Bread Loaf',       'price' => 2.50,  'quantity' => 8,   'barcode' => '8901234560007', 'low_stock_threshold' => 10],
            ['name' => 'Whole Milk 1L',          'price' => 3.25,  'quantity' => 5,   'barcode' => '8901234560008', 'low_stock_threshold' => 10],
            ['name' => 'Eggs (12 pack)',         'price' => 4.50,  'quantity' => 25,  'barcode' => '8901234560009', 'low_stock_threshold' => 8],
            ['name' => 'Butter 200g',            'price' => 3.75,  'quantity' => 3,   'barcode' => '8901234560010', 'low_stock_threshold' => 5],
            ['name' => 'Cheddar Cheese 250g',    'price' => 5.00,  'quantity' => 15,  'barcode' => '8901234560011', 'low_stock_threshold' => 5],
            ['name' => 'Toilet Paper (4 rolls)', 'price' => 4.00,  'quantity' => 0,   'barcode' => '8901234560012', 'low_stock_threshold' => 10],
            ['name' => 'Hand Soap 250ml',        'price' => 2.75,  'quantity' => 40,  'barcode' => '8901234560013', 'low_stock_threshold' => 8],
            ['name' => 'Toothpaste 100g',        'price' => 3.50,  'quantity' => 22,  'barcode' => '8901234560014', 'low_stock_threshold' => 8],
            ['name' => 'Rice 5kg Bag',           'price' => 12.00, 'quantity' => 18,  'barcode' => '8901234560015', 'low_stock_threshold' => 5],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
