<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_categories(): void
    {
        $this->get('/admin/categories')->assertRedirect(route('login'));
    }

    public function test_admin_can_view_categories_index_with_article_counts(): void
    {
        $user = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
        Article::factory()->count(2)->create(['category_id' => $category->id]);

        $response = $this->actingAs($user)->get('/admin/categories');

        $response->assertStatus(200);
        $response->assertSee('Administration des Catégories');
        $response->assertSee('Laravel');
        $response->assertSee('2 article(s)');
    }

    public function test_admin_can_create_a_category(): void
    {
        $user = User::factory()->admin()->create();

        $response = $this->actingAs($user)->post('/admin/categories', [
            'name' => 'Sécurité Web',
            'color' => 'emerald',
            'description' => 'Bonnes pratiques OWASP.',
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('categories', [
            'name' => 'Sécurité Web',
            'slug' => 'securite-web',
            'color' => 'emerald',
        ]);
    }

    public function test_admin_category_creation_validates_required_fields(): void
    {
        $user = User::factory()->admin()->create();

        $response = $this->actingAs($user)
            ->from('/admin/categories/create')
            ->post('/admin/categories', [
                'name' => '',
                'color' => 'invalid-color',
            ]);

        $response->assertRedirect('/admin/categories/create');
        $response->assertSessionHasErrors(['name', 'color']);
    }

    public function test_admin_can_update_a_category(): void
    {
        $user = User::factory()->admin()->create();
        $category = Category::factory()->create([
            'name' => 'Ancien Thème',
            'color' => 'indigo',
        ]);

        $response = $this->actingAs($user)->put('/admin/categories/' . $category->id, [
            'name' => 'Nouveau Thème',
            'color' => 'sky',
            'description' => 'Description modifiée.',
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Nouveau Thème',
            'slug' => 'nouveau-theme',
            'color' => 'sky',
        ]);
    }

    public function test_admin_cannot_delete_category_with_linked_articles(): void
    {
        $user = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Architecture']);
        Article::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($user)->delete('/admin/categories/' . $category->id);

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_can_delete_empty_category(): void
    {
        $user = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Temporaire']);

        $response = $this->actingAs($user)->delete('/admin/categories/' . $category->id);

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
