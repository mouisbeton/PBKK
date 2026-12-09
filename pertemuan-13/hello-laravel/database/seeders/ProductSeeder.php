<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Buku Tulis A5', 'price' => 9500, 'stock' => 120],
            ['name' => 'Pulpen Gel Hitam', 'price' => 6000, 'stock' => 80],
            ['name' => 'Tas Ransel Laptop', 'price' => 245000, 'stock' => 6],
            ['name' => 'Mouse Wireless', 'price' => 89000, 'stock' => 15],
        ] as $product) {
            Product::updateOrCreate(['name' => $product['name']], $product);
        }
    }
}
