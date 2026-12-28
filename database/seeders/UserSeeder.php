<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'テストユーザー1',
                'email' => 'example1@example.com',
                'password' => Hash::make('p12345678'),
            ],
            [
                'name' => 'テストユーザー2',
                'email' => 'example2@example.com',
                'password' => Hash::make('p12345678'),
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}