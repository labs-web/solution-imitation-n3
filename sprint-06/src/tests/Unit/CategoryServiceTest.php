<?php

namespace Tests\Unit;

use App\Models\Article;
use App\Models\Category;
use App\Services\CategoryService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryServiceTest extends TestCase
{
    use RefreshDatabase;

    private CategoryService $categoryService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->categoryService = new CategoryService();
    }

    public function test_it_creates_categories_with_unique_slugs(): void
    {
        $first = $this->categoryService->createCategory([
            'name' => 'Laravel Avancé',
            'color' => 'indigo',
            'description' => 'Premier test',
        ]);
        $second = $this->categoryService->createCategory([
            'name' => 'Laravel Avancé!',
            'color' => 'sky',
            'description' => 'Collision slug',
        ]);

        $this->assertSame('laravel-avance', $first->slug);
        $this->assertSame('laravel-avance-2', $second->slug);
    }

    public function test_it_lists_categories_with_article_counts(): void
    {
        $laravel = Category::factory()->create(['name' => 'Laravel']);
        $empty = Category::factory()->create(['name' => 'DevOps']);
        Article::factory()->count(2)->create(['category_id' => $laravel->id]);

        $categories = $this->categoryService->listCategoriesWithArticleCount();

        $this->assertSame(0, $categories->firstWhere('id', $empty->id)->articles_count);
        $this->assertSame(2, $categories->firstWhere('id', $laravel->id)->articles_count);
    }

    public function test_it_updates_category_attributes_and_slug(): void
    {
        $category = Category::factory()->create([
            'name' => 'Ancien Nom',
            'slug' => 'ancien-nom',
            'color' => 'indigo',
        ]);

        $updated = $this->categoryService->updateCategory($category, [
            'name' => 'Architecture Moderne',
            'color' => 'amber',
            'description' => 'Mise à jour',
        ]);

        $this->assertSame('Architecture Moderne', $updated->name);
        $this->assertSame('architecture-moderne', $updated->slug);
        $this->assertSame('amber', $updated->color);
    }

    public function test_it_blocks_deletion_when_category_has_articles(): void
    {
        $category = Category::factory()->create();
        Article::factory()->create(['category_id' => $category->id]);

        $this->expectException(DomainException::class);
        $this->categoryService->deleteCategory($category);
    }

    public function test_it_deletes_category_when_no_articles_are_linked(): void
    {
        $category = Category::factory()->create();

        $this->categoryService->deleteCategory($category);

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
