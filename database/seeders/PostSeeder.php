<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\user\Post;
use Database\Factories\PostFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'LwBtT@example.com',
            'password' => bcrypt('password')
        ]);

        Post::factory(10)->create([
            'author' => $user->id
        ]);
    }
}
