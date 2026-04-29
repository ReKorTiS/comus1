<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@prof.ru',
            'password' => Hash::make('1111'),
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'User1',
            'email' => 'user1@prof.ru',
            'password' => Hash::make('1111'),
            'is_admin' => false,
        ]);

        User::create([
            'name' => 'User2',
            'email' => 'user2@prof.ru',
            'password' => Hash::make('1111'),
            'is_admin' => false,
        ]);

        Category::factory(20)->create();
        Post::factory(100)->create();
    }
}