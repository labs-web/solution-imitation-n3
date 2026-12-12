<?php

namespace Tests\Feature;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleAuthorCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_author_dashboard(): void
    {
        $this->get('/dashboard/articles')->assertRedirect(route('login'));
    }

    public function test_author_can_create_article_with_tags(): void
    {
        $author = User::factory()->create(['name' => 'Sara Benjelloun']);
        $category = Category::factory()->create();
        $tagOne = Tag::factory()->create(['name' => 'Laravel 13']);
        $tagTwo = Tag::factory()->create(['name' => 'PHPUnit']);

        $response = $this->actingAs($author)->post('/dashboard/articles', [
            'title' => 'Tester ses Policies Laravel',
            'category_id' => $category->id,
            'excerpt' => 'Vérifier les permissions 403 avec PHPUnit.',
            'content' => 'Contenu détaillé de test de sécurité Laravel.',
            'tags' => [$tagOne->id, $tagTwo->id],
        ]);

        $response->assertRedirect(route('dashboard.articles.index'));
        $article = Article::query()->where('title', 'Tester ses Policies Laravel')->firstOrFail();
        $this->assertSame($author->id, $article->user_id);
        $this->assertSame(ArticleStatus::Draft, $article->status);
        $this->assertFalse($article->is_published);
        $this->assertCount(2, $article->tags);
    }

    public function test_author_can_update_and_delete_own_article(): void
    {
        $author = User::factory()->create();
        $category = Category::factory()->create();
        $tag = Tag::factory()->create();
        $article = Article::factory()->create([
            'user_id' => $author->id,
            'category_id' => $category->id,
        ]);

        $updateResponse = $this->actingAs($author)->put('/dashboard/articles/' . $article->id, [
            'title' => 'Titre Mis à Jour',
            'category_id' => $category->id,
            'excerpt' => 'Résumé mis à jour.',
            'content' => 'Nouveau contenu complet.',
            'tags' => [$tag->id],
        ]);

        $updateResponse->assertRedirect(route('dashboard.articles.index'));
        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'title' => 'Titre Mis à Jour',
        ]);

        $deleteResponse = $this->actingAs($author)->delete('/dashboard/articles/' . $article->id);
        $deleteResponse->assertRedirect(route('dashboard.articles.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_other_user_cannot_edit_update_or_delete_another_authors_article(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $category = Category::factory()->create();
        $article = Article::factory()->create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
        ]);

        $this->actingAs($intruder)
            ->get('/dashboard/articles/' . $article->id . '/edit')
            ->assertStatus(403);

        $this->actingAs($intruder)
            ->put('/dashboard/articles/' . $article->id, [
                'title' => 'Tentative Piratage',
                'category_id' => $category->id,
                'excerpt' => 'Interdit.',
                'content' => 'Interdit.',
            ])
            ->assertStatus(403);

        $this->actingAs($intruder)
            ->delete('/dashboard/articles/' . $article->id)
            ->assertStatus(403);

        $this->assertDatabaseHas('articles', ['id' => $article->id]);
    }
}
