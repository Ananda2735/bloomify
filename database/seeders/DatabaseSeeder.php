<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Buyer Bloomify',
                'email' => 'pembeli@gmail.com',
                'role' => 'buyer',
            ],
            [
                'name' => 'Seller Bloomify',
                'email' => 'penjual@gmail.com',
                'role' => 'seller',
            ],
            [
                'name' => 'Admin Bloomify',
                'email' => 'admin@bloomify.com',
                'role' => 'admin',
            ],
            [
                'name' => 'Courier Bloomify',
                'email' => 'kurir@gmail.com',
                'role' => 'courier',
            ],
        ];

        $users = [];
        foreach ($accounts as $account) {
            $users[$account['role']] = User::firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('Bloomify123'),
                    'role' => $account['role'],
                ]
            );
        }

        $categories = [
            [
                'name' => 'Pernikahan',
                'description' => 'Rangkaian bunga elegan dan romantis untuk akad, resepsi, maupun lamaran.',
                'image' => 'images/cat-pernikahan.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Mawar',
                'description' => 'Buket mawar segar berbagai warna untuk ungkapan cinta dan kasih sayang.',
                'image' => 'images/cat-mawar.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Lily',
                'description' => 'Bunga lily beraroma lembut dengan tampilan anggun untuk momen istimewa.',
                'image' => 'images/cat-lily.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Ulang Tahun',
                'description' => 'Buket ceria dan penuh warna untuk merayakan hari ulang tahun orang tersayang.',
                'image' => 'images/cat-ulang-tahun.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Wisuda',
                'description' => 'Buket ucapan selamat kelulusan yang manis dan berkesan untuk wisudawan.',
                'image' => 'images/cat-wisuda.jpg',
                'is_active' => true,
            ],
        ];

        $categoryModels = [];
        foreach ($categories as $category) {
            $slug = Str::slug($category['name']);
            $categoryModels[$category['name']] = Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'image' => $category['image'],
                    'is_active' => $category['is_active'],
                ]
            );
        }

        $products = [
            [
                'name' => 'Buket Mawar Merah Romantis',
                'category' => 'Mawar',
                'price' => 145000,
                'stock' => 15,
                'image' => 'images/mawar.jpg',
                'status' => 'active',
                'description' => 'Rangkaian mawar merah segar pilihan dengan wrapping elegan untuk momen spesial.',
            ],
            [
                'name' => 'Buket Lily Putih Anggun',
                'category' => 'Lily',
                'price' => 175000,
                'stock' => 10,
                'image' => 'images/lily.jpg',
                'status' => 'active',
                'description' => 'Bunga lily putih harum lembut yang cocok untuk hadiah ulang tahun maupun ucapan selamat.',
            ],
            [
                'name' => 'Hand Bouquet Wisuda Ceria',
                'category' => 'Wisuda',
                'price' => 125000,
                'stock' => 20,
                'image' => 'images/wisuda.jpg',
                'status' => 'active',
                'description' => 'Buket bunga cerah dan rapi untuk merayakan kelulusan orang tersayang.',
            ],
            [
                'name' => 'Bridal Bouquet Elegan',
                'category' => 'Pernikahan',
                'price' => 285000,
                'stock' => 8,
                'image' => 'lily.jpg',
                'status' => 'active',
                'description' => 'Buket pernikahan bernuansa lembut dengan detail pita satin premium.',
            ],
        ];

        foreach ($products as $item) {
            $slug = Str::slug($item['name']);
            $categoryId = $categoryModels[$item['category']]->id ?? null;

            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $item['name'],
                    'category_id' => $categoryId,
                    'seller_id' => $users['seller']->id ?? null,
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'image' => $item['image'],
                    'status' => $item['status'],
                    'description' => $item['description'],
                ]
            );
        }
    }
}
