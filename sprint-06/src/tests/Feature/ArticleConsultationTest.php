<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleConsultationTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_only_published_articles(): void
    {
        $published = Article::factory()->create([
            'title' => 'Article Publié Visible',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        $draft = Article::factory()->draft()->create([
            'title' => 'Brouillon Masqué',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee($published->title);
        $response->assertDontSee($draft->title);
    }

    public function test_visitor_can_read_a_published_article_detail_page(): void
    {
        $article = Article::factory()->create([
            'title' => 'Comprendre Architecture Couches',
            'author_name' => 'Sara Benjelloun',
            'reading_time' => 5,
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        $response = $this->get(route('articles.show', $article->id));

        $response->assertStatus(200);
        $response->assertSee('Comprendre Architecture Couches');
        $response->assertSee('Sara Benjelloun');
        $response->assertSee('5 min de lecture');
        $response->assertSee('Partager sur LinkedIn');
        $response->assertSee('Partager sur X');
    }

    public function test_unpublished_article_returns_404(): void
    {
        $draft = Article::factory()->draft()->create([
            'title' => 'Article Non Publié',
        ]);

        $response = $this->get('/articles/' . $draft->id);

        $response->assertStatus(404);
    }

    public function test_unknown_article_id_returns_404(): void
    {
        $response = $this->get('/articles/999999');

        $response->assertStatus(404);
    }
}
