<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Portfolio;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@ryanhakimportfolio.com'],
            [
                'name' => 'Ryan Hakim',
                'password' => bcrypt('admin123'),
                'is_admin' => true,
            ]
        );

        // Seed portfolio items from existing images
        $portfolios = [
            [
                'title' => 'Poster Design #1',
                'category' => 'Poster',
                'description' => 'Desain poster kreatif dengan komposisi visual yang menarik',
                'image' => 'Porto-1.jpeg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Poster Design #2',
                'category' => 'Poster',
                'description' => 'Poster dengan layout modern dan tipografi yang eye-catching',
                'image' => 'Porto-2.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Poster Design #3',
                'category' => 'Poster',
                'description' => 'Desain poster dengan kombinasi warna yang harmonis',
                'image' => 'Porto-3.png',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Poster Design #4',
                'category' => 'Poster',
                'description' => 'Poster promosi dengan elemen grafis yang dinamis',
                'image' => 'Porto-4.jpeg',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Poster Design #5',
                'category' => 'Poster',
                'description' => 'Desain poster minimalis dengan pesan yang kuat',
                'image' => 'Porto-5.jpeg',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Character Design',
                'category' => 'Character Design',
                'description' => 'Desain karakter 3D dengan detail dan ekspresi yang unik',
                'image' => 'Porto-6.jpg',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'title' => 'Photography',
                'category' => 'Photography',
                'description' => 'Fotografi artistik dengan komposisi dan pencahayaan yang memukau',
                'image' => 'Porto-7.jpeg',
                'sort_order' => 7,
                'is_active' => true,
            ],
        ];

        foreach ($portfolios as $portfolio) {
            Portfolio::updateOrCreate(
                ['image' => $portfolio['image']],
                $portfolio
            );
        }
    }
}
