<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => '株式会社アルファ商事',
                'phone' => '03-1234-5678',
                'email' => 'info@alpha-example.com',
                'address' => '東京都中央区1-2-3',
            ],
            [
                'name' => 'ベータ流通株式会社',
                'phone' => '06-2345-6789',
                'email' => 'contact@beta-example.com',
                'address' => '大阪府大阪市北区4-5-6',
            ],
            [
                'name' => 'ガンマ資材株式会社',
                'phone' => '078-345-6789',
                'email' => 'sales@gamma-example.com',
                'address' => '兵庫県神戸市中央区7-8-9',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
