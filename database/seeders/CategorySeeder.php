<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            '文房具',
            'OA用品',
            '日用品',
            '食品',
            '清掃用品',
        ];

        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }
    }
}
