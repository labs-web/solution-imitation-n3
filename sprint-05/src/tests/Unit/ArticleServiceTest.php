<?php

namespace Tests\Unit;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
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

    public function test_it_returns_latest_featured_published_articles(): void
    {
        Article::factory()->count(4)->create([
            'is_published' => true,
            'published_at' => now()->subDays(2),
        ]);
        $newest = Article::factory()->create([
            'title' => 'Article Vedette Récent',
            'is_published' => true,
            'published_at' => now()->subMinute(),
        ]);
        Article::factory()->draft()->create([
            'title' => 'Brouillon Exclu Carrousel',
        ]);

        $featured = $this->articleService->getFeaturedArticles(3);

        $this->assertCount(3, $featured);
        $this->assertSame($newest->id, $featured->first()->id);
        $this->assertFalse($featured->contains('title', 'Brouillon Exclu Carrousel'));
    }

    public function test_it_filters_published_articles_by_category_slug(): void
    {
        $laravel = Category::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
        $devops = Category::factory()->create(['name' => 'DevOps', 'slug' => 'devops']);

        Article::factory()->create([
            'category_id' => $laravel->id,
            'title' => 'Article Laravel 13',
        ]);
        Article::factory()->create([
            'category_id' => $devops->id,
            'title' => 'Article DevOps',
        ]);

        $filtered = $this->articleService->listPublishedArticles(9, 'laravel');

        $this->assertSame(1, $filtered->total());
        $this->assertSame('Article Laravel 13', $filtered->items()[0]->title);
    }

    public function test_it_creates_updates_and_deletes_article_with_synced_tags(): void
    {
        $user = User::factory()->create(['name' => 'Sara Benjelloun']);
        $category = Category::factory()->create();
        $tagOne = Tag::factory()->create(['name' => 'Laravel']);
        $tagTwo = Tag::factory()->create(['name' => 'PHPUnit']);

        $article = $this->articleService->createArticleForUser($user, [
            'title' => 'Nouvel Article Tags',
            'category_id' => $category->id,
            'excerpt' => 'Résumé court.',
            'content' => implode(' ', array_fill(0, 250, 'eloquent')),
            'tags' => [$tagOne->id, $tagTwo->id],
        ]);

        $this->assertSame($user->id, $article->user_id);
        $this->assertSame(ArticleStatus::Draft, $article->status);
        $this->assertFalse($article->is_published);
        $this->assertSame(2, $article->reading_time);
        $this->assertCount(2, $article->tags);

        $updated = $this->articleService->updateArticle($article, [
            'title' => 'Article Modifié',
            'category_id' => $category->id,
            'excerpt' => 'Résumé modifié.',
            'content' => 'Contenu court.',
            'tags' => [$tagTwo->id],
        ]);

        $this->assertSame(1, $updated->reading_time);
        $this->assertFalse($updated->is_published);
        $this->assertCount(1, $updated->tags);
        $this->assertSame($tagTwo->id, $updated->tags->first()->id);

        $this->articleService->deleteArticle($updated);
        $this->assertDatabaseMissing('articles', ['id' => $updated->id]);
    }

    public function test_it_filters_published_articles_by_search_and_tag(): void
    {
        $eloquentTag = Tag::factory()->create(['name' => 'Eloquent', 'slug' => 'eloquent']);
        $matching = Article::factory()->create(['title' => 'Optimiser Sanctum et Eloquent']);
        $matching->tags()->sync([$eloquentTag->id]);

        Article::factory()->create(['title' => 'Autre Article Blade']);

        $result = $this->articleService->listPublishedArticles(9, null, 'eloquent', 'Sanctum');

        $this->assertSame(1, $result->total());
        $this->assertSame($matching->id, $result->items()[0]->id);
    }
}
