<?php

namespace Tests\Feature\Api;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminCategoryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_receives_401_on_admin_categories_api(): void
    {
        $this->getJson('/api/v1/admin/categories')->assertStatus(401);
        $this->postJson('/api/v1/admin/categories', ['name' => 'Test'])->assertStatus(401);
    }

    public function test_authenticated_user_can_crud_categories_via_spa_api(): void
    {
        $user = User::factory()->admin()->create();
        $linked = Category::factory()->create(['name' => 'Architecture', 'color' => 'amber']);
        Article::factory()->create(['category_id' => $linked->id]);

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/admin/categories')
            ->assertStatus(200)
            ->assertJsonPath('data.0.name', 'Architecture')
            ->assertJsonPath('data.0.articles_count', 1);

        $this->postJson('/api/v1/admin/categories', ['name' => '', 'color' => 'invalid'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'color']);

        $createResponse = $this->postJson('/api/v1/admin/categories', [
            'name' => 'Sécurité Web',
            'color' => 'emerald',
            'description' => 'OWASP & Policies',
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.name', 'Sécurité Web')
            ->assertJsonPath('data.slug', 'securite-web')
            ->assertJsonPath('data.articles_count', 0);

        $createdId = $createResponse->json('data.id');

        $this->putJson('/api/v1/admin/categories/' . $createdId, [
            'name' => 'Sécurité Laravel',
            'color' => 'indigo',
            'description' => 'Mise à jour SPA',
        ])
            ->assertStatus(200)
            ->assertJsonPath('data.name', 'Sécurité Laravel')
            ->assertJsonPath('data.slug', 'securite-laravel');

        $this->deleteJson('/api/v1/admin/categories/' . $linked->id)
            ->assertStatus(422)
            ->assertJsonPath('message', 'Suppression impossible : cette catégorie contient des articles associés.');

        $this->deleteJson('/api/v1/admin/categories/' . $createdId)
            ->assertStatus(200);

        $this->assertDatabaseMissing('categories', ['id' => $createdId]);
    }

    public function test_stateful_web_session_authenticates_sanctum_spa_requests(): void
    {
        $user = User::factory()->admin()->create();
        Category::factory()->create(['name' => 'Laravel']);

        $this->actingAs($user)
            ->withHeader('Referer', 'http://localhost/admin/categories')
            ->getJson('/api/v1/admin/categories')
            ->assertStatus(200)
            ->assertJsonPath('data.0.name', 'Laravel');
    }

    public function test_laureate_receives_403_on_admin_categories_api(): void
    {
        $laureate = User::factory()->create();
        Sanctum::actingAs($laureate);

        $this->getJson('/api/v1/admin/categories')->assertStatus(403);
        $this->postJson('/api/v1/admin/categories', ['name' => 'Interdit', 'color' => 'indigo'])->assertStatus(403);
    }
}
