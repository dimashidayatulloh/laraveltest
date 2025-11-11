<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $categories = Category::all();

        foreach (range(1, 5) as $i) {
            Post::create([
                'user_id' => $users->random()->id,
                'category_id' => $categories->random()->id,
                'title' => "Post Example $i",
                'slug' => Str::slug("Post Example $i"),
                'excerpt' => "Excerpt for Post $i",
                'body' => "This is the body content for Post $i.",
            ]);
        }
    }
}
