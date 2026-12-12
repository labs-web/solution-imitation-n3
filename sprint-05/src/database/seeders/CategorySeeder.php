<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed default categories for the Blog des Lauréats.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Laravel',
                'slug' => 'laravel',
                'color' => 'indigo',
                'description' => 'Astuces pratiques, Eloquent, Blade, Preline UI et tests PHPUnit.',
            ],
            [
                'name' => 'Entretiens',
                'slug' => 'entretiens',
                'color' => 'sky',
                'description' => 'Retours sur les tests techniques et entretiens de recrutement.',
            ],
            [
                'name' => 'Architecture',
                'slug' => 'architecture',
                'color' => 'amber',
                'description' => 'Conception en couches, base MySQL et modélisation UML.',
            ],
            [
                'name' => 'Carrière',
                'slug' => 'carriere',
                'color' => 'emerald',
                'description' => 'Conseils pour les stages, portfolio et insertion professionnelle.',
            ],
            [
                'name' => 'DevOps',
                'slug' => 'devops',
                'color' => 'purple',
                'description' => 'Déploiement, CI/CD et configuration serveur.',
            ],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
