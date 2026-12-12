<?php

namespace Tests\Feature;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModerationWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_promotion_is_redirected_by_active_profile_middleware(): void
    {
        $incompleteUser = User::factory()->moderator()->create(['promotion' => null]);

        $response = $this->actingAs($incompleteUser)->get('/admin/moderation');

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('error');
    }

    public function test_moderator_with_active_profile_can_publish_article_in_review(): void
    {
        $moderator = User::factory()->moderator()->create(['promotion' => 'Formateur']);
        $article = Article::factory()->inReview()->create(['title' => 'Article À Valider']);

        $this->actingAs($moderator)->get('/admin/moderation')
            ->assertStatus(200)
            ->assertSee('Article À Valider');

        $this->actingAs($moderator)
            ->post('/admin/moderation/' . $article->id . '/publish')
            ->assertRedirect(route('admin.moderation.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'status' => ArticleStatus::Published->value,
            'is_published' => 1,
        ]);

        $this->get('/')->assertSee('Article À Valider');
    }

    public function test_moderator_can_reject_article_with_mandatory_reason(): void
    {
        $moderator = User::factory()->moderator()->create(['promotion' => 'Formateur']);
        $author = User::factory()->create();
        $article = Article::factory()->inReview()->create(['user_id' => $author->id]);

        $this->actingAs($moderator)
            ->from('/admin/moderation')
            ->post('/admin/moderation/' . $article->id . '/reject', ['rejection_reason' => 'non'])
            ->assertSessionHasErrors('rejection_reason');

        $this->actingAs($moderator)
            ->post('/admin/moderation/' . $article->id . '/reject', [
                'rejection_reason' => 'Ajoutez des exemples Eloquent.',
            ])
            ->assertRedirect(route('admin.moderation.index'));

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'status' => ArticleStatus::Draft->value,
            'rejection_reason' => 'Ajoutez des exemples Eloquent.',
        ]);

        $this->actingAs($author)->get('/dashboard/articles')
            ->assertSee('Ajoutez des exemples Eloquent.');
    }

    public function test_author_can_submit_archive_and_reopen_own_article_but_intruder_gets_403(): void
    {
        $author = User::factory()->create();
        $intruder = User::factory()->create();
        $draft = Article::factory()->draft()->create(['user_id' => $author->id]);

        $this->actingAs($intruder)
            ->post('/dashboard/articles/' . $draft->id . '/submit')
            ->assertStatus(403);

        $this->actingAs($author)
            ->post('/dashboard/articles/' . $draft->id . '/submit')
            ->assertRedirect(route('dashboard.articles.index'));
        $this->assertSame(ArticleStatus::Review, $draft->fresh()->status);

        $published = Article::factory()->create(['user_id' => $author->id]);
        $this->actingAs($author)
            ->post('/dashboard/articles/' . $published->id . '/archive')
            ->assertRedirect(route('dashboard.articles.index'));
        $this->assertSame(ArticleStatus::Archived, $published->fresh()->status);
        $this->assertFalse($published->fresh()->is_published);

        $this->actingAs($author)
            ->post('/dashboard/articles/' . $published->id . '/reopen')
            ->assertRedirect(route('dashboard.articles.index'));
        $this->assertSame(ArticleStatus::Draft, $published->fresh()->status);
    }
}
