<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $laureates = [
            [
                'email' => 'sara@solicode.ma',
                'name' => 'Sara Benjelloun',
                'promotion' => 'Promo 2025',
                'bio' => 'Développeuse Full-Stack Laravel passionnée par la qualité logicielle et les tests PHPUnit.',
                'linkedin_url' => 'https://linkedin.com/in/sara-benjelloun',
                'github_url' => 'https://github.com/sarabenjelloun',
            ],
            [
                'email' => 'yassine@solicode.ma',
                'name' => 'Yassine Chami',
                'promotion' => 'Promo 2024',
                'bio' => 'Ingénieur Backend PHP / Laravel spécialisé en architecture applicative et APIs REST.',
                'linkedin_url' => 'https://linkedin.com/in/yassine-chami',
                'github_url' => 'https://github.com/yassinechami',
            ],
            [
                'email' => 'amina@solicode.ma',
                'name' => 'Amina El Idrissi',
                'promotion' => 'Promo 2025',
                'bio' => 'Développeuse Web & UI, mentor auprès des apprenants en recherche de premier stage.',
                'linkedin_url' => 'https://linkedin.com/in/amina-elidrissi',
                'github_url' => 'https://github.com/aminaelidrissi',
            ],
            [
                'email' => 'omar@solicode.ma',
                'name' => 'Omar Tazi',
                'promotion' => 'Promo 2023',
                'bio' => 'Spécialiste bases de données MySQL et optimisation de requêtes Eloquent.',
                'linkedin_url' => 'https://linkedin.com/in/omar-tazi',
                'github_url' => 'https://github.com/omartazi',
            ],
            [
                'email' => 'salma@solicode.ma',
                'name' => 'Salma Berrada',
                'promotion' => 'Promo 2024',
                'bio' => 'Développeuse Front-End Tailwind CSS, Preline UI et Alpine.js.',
                'linkedin_url' => 'https://linkedin.com/in/salma-berrada',
                'github_url' => 'https://github.com/salmaberrada',
            ],
        ];

        foreach ($laureates as $laureate) {
            User::query()->updateOrCreate(
                ['email' => $laureate['email']],
                array_merge($laureate, ['password' => Hash::make('password')])
            );
        }

        $this->call([
            CategorySeeder::class,
            TagSeeder::class,
            ArticleSeeder::class,
        ]);
    }
}
