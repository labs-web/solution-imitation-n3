<?php

namespace Tests\Unit;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Services\ArticleStateService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleStateServiceTest extends TestCase
{
    use RefreshDatabase;

    private ArticleStateService $stateService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->stateService = new ArticleStateService();
    }

    public function test_it_transitions_draft_to_review_then_published_then_archived_and_reopens(): void
    {
        $article = Article::factory()->draft()->create([
            'rejection_reason' => 'Ancien motif à nettoyer',
        ]);

        $inReview = $this->stateService->submitForReview($article);
        $this->assertSame(ArticleStatus::Review, $inReview->status);
        $this->assertNull($inReview->rejection_reason);

        $published = $this->stateService->publish($inReview);
        $this->assertSame(ArticleStatus::Published, $published->status);
        $this->assertTrue($published->is_published);
        $this->assertNotNull($published->published_at);

        $archived = $this->stateService->archive($published);
        $this->assertSame(ArticleStatus::Archived, $archived->status);
        $this->assertFalse($archived->is_published);

        $reopened = $this->stateService->reopenAsDraft($archived);
        $this->assertSame(ArticleStatus::Draft, $reopened->status);
    }

    public function test_it_rejects_review_article_to_draft_with_reason(): void
    {
        $article = Article::factory()->inReview()->create();

        $rejected = $this->stateService->reject($article, 'Merci de détailler les tests PHPUnit.');

        $this->assertSame(ArticleStatus::Draft, $rejected->status);
        $this->assertFalse($rejected->is_published);
        $this->assertSame('Merci de détailler les tests PHPUnit.', $rejected->rejection_reason);
    }

    public function test_it_blocks_rejection_without_reason(): void
    {
        $article = Article::factory()->inReview()->create();

        $this->expectException(DomainException::class);
        $this->stateService->reject($article, '   ');
    }

    public function test_it_blocks_direct_draft_to_published_transition(): void
    {
        $article = Article::factory()->draft()->create();

        $this->expectException(DomainException::class);
        $this->stateService->publish($article);
    }

    public function test_it_blocks_archived_to_published_transition(): void
    {
        $article = Article::factory()->archived()->create();

        $this->expectException(DomainException::class);
        $this->stateService->publish($article);
    }
}
