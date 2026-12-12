<?php

namespace App\Services;

use App\Models\Category;
use DomainException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class CategoryService
{
    /**
     * List all categories with total linked articles count for administration.
     *
     * @return Collection<int, Category>
     */
    public function listCategoriesWithArticleCount(): Collection
    {
        return Category::query()
            ->withCount('articles')
            ->orderBy('name')
            ->get();
    }

    /**
     * List all categories with published articles count for public filtering.
     *
     * @return Collection<int, Category>
     */
    public function listCategoriesForPublicFilter(): Collection
    {
        return Category::query()
            ->withCount(['articles' => fn ($query) => $query->published()])
            ->orderBy('name')
            ->get();
    }

    /**
     * Create a new category with a unique slug.
     *
     * @param array{name: string, color: string, description?: ?string} $data
     */
    public function createCategory(array $data): Category
    {
        return Category::query()->create([
            'name' => trim($data['name']),
            'slug' => $this->generateUniqueSlug($data['name']),
            'color' => $data['color'],
            'description' => $data['description'] ?? null,
        ]);
    }

    /**
     * Update an existing category and regenerate its unique slug.
     *
     * @param array{name: string, color: string, description?: ?string} $data
     */
    public function updateCategory(Category $category, array $data): Category
    {
        $category->update([
            'name' => trim($data['name']),
            'slug' => $this->generateUniqueSlug($data['name'], $category->id),
            'color' => $data['color'],
            'description' => $data['description'] ?? null,
        ]);

        return $category->refresh();
    }

    /**
     * Delete a category only if no articles are linked to it.
     *
     * @throws DomainException
     */
    public function deleteCategory(Category $category): void
    {
        if ($category->articles()->exists()) {
            throw new DomainException(
                'Suppression impossible : cette catégorie contient des articles associés.'
            );
        }

        $category->delete();
    }

    /**
     * Generate a unique URL slug for a category name.
     */
    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug !== '' ? $baseSlug : 'categorie';
        $counter = 2;

        while (
            Category::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = ($baseSlug !== '' ? $baseSlug : 'categorie') . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
