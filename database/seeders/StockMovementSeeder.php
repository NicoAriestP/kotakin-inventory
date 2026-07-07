<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StockMovementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminId = User::query()->where('name', 'Admin')->value('id');

        $productIds = Product::query()
            ->pluck('id', 'sku')
            ->all();

        $movements = [
            [
                'sku' => 'KOT-RT-001',
                'type' => 'in',
                'quantity' => 40,
                'reference_number' => 'RCV-250701-001',
                'document_path' => null,
            ],
            [
                'sku' => 'KOT-RS-002',
                'type' => 'in',
                'quantity' => 25,
                'reference_number' => 'RCV-250701-002',
                'document_path' => null,
            ],
            [
                'sku' => 'KOT-RS-003',
                'type' => 'out',
                'quantity' => 6,
                'reference_number' => 'SAL-250701-003',
                'document_path' => null,
            ],
            [
                'sku' => 'KOT-RT-004',
                'type' => 'in',
                'quantity' => 18,
                'reference_number' => 'RCV-250701-004',
                'document_path' => null,
            ],
            [
                'sku' => 'KOT-DP-005',
                'type' => 'adjustment',
                'quantity' => 2,
                'reference_number' => 'ADJ-250701-005',
                'document_path' => null,
            ],
            [
                'sku' => 'KOT-KM-006',
                'type' => 'out',
                'quantity' => 4,
                'reference_number' => 'SAL-250701-006',
                'document_path' => null,
            ],
            [
                'sku' => 'KOT-KB-007',
                'type' => 'in',
                'quantity' => 30,
                'reference_number' => 'RCV-250701-007',
                'document_path' => null,
            ],
            [
                'sku' => 'KOT-OL-008',
                'type' => 'out',
                'quantity' => 3,
                'reference_number' => 'SAL-250701-008',
                'document_path' => null,
            ],
            [
                'sku' => 'KOT-TV-009',
                'type' => 'in',
                'quantity' => 16,
                'reference_number' => 'RCV-250701-009',
                'document_path' => null,
            ],
            [
                'sku' => 'KOT-PN-010',
                'type' => 'adjustment',
                'quantity' => 1,
                'reference_number' => 'ADJ-250701-010',
                'document_path' => null,
            ],
        ];

        foreach ($movements as $movement) {
            $productId = $productIds[$movement['sku']] ?? null;

            if (! $productId) {
                continue;
            }

            StockMovement::query()->updateOrCreate(
                [
                    'product_id' => $productId,
                    'reference_number' => $movement['reference_number'],
                ],
                [
                    'id' => (string) Str::uuid(),
                    'created_by' => $adminId,
                    'type' => $movement['type'],
                    'quantity' => $movement['quantity'],
                    'document_path' => $movement['document_path'],
                ]
            );
        }
    }
}
