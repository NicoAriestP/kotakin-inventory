<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminId = User::query()->where('name', 'Admin')->value('id');

        $categoryIds = Category::query()
            ->pluck('id', 'name')
            ->all();

        $products = [
            [
                'category' => 'Rumah Tangga',
                'sku' => 'KOT-RT-001',
                'name' => 'Dongkrak 5 in 1',
                'current_stock' => 24,
                'is_active' => true,
                'specifications' => [
                    'material' => 'Besi',
                    'feature' => 'Anti slip',
                    'usage' => 'Serbaguna',
                ],
            ],
            [
                'category' => 'Rak & Penyimpanan',
                'sku' => 'KOT-RS-002',
                'name' => 'Rak Dapur Susun',
                'current_stock' => 18,
                'is_active' => true,
                'specifications' => [
                    'material' => 'Besi',
                    'layers' => 3,
                    'usage' => 'Penyimpanan dapur',
                ],
            ],
            [
                'category' => 'Rak & Penyimpanan',
                'sku' => 'KOT-RS-003',
                'name' => 'Rak Baju Susun',
                'current_stock' => 16,
                'is_active' => true,
                'specifications' => [
                    'material' => 'Steel',
                    'layers' => 4,
                    'usage' => 'Penyimpanan pakaian',
                ],
            ],
            [
                'category' => 'Rumah Tangga',
                'sku' => 'KOT-RT-004',
                'name' => 'Trolley Barang',
                'current_stock' => 12,
                'is_active' => true,
                'specifications' => [
                    'material' => 'Metal',
                    'wheels' => 4,
                    'usage' => 'Mudah dipindahkan',
                ],
            ],
            [
                'category' => 'Dapur',
                'sku' => 'KOT-DP-005',
                'name' => 'Rak Piring Minimalis',
                'current_stock' => 20,
                'is_active' => true,
                'specifications' => [
                    'material' => 'Besi',
                    'usage' => 'Pengering piring',
                ],
            ],
            [
                'category' => 'Kamar Mandi & Laundry',
                'sku' => 'KOT-KM-006',
                'name' => 'Keranjang Laundry Lipat',
                'current_stock' => 30,
                'is_active' => true,
                'specifications' => [
                    'material' => 'Kain oxford',
                    'feature' => 'Foldable',
                    'usage' => 'Laundry',
                ],
            ],
            [
                'category' => 'Peralatan Kebersihan',
                'sku' => 'KOT-KB-007',
                'name' => 'Sapu dan Pengki Set',
                'current_stock' => 28,
                'is_active' => true,
                'specifications' => [
                    'material' => 'Plastik dan serat',
                    'usage' => 'Membersihkan lantai',
                ],
            ],
            [
                'category' => 'Outdoor Living',
                'sku' => 'KOT-OL-008',
                'name' => 'Rak Sepatu Outdoor',
                'current_stock' => 14,
                'is_active' => true,
                'specifications' => [
                    'material' => 'Besi',
                    'usage' => 'Area luar rumah',
                ],
            ],
            [
                'category' => 'Travel',
                'sku' => 'KOT-TV-009',
                'name' => 'Tas Travel Lipat',
                'current_stock' => 22,
                'is_active' => true,
                'specifications' => [
                    'material' => 'Polyester',
                    'feature' => 'Ringan dan lipat',
                    'usage' => 'Perjalanan',
                ],
            ],
            [
                'category' => 'Penawaran',
                'sku' => 'KOT-PN-010',
                'name' => 'Paket Hemat Kotakin',
                'current_stock' => 10,
                'is_active' => true,
                'specifications' => [
                    'feature' => 'Bundling promo',
                    'usage' => 'Produk unggulan',
                ],
            ],
        ];

        foreach ($products as $product) {
            $categoryId = $categoryIds[$product['category']] ?? null;

            if (! $categoryId) {
                continue;
            }

            Product::query()->updateOrCreate(
                ['sku' => $product['sku']],
                [
                    'id' => (string) Str::uuid(),
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                    'category_id' => $categoryId,
                    'name' => $product['name'],
                    'current_stock' => $product['current_stock'],
                    'is_active' => $product['is_active'],
                    'specifications' => json_encode($product['specifications']),
                ]
            );
        }
    }
}
