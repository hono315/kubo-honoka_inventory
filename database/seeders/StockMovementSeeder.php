<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;

class StockMovementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userIds = User::pluck('id')->all();
        $items = Item::all();

        foreach ($items as $index => $item) {
            $userId = $userIds[$index % count($userIds)];

            // 1. 入庫データを作成
            $inQty = 30;
            StockMovement::create([
                'item_id' => $item->id,
                'user_id' => $userId,
                'type' => 'in',
                'quantity' => $inQty,
                'note' => '初回入庫',
                'created_at' => now()->subDays(10 - ($index % 5)),
                'updated_at' => now()->subDays(10 - ($index % 5)),
            ]);

            // 2. 出庫データを作成（4の倍数の5商品は在庫アラート対象にするため多めに出庫）
            $outQty = (($index + 1) % 4 === 0) ? 25 : 10;
            StockMovement::create([
                'item_id' => $item->id,
                'user_id' => $userId,
                'type' => 'out',
                'quantity' => $outQty,
                'note' => '通常出庫',
                'created_at' => now()->subDays(5 - ($index % 5)),
                'updated_at' => now()->subDays(5 - ($index % 5)),
            ]);

            // 3. 入庫合計 − 出庫合計 を商品の在庫数に反映（矛盾ゼロ）
            $item->update([
                'stock' => $inQty - $outQty,
            ]);
        }
    }
}
