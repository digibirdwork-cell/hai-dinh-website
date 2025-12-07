<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = ['Nhật ký viết lách', 'Tản văn', 'Review sách', 'Truyện ngắn'];
        foreach ($categories as $category) {
            \App\Models\Category::firstOrCreate(['slug' => \Illuminate\Support\Str::slug($category)], ['name' => $category]);
        }
        \App\Models\Post::factory(20)->create();
        \App\Models\Book::factory(5)->create();
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
