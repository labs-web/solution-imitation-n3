<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Seed realistic articles for the Blog des Lauréats.
     */
    public function run(): void
    {
        $categoriesBySlug = Category::query()->pluck('id', 'slug');

        $articles = [
            [
                'category_slug' => 'entretiens',
                'title' => 'Comment réussir son premier test technique Laravel en ESN',
                'slug' => 'reussir-premier-test-technique-laravel-esn',
                'excerpt' => 'Retour concret sur les épreuves techniques rencontrées en recrutement : architecture en couches, validation FormRequest et clarté des réponses.',
                'content' => "Lors de mes premiers entretiens techniques à Tanger, les recruteurs ont surtout évalué ma capacité à expliquer mes choix d'architecture.\n\nNe vous contentez pas de coder vite : montrez pourquoi vous séparez le contrôleur du service métier, comment vous protégez vos données avec MySQL, et comment vous écrivez vos premiers tests PHPUnit.\n\nLa rigueur et la simplicité du code font toujours la différence lors d'un live coding de 40 minutes.",
                'author_name' => 'Sara Benjelloun',
                'reading_time' => 5,
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'category_slug' => 'architecture',
                'title' => 'Architecture 2 couches (Contrôleur mince et Service) sous Laravel 13',
                'slug' => 'architecture-deux-couches-controleur-mince-service-laravel-13',
                'excerpt' => 'Guide pratique pour sortir la logique métier des contrôleurs HTTP et rendre vos services faciles à tester avec PHPUnit.',
                'content' => "Un contrôleur HTTP doit rester mince : il reçoit la requête, appelle un service métier, puis retourne une vue Blade ou du JSON.\n\nEn plaçant la logique dans une classe Service et un contrat Repository, vous pouvez changer de source de données sans modifier les routes ni les vues.\n\nCette séparation rend aussi les tests unitaires rapides et fiables dès le premier sprint.",
                'author_name' => 'Yassine Chami',
                'reading_time' => 6,
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'category_slug' => 'carriere',
                'title' => 'Préparer son stage de fin de formation : les 5 erreurs à éviter',
                'slug' => 'preparer-stage-fin-formation-erreurs-eviter',
                'excerpt' => 'Conseils pratiques issus du terrain pour décrocher un stage solide : portfolio déployé, Git propre et communication claire.',
                'content' => "Beaucoup d'apprenants envoient des CV sans lien vers un dépôt Git propre ou sans README clair.\n\nAvant de postuler, vérifiez que chaque projet contient des instructions d'installation simples, des migrations fonctionnelles et une interface responsive lisible sur mobile.\n\nUn projet modeste mais bien fini et testé convainc beaucoup plus qu'un projet complexe inachevé.",
                'author_name' => 'Amina El Idrissi',
                'reading_time' => 4,
                'is_published' => true,
                'published_at' => now()->subDays(8),
            ],
            [
                'category_slug' => 'architecture',
                'title' => 'Pourquoi MySQL reste indispensable dans nos projets web',
                'slug' => 'pourquoi-mysql-indispensable-projets-web',
                'excerpt' => 'Comprendre l\'intégrité référentielle, les index et les migrations déclaratives Laravel sur une base MySQL 8.0.',
                'content' => "Choisir MySQL dès le début d'un projet Laravel garantit la cohérence des données grâce aux clés étrangères et aux index.\n\nAvec les migrations versionnées et les seeders, toute l'équipe partage exactement le même schéma relationnel sur chaque poste.\n\nUtiliser une base dédiée pour les tests automatisés évite aussi les mauvaises surprises entre développement local et production.",
                'author_name' => 'Omar Tazi',
                'reading_time' => 4,
                'is_published' => true,
                'published_at' => now()->subDays(12),
            ],
            [
                'category_slug' => 'laravel',
                'title' => 'Construire une interface claire avec Tailwind CSS et Preline UI',
                'slug' => 'construire-interface-claire-tailwind-preline-ui',
                'excerpt' => 'Comment assembler des cartes d\'articles responsives et accessibles sans écrire de CSS complexe.',
                'content' => "Tailwind CSS combiné à Preline UI permet de bâtir rapidement des écrans propres, accessibles et adaptés aux mobiles.\n\nEn gardant des composants réutilisables dans Blade et une palette cohérente, le design reste homogène d'un sprint à l'autre.\n\nPensez toujours à vérifier les contrastes WCAG AA et l'affichage sur écran étroit.",
                'author_name' => 'Salma Berrada',
                'reading_time' => 3,
                'is_published' => true,
                'published_at' => now()->subDays(15),
            ],
            [
                'category_slug' => 'laravel',
                'title' => 'Brouillon : Retour sur la mise en production Nginx (En cours)',
                'slug' => 'brouillon-retour-mise-en-production-nginx',
                'excerpt' => 'Article en cours de rédaction, non encore visible sur le site public.',
                'content' => "Ce contenu est un brouillon interne qui ne doit pas apparaître sur la page d'accueil ni être accessible via son URL publique.",
                'author_name' => 'Sara Benjelloun',
                'reading_time' => 2,
                'is_published' => false,
                'published_at' => null,
            ],
        ];

        foreach ($articles as $article) {
            $categorySlug = $article['category_slug'];
            unset($article['category_slug']);
            $article['category_id'] = $categoriesBySlug[$categorySlug] ?? null;

            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}
