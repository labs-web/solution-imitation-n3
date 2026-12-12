<?php

namespace Tests\Unit;

use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleServiceTest extends TestCase
{
    use RefreshDatabase;

    private ArticleService $articleService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->articleService = new ArticleService();
    }

    public function test_it_returns_published_article_when_found(): void
    {
        $article = Article::factory()->create([
            'title' => 'Article Test',
            'is_published' => true,
            'published_at' => now()->subHour(),
        ]);

        $result = $this->articleService->getPublishedArticleOrFail($article->id);

        $this->assertSame('Article Test', $result->title);
    }

    public function test_it_throws_exception_when_article_is_missing_or_unpublished(): void
    {
        $draft = Article::factory()->draft()->create();

        $this->expectException(ModelNotFoundException::class);
        $this->articleService->getPublishedArticleOrFail($draft->id);
    }

    public function test_it_throws_exception_when_article_id_does_not_exist(): void
    {
        $this->expectException(ModelNotFoundException::class);
        $this->articleService->getPublishedArticleOrFail(999999);
    }

    public function test_it_lists_only_published_articles_ordered_by_latest(): void
    {
        $older = Article::factory()->create([
            'title' => 'Ancien Article',
            'published_at' => now()->subDays(5),
        ]);
        $newer = Article::factory()->create([
            'title' => 'Nouvel Article',
            'published_at' => now()->subDay(),
        ]);
        Article::factory()->draft()->create([
            'title' => 'Brouillon Caché',
        ]);

        $paginator = $this->articleService->listPublishedArticles(9);

        $this->assertSame(2, $paginator->total());
        $this->assertSame($newer->id, $paginator->items()[0]->id);
        $this->assertSame($older->id, $paginator->items()[1]->id);
    }

    public function test_it_calculates_reading_time_at_200_words_per_minute(): void
    {
        $shortContent = implode(' ', array_fill(0, 50, 'laravel'));
        $longContent = implode(' ', array_fill(0, 450, 'laravel'));

        $this->assertSame(1, $this->articleService->calculateReadingTime($shortContent));
        $this->assertSame(3, $this->articleService->calculateReadingTime($longContent));
    }
}
