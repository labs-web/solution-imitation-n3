<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with ready-to-test accounts and content.
     */
    public function run(): void
    {
        $accounts = [
            [
                'email' => 'karim@solicode.ma',
                'name' => 'Karim Mansouri',
                'role' => UserRole::Admin->value,
                'promotion' => 'Formateur Référent',
                'bio' => 'Formateur coordinateur et modérateur éditorial du Blog des Lauréats à Solicode Tanger.',
                'linkedin_url' => 'https://linkedin.com/in/karim-mansouri',
                'github_url' => 'https://github.com/karimmansouri',
            ],
            [
                'email' => 'sara@solicode.ma',
                'name' => 'Sara Benjelloun',
                'role' => UserRole::Laureate->value,
                'promotion' => 'Promo 2025',
                'bio' => 'Développeuse Full-Stack Laravel passionnée par la qualité logicielle et les tests PHPUnit.',
                'linkedin_url' => 'https://linkedin.com/in/sara-benjelloun',
                'github_url' => 'https://github.com/sarabenjelloun',
            ],
            [
                'email' => 'yassine@solicode.ma',
                'name' => 'Yassine Chami',
                'role' => UserRole::Laureate->value,
                'promotion' => 'Promo 2024',
                'bio' => 'Ingénieur Backend PHP / Laravel spécialisé en architecture applicative et APIs REST.',
                'linkedin_url' => 'https://linkedin.com/in/yassine-chami',
                'github_url' => 'https://github.com/yassinechami',
            ],
            [
                'email' => 'amina@solicode.ma',
                'name' => 'Amina El Idrissi',
                'role' => UserRole::Moderator->value,
                'promotion' => 'Promo 2025',
                'bio' => 'Développeuse Web & UI, mentor auprès des apprenants en recherche de premier stage.',
                'linkedin_url' => 'https://linkedin.com/in/amina-elidrissi',
                'github_url' => 'https://github.com/aminaelidrissi',
            ],
            [
                'email' => 'omar@solicode.ma',
                'name' => 'Omar Tazi',
                'role' => UserRole::Laureate->value,
                'promotion' => 'Promo 2023',
                'bio' => 'Spécialiste bases de données MySQL et optimisation de requêtes Eloquent.',
                'linkedin_url' => 'https://linkedin.com/in/omar-tazi',
                'github_url' => 'https://github.com/omartazi',
            ],
            [
                'email' => 'salma@solicode.ma',
                'name' => 'Salma Berrada',
                'role' => UserRole::Laureate->value,
                'promotion' => 'Promo 2024',
                'bio' => 'Développeuse Front-End Tailwind CSS, Preline UI et Alpine.js.',
                'linkedin_url' => 'https://linkedin.com/in/salma-berrada',
                'github_url' => 'https://github.com/salmaberrada',
            ],
            [
                'email' => 'nouveau@solicode.ma',
                'name' => 'Youssef Alami',
                'role' => UserRole::Student->value,
                'promotion' => null,
                'bio' => 'Apprenant en cours d\'inscription (profil sans promotion pour tester le middleware).',
                'linkedin_url' => null,
                'github_url' => null,
            ],
        ];

        foreach ($accounts as $account) {
            User::query()->updateOrCreate(
                ['email' => $account['email']],
                array_merge($account, ['password' => Hash::make('password')])
            );
        }

        $this->call([
            CategorySeeder::class,
            TagSeeder::class,
            ArticleSeeder::class,
        ]);
    }
}
