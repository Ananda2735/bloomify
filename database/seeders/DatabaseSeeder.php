<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Aurelia Vance (Admin)',
            'email' => 'admin@bloomify.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jl. Senopati No. 88, Jakarta Selatan',
            'latitude' => -6.22972800,
            'longitude' => 106.80954500,
            'saldo' => 5000000,
            'koin' => 1000,
        ]);

        $seller = User::create([
            'name' => 'Claudette Fleur (Penjual)',
            'email' => 'penjual@bloomify.id',
            'password' => Hash::make('password'),
            'role' => 'penjual',
            'phone' => '081234567891',
            'address' => 'Jl. Kemang Raya No. 12, Jakarta Selatan',
            'latitude' => -6.26082500,
            'longitude' => 106.81362900,
            'saldo' => 1500000,
            'koin' => 250,
        ]);

        $buyer = User::create([
            'name' => 'Belle Larissa (Pembeli)',
            'email' => 'pembeli@bloomify.id',
            'password' => Hash::make('password'),
            'role' => 'pembeli',
            'phone' => '081234567892',
            'address' => 'Jl. Sudirman Kav. 52, Jakarta Selatan',
            'latitude' => -6.22414200,
            'longitude' => 106.80876400,
            'saldo' => 1250000,
            'koin' => 15000,
        ]);

        User::create([
            'name' => 'Raka Pratama (Kurir)',
            'email' => 'kurir@bloomify.id',
            'password' => Hash::make('password'),
            'role' => 'kurir',
            'phone' => '081234567893',
            'address' => 'Pool Kurir Bloomify, Jakarta Selatan',
            'latitude' => -6.23500000,
            'longitude' => 106.81000000,
        ]);

        $bouquets = [
            [
                'name' => 'Velvet Blush Peony',
                'category' => 'Luxury Pastel',
                'price' => 485000,
                'stock' => 15,
                'description' => 'Rangkaian peony blush pink impor dipadukan dengan baby breath dan pita satin mauve.',
                'image' => '/images/velvet blush peony.jpeg',
            ],
             [
                'name' => 'Lavender Mist Dream',
                'category' => 'Signature Bouqet',
                'price' => 175000,
                'stock' => 15,
                'description' => 'Mawar ungu pastel, lisianthus lavender, dan eucalyptus segar dalam balutan kertas korea.',
                'image' => '/images/Lavender Mist Dream.jpeg',
            ],
            
            [
                'name' => 'champagne Rose & Lilac',
                'category' => 'Bridal & Glamour',
                'price' => 250000,
                'stock' => 8,
                'description' => 'Buket mewah mawar champagne dan lilac dengan sentuhan mutiara elegan.',
                'image' => '/images/hampagne Rose & Lilac.jpeg',
            ],
            [
                'name' => 'Soft Tulip Sorbet',
                'category' => 'Seasonal',
                'price' => 300000,
                'stock' => 12,
                'description' => '15 tangkai tulip pastel pink segar langsung dari Belanda, cocok untuk momen spesial.',
                'image' => '/images/lily sorbet.jpeg',
            ],
            [
                'name' => 'Mauve Hydrangea Cloud',
                'category' => 'Luxury Pastel',
                'price' => 230000,
                'stock' => 10,
                'description' => 'Hydrangea ungu lembut yang rimbun dengan wrapping organza transparan.',
                'image' => '/images/mauve.jpeg',
            ],
            [
                'name' => 'Burgundy & Pink Elegance',
                'category' => 'Signature Bouquet',
                'price' => 190000,
                'stock' => 14,
                'description' => 'Kontras romantis antara mawar burgundy gelap dan carnation pastel pink.',
                'image' => '/images/burgundy.jpeg',
            ],
            [
                'name' => 'Silk Lavender Forever (Bunga Palsu)',
                'category' => 'Artificial / Bunga Palsu',
                'price' => 200000,
                'stock' => 18,
                'description' => 'Rangkaian bunga artificial lavender & baby breath sintetis dengan tampilan seperti asli.',
                'image' => '/images/Silk Lavender .jpeg',
            ],
        ];

        foreach ($bouquets as $item) {
            Product::create([
                'seller_id' => $seller->id,
                'name' => ucwords($item['name']),
                'slug' => Str::slug($item['name']) . '-' . Str::random(4),
                'description' => $item['description'],
                'price' => $item['price'],
                'stock' => $item['stock'],
                'category' => $item['category'],
                'wrapping_colors' => ['Blush Pink', 'Lavender Mist', 'Cream Silk', 'Burgundy Velvet'],
                'bouquet_types' => ['Regular', 'Deluxe (+Rp 50rb)', 'Luxury (+Rp 120rb)'],
                'image' => $item['image'],
                'is_active' => true,
            ]);
        }
    }
}
