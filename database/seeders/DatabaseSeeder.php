<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // User default
        User::create([
            'name'     => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Kasir Koperasi',
            'username' => 'kasir',
            'password' => Hash::make('kasir123'),
            'role'     => 'kasir',
        ]);

        // Kategori
        $atk     = Category::create(['name' => 'ATK',     'slug' => 'atk']);
        $minuman = Category::create(['name' => 'Minuman', 'slug' => 'minuman']);

        // Produk
        $products = [
            ['category_id' => $atk->id,     'name' => 'Pulpen Pilot',      'code' => 'ATK-001', 'buy_price' => 2500, 'sell_price' => 3500, 'stock' => 50,  'unit' => 'pcs'],
            ['category_id' => $atk->id,     'name' => 'Pensil 2B Faber',   'code' => 'ATK-002', 'buy_price' => 1500, 'sell_price' => 2500, 'stock' => 60,  'unit' => 'pcs'],
            ['category_id' => $atk->id,     'name' => 'Buku Tulis 38 Lbr', 'code' => 'ATK-003', 'buy_price' => 3000, 'sell_price' => 4500, 'stock' => 40,  'unit' => 'pcs'],
            ['category_id' => $atk->id,     'name' => 'Penghapus Steadler','code' => 'ATK-004', 'buy_price' => 1000, 'sell_price' => 2000, 'stock' => 80,  'unit' => 'pcs'],
            ['category_id' => $atk->id,     'name' => 'Penggaris 30cm',    'code' => 'ATK-005', 'buy_price' => 3500, 'sell_price' => 5000, 'stock' => 30,  'unit' => 'pcs'],
            ['category_id' => $minuman->id, 'name' => 'Air Mineral 600ml', 'code' => 'MIN-001', 'buy_price' => 2500, 'sell_price' => 3500, 'stock' => 100, 'unit' => 'botol'],
            ['category_id' => $minuman->id, 'name' => 'Teh Kotak 200ml',   'code' => 'MIN-002', 'buy_price' => 3000, 'sell_price' => 4000, 'stock' => 80,  'unit' => 'pcs'],
            ['category_id' => $minuman->id, 'name' => 'Susu Ultra 200ml',  'code' => 'MIN-003', 'buy_price' => 4500, 'sell_price' => 6000, 'stock' => 60,  'unit' => 'pcs'],
            ['category_id' => $minuman->id, 'name' => 'Jus Buah Minute',   'code' => 'MIN-004', 'buy_price' => 5000, 'sell_price' => 7000, 'stock' => 40,  'unit' => 'pcs'],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }
    }
}