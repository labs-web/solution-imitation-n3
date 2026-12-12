<?php

namespace Tests\Feature;

use App\Enums\ArticleStatus;
use App\Enums\UserRole;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class EndToEndJourneyTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_application_journey_from_registration_to_api_and_rbac(): void
    {
        $category = Category::factory()->create(['name' => 'Laravel 13', 'slug' => 'laravel-13']);
        $tag = Tag::factory()->create(['name' => 'Sanctum', 'slug' => 'sanctum']);

        // 1. Inscription d'un nouveau lauréat, rédaction de brouillon et soumission à relecture
        $this->post('/register', [
            'name' => 'Nadia Lauréate',
            'email' => 'nadia@solicode.ma',
            'promotion' => 'Promo 2025',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ])->assertRedirect(route('dashboard.articles.index'));

        $laureate = User::query()->where('email', 'nadia@solicode.ma')->firstOrFail();
        $this->assertSame(UserRole::Laureate, $laureate->role);

        $this->actingAs($laureate)->post(route('dashboard.articles.store'), [
            'title' => 'Guide Complet Sanctum et RBAC Natif',
            'category_id' => $category->id,
            'excerpt' => 'Un guide pas à pas pour sécuriser Laravel 13.',
            'content' => str_repeat('Contenu pédagogique Laravel 13 détaillé. ', 20),
            'tags' => [$tag->id],
        ])->assertRedirect(route('dashboard.articles.index'));

        $article = Article::query()->where('title', 'Guide Complet Sanctum et RBAC Natif')->firstOrFail();
        $this->assertSame(ArticleStatus::Draft, $article->status);

        $this->actingAs($laureate)
            ->post(route('dashboard.articles.submit', $article))
            ->assertRedirect(route('dashboard.articles.index'));
        $this->assertSame(ArticleStatus::Review, $article->fresh()->status);

        // 2. Contrôle d'accès 403 pour le lauréat sur les zones admin puis déconnexion
        $this->actingAs($laureate)->get('/admin/categories')->assertStatus(403);
        $this->actingAs($laureate)->get('/admin/users')->assertStatus(403);
        $this->actingAs($laureate)->post('/logout')->assertRedirect(route('home'));

        // 3. Modération, SPA Catégories et gestion RBAC par l'administrateur
        $admin = User::factory()->admin()->create(['promotion' => 'Formateur']);
        $student = User::factory()->student()->create();

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard.articles.index'));

        $this->post(route('admin.moderation.publish', $article))
            ->assertRedirect(route('admin.moderation.index'));
        $this->assertSame(ArticleStatus::Published, $article->fresh()->status);

        $this->withHeader('Referer', 'http://localhost/admin/categories')
            ->postJson('/api/v1/admin/categories', [
                'name' => 'Tests Automatisés',
                'color' => 'emerald',
                'description' => 'Discipline TDD.',
            ])
            ->assertStatus(201);

        $this->put(route('admin.users.updateRole', $student), ['role' => UserRole::Moderator->value])
            ->assertRedirect(route('admin.users.index'));
        $this->assertSame(UserRole::Moderator, $student->fresh()->role);

        // 4. Consultation publique, API recherche SPA et jeton Sanctum Bearer
        $this->post('/logout');
        Auth::guard('web')->logout();
        $this->app['session']->flush();
        $this->flushHeaders();
        Auth::forgetGuards();

        $this->get(route('articles.show', $article->id))
            ->assertStatus(200)
            ->assertSee('Guide Complet Sanctum et RBAC Natif')
            ->assertSee('Partager sur LinkedIn');
        $this->assertSame(1, $article->fresh()->views_count);

        $this->getJson('/api/v1/articles?q=Sanctum&tag=sanctum')
            ->assertStatus(200)
            ->assertJsonPath('data.0.title', 'Guide Complet Sanctum et RBAC Natif')
            ->assertJsonMissing(['email' => 'nadia@solicode.ma']);

        $token = $this->postJson('/api/v1/auth/token', [
            'email' => 'nadia@solicode.ma',
            'password' => 'secret1234',
            'device_name' => 'Recette E2E',
        ])->assertStatus(201)->json('token');

        $this->withToken($token)
            ->getJson('/api/v1/my-articles')
            ->assertStatus(200)
            ->assertJsonPath('data.0.title', 'Guide Complet Sanctum et RBAC Natif');
    }
}
