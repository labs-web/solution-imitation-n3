<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleViewsAndReadingTimeTest extends TestCase
{
    use RefreshDatabase;

    public function test_visiting_published_article_increments_views_count(): void
    {
        $article = Article::factory()->create(['views_count' => 10]);

        $response = $this->get(route('articles.show', $article->id));

        $response->assertStatus(200);
        $response->assertSee('11 vue(s)');
        $this->assertSame(11, $article->fresh()->views_count);
    }

    public function test_author_dashboard_displays_aggregated_view_and_status_stats(): void
    {
        $author = User::factory()->create();
        Article::factory()->create(['user_id' => $author->id, 'views_count' => 30]);
        Article::factory()->create(['user_id' => $author->id, 'views_count' => 15]);
        Article::factory()->inReview()->create(['user_id' => $author->id]);

        $response = $this->actingAs($author)->get('/dashboard/articles');

        $response->assertStatus(200);
        $response->assertSee('45');
        $response->assertSee('Total vues');
    }

    public function test_updating_article_content_recalculates_reading_time(): void
    {
        $author = User::factory()->create();
        $category = Category::factory()->create();
        $article = Article::factory()->draft()->create([
            'user_id' => $author->id,
            'category_id' => $category->id,
            'reading_time' => 1,
        ]);

        $this->actingAs($author)->put('/dashboard/articles/' . $article->id, [
            'title' => 'Long Article',
            'category_id' => $category->id,
            'excerpt' => 'Résumé.',
            'content' => implode(' ', array_fill(0, 620, 'laravel')),
        ])->assertRedirect(route('dashboard.articles.index'));

        $this->assertSame(4, $article->fresh()->reading_time);
    }
}
