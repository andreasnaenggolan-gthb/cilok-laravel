<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@cilok.test'],
            [
                'name' => 'Admin Cilok',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '081200000001',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'konsumen@cilok.test'],
            [
                'name' => 'Budi Konsumen',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'phone' => '081200000002',
                'is_active' => true,
            ]
        );

        StoreSetting::firstOrCreate([], [
            'store_name' => 'Cilok UMKM Pak Kumis',
            'seller_address' => 'Jl. Melati No. 10, Takeaway Booth',
            'open_time' => '06:00',
            'close_time' => '17:00',
            'pack_price' => 10000,
            'min_packs' => 1,
            'max_packs' => 5,
        ]);

        Product::updateOrCreate(
            ['slug' => 'cilok-ayam'],
            [
                'name' => 'Cilok Rasa Ayam',
                'flavor' => 'chicken',
                'pcs_per_pack' => 10,
                'price_per_pack' => 10000,
                'stock_packs' => 25,
                'description' => 'Cilok kenyal isi ayam gurih, 1 pack isi 10 biji.',
                'is_active' => true,
            ]
        );

        Product::updateOrCreate(
            ['slug' => 'cilok-sapi'],
            [
                'name' => 'Cilok Rasa Sapi',
                'flavor' => 'beef',
                'pcs_per_pack' => 10,
                'price_per_pack' => 10000,
                'stock_packs' => 25,
                'description' => 'Cilok kenyal isi daging sapi nikmat, 1 pack isi 10 biji.',
                'is_active' => true,
            ]
        );
    }
}