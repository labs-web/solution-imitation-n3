<?php

namespace Database\Seeders;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Seed realistic articles across editorial statuses with categories, authors and tags.
     */
    public function run(): void
    {
        $categoriesBySlug = Category::query()->pluck('id', 'slug');
        $usersByEmail = User::query()->pluck('id', 'email');
        $tagsBySlug = Tag::query()->pluck('id', 'slug');

        $articles = [
            [
                'category_slug' => 'entretiens',
                'author_email' => 'sara@solicode.ma',
                'tag_slugs' => ['laravel-13', 'phpunit'],
                'title' => 'Comment réussir son premier test technique Laravel en ESN',
                'slug' => 'reussir-premier-test-technique-laravel-esn',
                'excerpt' => 'Retour concret sur les épreuves techniques rencontrées en recrutement : architecture en couches, validation FormRequest et clarté des réponses.',
                'content' => "Lors de mes premiers entretiens techniques à Tanger, les recruteurs ont surtout évalué ma capacité à expliquer mes choix d'architecture.\n\nNe vous contentez pas de coder vite : montrez pourquoi vous séparez le contrôleur du service métier, comment vous protégez vos données avec MySQL, et comment vous écrivez vos premiers tests PHPUnit.\n\nLa rigueur et la simplicité du code font toujours la différence lors d'un live coding de 40 minutes.",
                'author_name' => 'Sara Benjelloun',
                'reading_time' => 5,
                'views_count' => 142,
                'is_published' => true,
                'status' => ArticleStatus::Published->value,
                'rejection_reason' => null,
                'published_at' => now()->subDays(2),
            ],
            [
                'category_slug' => 'architecture',
                'author_email' => 'yassine@solicode.ma',
                'tag_slugs' => ['laravel-13', 'eloquent', 'phpunit'],
                'title' => 'Architecture 2 couches (Contrôleur mince et Service) sous Laravel 13',
                'slug' => 'architecture-deux-couches-controleur-mince-service-laravel-13',
                'excerpt' => 'Guide pratique pour sortir la logique métier des contrôleurs HTTP et rendre vos services faciles à tester avec PHPUnit.',
                'content' => "Un contrôleur HTTP doit rester mince : il reçoit la requête, appelle un service métier, puis retourne une vue Blade ou du JSON.\n\nEn plaçant la logique dans une classe Service reliée directement à Eloquent, vous gardez un code simple à comprendre et à maintenir.\n\nCette séparation rend aussi les tests unitaires rapides et fiables dès le premier sprint.",
                'author_name' => 'Yassine Chami',
                'reading_time' => 6,
                'views_count' => 98,
                'is_published' => true,
                'status' => ArticleStatus::Published->value,
                'rejection_reason' => null,
                'published_at' => now()->subDays(5),
            ],
            [
                'category_slug' => 'carriere',
                'author_email' => 'amina@solicode.ma',
                'tag_slugs' => ['laravel-13'],
                'title' => 'Préparer son stage de fin de formation : les 5 erreurs à éviter',
                'slug' => 'preparer-stage-fin-formation-erreurs-eviter',
                'excerpt' => 'Conseils pratiques issus du terrain pour décrocher un stage solide : portfolio déployé, Git propre et communication claire.',
                'content' => "Beaucoup d'apprenants envoient des CV sans lien vers un dépôt Git propre ou sans README clair.\n\nAvant de postuler, vérifiez que chaque projet contient des instructions d'installation simples, des migrations fonctionnelles et une interface responsive lisible sur mobile.\n\nUn projet modeste mais bien fini et testé convainc beaucoup plus qu'un projet complexe inachevé.",
                'author_name' => 'Amina El Idrissi',
                'reading_time' => 4,
                'views_count' => 76,
                'is_published' => true,
                'status' => ArticleStatus::Published->value,
                'rejection_reason' => null,
                'published_at' => now()->subDays(8),
            ],
            [
                'category_slug' => 'architecture',
                'author_email' => 'omar@solicode.ma',
                'tag_slugs' => ['mysql', 'eloquent'],
                'title' => 'Pourquoi MySQL reste indispensable dans nos projets web',
                'slug' => 'pourquoi-mysql-indispensable-projets-web',
                'excerpt' => 'Comprendre l\'intégrité référentielle, les index et les migrations déclaratives Laravel sur une base MySQL 8.0.',
                'content' => "Choisir MySQL dès le début d'un projet Laravel garantit la cohérence des données grâce aux clés étrangères et aux index.\n\nAvec les migrations versionnées et les seeders, toute l'équipe partage exactement le même schéma relationnel sur chaque poste.\n\nUtiliser une base dédiée pour les tests automatisés évite aussi les mauvaises surprises entre développement local et production.",
                'author_name' => 'Omar Tazi',
                'reading_time' => 4,
                'views_count' => 64,
                'is_published' => true,
                'status' => ArticleStatus::Published->value,
                'rejection_reason' => null,
                'published_at' => now()->subDays(12),
            ],
            [
                'category_slug' => 'laravel',
                'author_email' => 'salma@solicode.ma',
                'tag_slugs' => ['preline-ui', 'alpine-js'],
                'title' => 'Construire une interface claire avec Tailwind CSS et Preline UI',
                'slug' => 'construire-interface-claire-tailwind-preline-ui',
                'excerpt' => 'Comment assembler des cartes d\'articles responsives et accessibles sans écrire de CSS complexe.',
                'content' => "Tailwind CSS combiné à Preline UI permet de bâtir rapidement des écrans propres, accessibles et adaptés aux mobiles.\n\nEn gardant des composants réutilisables dans Blade et une palette cohérente, le design reste homogène d'un sprint à l'autre.\n\nPensez toujours à vérifier les contrastes WCAG AA et l'affichage sur écran étroit.",
                'author_name' => 'Salma Berrada',
                'reading_time' => 3,
                'views_count' => 53,
                'is_published' => true,
                'status' => ArticleStatus::Published->value,
                'rejection_reason' => null,
                'published_at' => now()->subDays(15),
            ],
            [
                'category_slug' => 'laravel',
                'author_email' => 'sara@solicode.ma',
                'tag_slugs' => ['laravel-13', 'mysql'],
                'title' => 'Brouillon : Retour sur la mise en production Nginx (En cours)',
                'slug' => 'brouillon-retour-mise-en-production-nginx',
                'excerpt' => 'Article en cours de rédaction, non encore visible sur le site public.',
                'content' => "Ce contenu est un brouillon interne qui ne doit pas apparaître sur la page d'accueil ni être accessible via son URL publique.",
                'author_name' => 'Sara Benjelloun',
                'reading_time' => 2,
                'views_count' => 0,
                'is_published' => false,
                'status' => ArticleStatus::Draft->value,
                'rejection_reason' => 'Ajoutez un exemple de fichier nginx.conf avant de soumettre à nouveau.',
                'published_at' => null,
            ],
            [
                'category_slug' => 'laravel',
                'author_email' => 'sara@solicode.ma',
                'tag_slugs' => ['phpunit', 'mysql'],
                'title' => 'Tester ses migrations MySQL avec PHPUnit RefreshDatabase',
                'slug' => 'en-relecture-tests-phpunit-refreshdatabase',
                'excerpt' => 'Article soumis à relecture dans /admin/moderation pour tester la publication ou le renvoi.',
                'content' => "Le trait RefreshDatabase permet de rejouer vos migrations sur MySQL de test avant chaque scénario.\n\nVous évitez ainsi les effets de bord entre tests Unit et tests Feature.",
                'author_name' => 'Sara Benjelloun',
                'reading_time' => 1,
                'views_count' => 0,
                'is_published' => false,
                'status' => ArticleStatus::Review->value,
                'rejection_reason' => null,
                'published_at' => null,
            ],
        ];

        foreach ($articles as $data) {
            $categorySlug = $data['category_slug'];
            $authorEmail = $data['author_email'];
            $tagSlugs = $data['tag_slugs'];
            unset($data['category_slug'], $data['author_email'], $data['tag_slugs']);

            $data['category_id'] = $categoriesBySlug[$categorySlug] ?? null;
            $data['user_id'] = $usersByEmail[$authorEmail] ?? null;

            $article = Article::query()->updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            $tagIds = collect($tagSlugs)
                ->map(fn (string $slug) => $tagsBySlug[$slug] ?? null)
                ->filter()
                ->values()
                ->all();

            $article->tags()->sync($tagIds);
        }
    }
}
