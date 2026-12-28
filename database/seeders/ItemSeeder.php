<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryIds = Category::pluck('id')->all();
        $supplierIds = Supplier::pluck('id')->all();

        for ($i = 1; $i <= 20; $i++) {
            Item::create([
                'item_code' => sprintf('ITM-%04d', $i),
                'name' => 'サンプル商品 ' . $i,
                'category_id' => $categoryIds[($i - 1) % count($categoryIds)],
                'supplier_id' => $supplierIds[($i - 1) % count($supplierIds)],
                'price' => $i * 500,
                'stock' => 0, // StockMovementSeeder で入出庫履歴と合わせて更新する
                'reorder_point' => 10,
                'description' => 'サンプル商品 ' . $i . ' の説明文です。',
            ]);
        }
    }
}
