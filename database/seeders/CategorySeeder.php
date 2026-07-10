<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'PO Produk',         'is_po_product' => true,  'budget' => 100_000_000],
            ['name' => 'Operasional',        'is_po_product' => false, 'budget' => 50_000_000],
            ['name' => 'Perjalanan Dinas',   'is_po_product' => false, 'budget' => 30_000_000],
            ['name' => 'Pelatihan',          'is_po_product' => false, 'budget' => 20_000_000],
            ['name' => 'Pemeliharaan',       'is_po_product' => false, 'budget' => 15_000_000],
            ['name' => 'Perlengkapan Kantor','is_po_product' => false, 'budget' => 10_000_000],
        ];

        foreach ($categories as $cat) {
            $category = Category::firstOrCreate(
                ['name' => $cat['name']],
                ['is_po_product' => $cat['is_po_product']]
            );

            Budget::firstOrCreate(
                ['category_id' => $category->id],
                [
                    'budget'           => $cat['budget'],
                    'used_budget'      => 0,
                    'remaining_budget' => $cat['budget'],
                ]
            );
        }
    }
}
