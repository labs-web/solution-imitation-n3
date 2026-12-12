<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_categories_index_with_article_counts(): void
    {
        $category = Category::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
        Article::factory()->count(2)->create(['category_id' => $category->id]);

        $response = $this->get('/admin/categories');

        $response->assertStatus(200);
        $response->assertSee('Administration des Catégories');
        $response->assertSee('Laravel');
        $response->assertSee('2 article(s)');
    }

    public function test_admin_can_create_a_category(): void
    {
        $response = $this->post('/admin/categories', [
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
        $response = $this->from('/admin/categories/create')->post('/admin/categories', [
            'name' => '',
            'color' => 'invalid-color',
        ]);

        $response->assertRedirect('/admin/categories/create');
        $response->assertSessionHasErrors(['name', 'color']);
    }

    public function test_admin_can_update_a_category(): void
    {
        $category = Category::factory()->create([
            'name' => 'Ancien Thème',
            'color' => 'indigo',
        ]);

        $response = $this->put('/admin/categories/' . $category->id, [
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
        $category = Category::factory()->create(['name' => 'Architecture']);
        Article::factory()->create(['category_id' => $category->id]);

        $response = $this->delete('/admin/categories/' . $category->id);

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_can_delete_empty_category(): void
    {
        $category = Category::factory()->create(['name' => 'Temporaire']);

        $response = $this->delete('/admin/categories/' . $category->id);

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
