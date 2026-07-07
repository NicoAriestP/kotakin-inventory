<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminId = User::query()->where('name', 'Admin')->value('id');

        $categories = [
            [
                'name' => 'Rumah Tangga',
                'description' => 'Produk kebutuhan rumah sehari-hari yang fungsional dan praktis.',
            ],
            [
                'name' => 'Rak & Penyimpanan',
                'description' => 'Berbagai solusi penyimpanan untuk rumah yang lebih rapi.',
            ],
            [
                'name' => 'Dapur',
                'description' => 'Peralatan dan aksesoris untuk membantu area dapur lebih efisien.',
            ],
            [
                'name' => 'Kamar Mandi & Laundry',
                'description' => 'Produk pendukung untuk kamar mandi, cuci, dan area laundry.',
            ],
            [
                'name' => 'Peralatan Kebersihan',
                'description' => 'Peralatan untuk menjaga rumah tetap bersih dan nyaman.',
            ],
            [
                'name' => 'Outdoor Living',
                'description' => 'Produk untuk area luar rumah yang rapi dan tetap berguna.',
            ],
            [
                'name' => 'Travel',
                'description' => 'Perlengkapan praktis untuk kebutuhan perjalanan.',
            ],
            [
                'name' => 'Others',
                'description' => 'Produk pelengkap lain yang masih relevan untuk rumah tangga.',
            ],
            [
                'name' => 'Kamar Tidur',
                'description' => 'Produk penyimpanan dan perlengkapan untuk kamar tidur.',
            ],
            [
                'name' => 'Penawaran',
                'description' => 'Kategori produk promo dan pilihan unggulan Kotakin.',
            ],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['name' => $category['name']],
                [
                    'id' => (string) Str::uuid(),
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                    'description' => $category['description'],
                ]
            );
        }
    }
}
