<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Seed common technical tags for articles.
     */
    public function run(): void
    {
        $tags = [
            ['name' => 'Laravel 13', 'slug' => 'laravel-13'],
            ['name' => 'Eloquent', 'slug' => 'eloquent'],
            ['name' => 'PHPUnit', 'slug' => 'phpunit'],
            ['name' => 'MySQL', 'slug' => 'mysql'],
            ['name' => 'Preline UI', 'slug' => 'preline-ui'],
            ['name' => 'Alpine.js', 'slug' => 'alpine-js'],
        ];

        foreach ($tags as $tag) {
            Tag::query()->updateOrCreate(
                ['slug' => $tag['slug']],
                $tag
            );
        }
    }
}
