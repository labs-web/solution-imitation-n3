<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeFilteringTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_carousel_with_latest_three_published_articles(): void
    {
        $category = Category::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
        Article::factory()->create([
            'category_id' => $category->id,
            'title' => 'Article Plus Ancien Hors Carrousel',
            'published_at' => now()->subDays(10),
        ]);
        Article::factory()->create([
            'category_id' => $category->id,
            'title' => 'Article Récent Un',
            'published_at' => now()->subDays(3),
        ]);
        Article::factory()->create([
            'category_id' => $category->id,
            'title' => 'Article Récent Deux',
            'published_at' => now()->subDays(2),
        ]);
        Article::factory()->create([
            'category_id' => $category->id,
            'title' => 'Article Récent Trois',
            'published_at' => now()->subDay(),
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('À la une — Derniers articles publiés');
        $response->assertSee('Article Récent Trois');
        $response->assertSee('Article Récent Deux');
        $response->assertSee('Article Récent Un');
    }

    public function test_home_page_filters_articles_by_category_slug(): void
    {
        $laravel = Category::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
        $carriere = Category::factory()->create(['name' => 'Carrière', 'slug' => 'carriere']);

        Article::factory()->create([
            'category_id' => $laravel->id,
            'title' => 'Guide Eloquent Laravel 13',
        ]);
        Article::factory()->create([
            'category_id' => $carriere->id,
            'title' => 'Réussir Son Stage',
        ]);

        $response = $this->get('/?category=laravel');

        $response->assertStatus(200);
        $response->assertSee('Guide Eloquent Laravel 13');
        $response->assertSee('1 article(s)');
    }

    public function test_empty_category_filter_shows_empty_state_with_reset_link(): void
    {
        Category::factory()->create(['name' => 'DevOps', 'slug' => 'devops']);

        $response = $this->get('/?category=devops');

        $response->assertStatus(200);
        $response->assertSee('Aucun article publié dans cette catégorie pour le moment.');
        $response->assertSee('Voir tous les articles');
    }
}
