<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a test user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create some test posts
        Post::create([
            'title' => 'First Test Post',
            'description' => 'This is the description for the first test post. It has more than 10 characters.',
            'created_by' => 'John Doe',
        ]);

        Post::create([
            'title' => 'Second Test Post',
            'description' => 'This is another test post description with sufficient length to meet validation requirements.',
            'created_by' => 'Jane Smith',
        ]);

        Post::create([
            'title' => 'Laravel API Post',
            'description' => 'This post will be used to test the API endpoints and authentication features.',
            'created_by' => 'Admin User',
        ]);
    }
}
