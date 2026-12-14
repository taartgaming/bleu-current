<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use Illuminate\Database\Seeder;

class BlogCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Impact report', 'slug' => 'impact-report', 'illustration' => 'beach',
                'description' => 'Real results from real cleanups. See exactly what your donations removed from our beaches and the ocean.'],
            ['name' => 'Ocean life', 'slug' => 'ocean-life', 'illustration' => 'underwater',
                'description' => 'The animals and places your donations help protect.'],
            ['name' => 'Events', 'slug' => 'events', 'illustration' => 'boat',
                'description' => 'Cleanups and meetups you can join.'],
            ['name' => 'Tips', 'slug' => 'tips', 'illustration' => 'sunset',
                'description' => 'Small habits that keep plastic out of the ocean.'],
        ];

        foreach ($categories as $category) {
            BlogCategory::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
