<?php

namespace Tests\Feature\Api;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SanctumTokenApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_issue_bearer_token_and_fails_with_401_on_bad_password(): void
    {
        User::factory()->create([
            'email' => 'sara@solicode.ma',
            'password' => 'password123',
        ]);

        $this->postJson('/api/v1/auth/token', [
            'email' => 'sara@solicode.ma',
            'password' => 'wrong',
        ])->assertStatus(401);

        $response = $this->postJson('/api/v1/auth/token', [
            'email' => 'sara@solicode.ma',
            'password' => 'password123',
            'device_name' => 'Tests PHPUnit',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['token', 'token_type']);
    }

    public function test_guest_gets_401_and_authenticated_token_accesses_and_creates_my_articles(): void
    {
        $this->getJson('/api/v1/my-articles')->assertStatus(401);

        $author = User::factory()->create(['name' => 'Sara Benjelloun']);
        $category = Category::factory()->create();
        $tag = Tag::factory()->create();
        Article::factory()->draft()->create(['user_id' => $author->id, 'title' => 'Mon Brouillon API']);

        Sanctum::actingAs($author);

        $this->getJson('/api/v1/my-articles')
            ->assertStatus(200)
            ->assertJsonPath('data.0.title', 'Mon Brouillon API');

        $this->postJson('/api/v1/my-articles', ['title' => ''])
            ->assertStatus(422);

        $createResponse = $this->postJson('/api/v1/my-articles', [
            'title' => 'Article Créé via Sanctum',
            'category_id' => $category->id,
            'excerpt' => 'Résumé API.',
            'content' => 'Contenu créé depuis un client REST authentifié.',
            'tags' => [$tag->id],
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.status', ArticleStatus::Draft->value);
    }

    public function test_bearer_token_can_be_revoked_via_delete_endpoint(): void
    {
        $user = User::factory()->create([
            'email' => 'yassine@solicode.ma',
            'password' => 'password123',
        ]);
        $plainToken = $user->createToken('Mobile')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer ' . $plainToken)
            ->deleteJson('/api/v1/auth/token')
            ->assertStatus(204);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
