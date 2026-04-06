<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Admin H&M',
            'email' => 'admin@hm.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create Seller
        $seller = User::create([
            'name' => 'Seller Demo',
            'email' => 'seller@hm.com',
            'password' => bcrypt('password'),
            'role' => 'seller',
            'phone' => '081234567890',
        ]);

        // Create User
        User::create([
            'name' => 'User Demo',
            'email' => 'user@hm.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'phone' => '089876543210',
            'address' => 'Jl. Contoh No. 123, Jakarta',
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Pakaian Pria', 'slug' => 'pakaian-pria', 'description' => 'Koleksi pakaian pria terbaru'],
            ['name' => 'Pakaian Wanita', 'slug' => 'pakaian-wanita', 'description' => 'Koleksi pakaian wanita terbaru'],
            ['name' => 'Aksesoris', 'slug' => 'aksesoris', 'description' => 'Aksesoris fashion terlengkap'],
            ['name' => 'Sepatu', 'slug' => 'sepatu', 'description' => 'Koleksi sepatu terbaik'],
            ['name' => 'Tas', 'slug' => 'tas', 'description' => 'Koleksi tas premium'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Create Sample Products (approved)
        $products = [
            ['name' => 'Kemeja Slim Fit Premium', 'category_id' => 1, 'price' => 299000, 'stock' => 50, 'description' => 'Kemeja slim fit dengan bahan premium cotton, nyaman dipakai sehari-hari.'],
            ['name' => 'Kaos Oversized Streetwear', 'category_id' => 1, 'price' => 189000, 'stock' => 100, 'description' => 'Kaos oversized dengan desain streetwear yang trendy.'],
            ['name' => 'Celana Chino Modern', 'category_id' => 1, 'price' => 349000, 'stock' => 30, 'description' => 'Celana chino dengan potongan modern dan bahan yang berkualitas.'],
            ['name' => 'Dress Floral Elegan', 'category_id' => 2, 'price' => 459000, 'stock' => 25, 'description' => 'Dress floral yang elegan, cocok untuk acara formal maupun kasual.'],
            ['name' => 'Blouse Satin Premium', 'category_id' => 2, 'price' => 279000, 'stock' => 40, 'description' => 'Blouse satin dengan finishing premium dan pilihan warna menarik.'],
            ['name' => 'Rok A-Line Minimalis', 'category_id' => 2, 'price' => 249000, 'stock' => 35, 'description' => 'Rok A-Line dengan desain minimalis yang timeless.'],
            ['name' => 'Kacamata Fashion UV400', 'category_id' => 3, 'price' => 159000, 'stock' => 80, 'description' => 'Kacamata fashion dengan proteksi UV400 untuk gaya dan perlindungan.'],
            ['name' => 'Topi Baseball Classic', 'category_id' => 3, 'price' => 99000, 'stock' => 120, 'description' => 'Topi baseball klasik dengan bahan berkualitas.'],
            ['name' => 'Sneakers Urban White', 'category_id' => 4, 'price' => 599000, 'stock' => 20, 'description' => 'Sneakers putih dengan desain urban yang stylish.'],
            ['name' => 'Boots Leather Premium', 'category_id' => 4, 'price' => 899000, 'stock' => 15, 'description' => 'Boots kulit premium dengan craftsmanship terbaik.'],
            ['name' => 'Tote Bag Canvas', 'category_id' => 5, 'price' => 199000, 'stock' => 60, 'description' => 'Tote bag canvas yang practical dan stylish.'],
            ['name' => 'Backpack Urban Explorer', 'category_id' => 5, 'price' => 449000, 'stock' => 25, 'description' => 'Backpack untuk urban explorer dengan banyak kompartemen.'],
        ];

        foreach ($products as $prod) {
            Product::create(array_merge($prod, [
                'seller_id' => $seller->id,
                'slug' => \Illuminate\Support\Str::slug($prod['name']) . '-' . \Illuminate\Support\Str::random(5),
                'status' => 'approved',
                'image' => 'products/placeholder.png',
            ]));
        }
    }
}
