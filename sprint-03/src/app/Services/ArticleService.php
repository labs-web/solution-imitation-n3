<?php

namespace App\Services;

use App\Models\Article;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

class ArticleService
{
    /**
     * Retrieve the latest published articles for the home carousel.
     *
     * @return Collection<int, Article>
     */
    public function getFeaturedArticles(int $limit = 3): Collection
    {
        return Article::query()
            ->with(['category', 'tags', 'user'])
            ->published()
            ->latest('published_at')
            ->limit($limit)
            ->get();
    }

    /**
     * List published articles for public display with optional category filter.
     */
    public function listPublishedArticles(int $perPage = 9, ?string $categorySlug = null): LengthAwarePaginator
    {
        return Article::query()
            ->with(['category', 'tags', 'user'])
            ->published()
            ->when(
                $categorySlug !== null && $categorySlug !== '',
                fn ($query) => $query->whereHas(
                    'category',
                    fn ($categoryQuery) => $categoryQuery->where('slug', $categorySlug)
                )
            )
            ->latest('published_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Retrieve a published article or fail with ModelNotFoundException.
     */
    public function getPublishedArticleOrFail(int $id): Article
    {
        $article = Article::query()
            ->with(['category', 'tags', 'user'])
            ->published()
            ->find($id);

        if ($article === null) {
            throw (new ModelNotFoundException())->setModel(Article::class, [$id]);
        }

        return $article;
    }

    /**
     * List all articles belonging to a given author for their dashboard.
     */
    public function listArticlesForAuthor(User $user, int $perPage = 10): LengthAwarePaginator
    {
        return Article::query()
            ->with(['category', 'tags'])
            ->where('user_id', $user->id)
            ->latest('updated_at')
            ->paginate($perPage);
    }

    /**
     * Create a new article authored by the given user and sync tags.
     *
     * @param array{title: string, category_id: int, excerpt: string, content: string, is_published?: bool, tags?: array<int, int>} $data
     */
    public function createArticleForUser(User $user, array $data): Article
    {
        $isPublished = (bool) ($data['is_published'] ?? false);

        $article = Article::query()->create([
            'category_id' => $data['category_id'],
            'user_id' => $user->id,
            'title' => trim($data['title']),
            'slug' => $this->generateUniqueSlug($data['title']),
            'excerpt' => trim($data['excerpt']),
            'content' => trim($data['content']),
            'author_name' => $user->name,
            'reading_time' => $this->calculateReadingTime($data['content']),
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
        ]);

        $article->tags()->sync($data['tags'] ?? []);

        return $article->load(['category', 'tags', 'user']);
    }

    /**
     * Update an existing article and synchronize its tags.
     *
     * @param array{title: string, category_id: int, excerpt: string, content: string, is_published?: bool, tags?: array<int, int>} $data
     */
    public function updateArticle(Article $article, array $data): Article
    {
        $isPublished = (bool) ($data['is_published'] ?? false);
        $publishedAt = $isPublished ? ($article->published_at ?? now()) : null;

        $article->update([
            'category_id' => $data['category_id'],
            'title' => trim($data['title']),
            'slug' => $this->generateUniqueSlug($data['title'], $article->id),
            'excerpt' => trim($data['excerpt']),
            'content' => trim($data['content']),
            'reading_time' => $this->calculateReadingTime($data['content']),
            'is_published' => $isPublished,
            'published_at' => $publishedAt,
        ]);

        $article->tags()->sync($data['tags'] ?? []);

        return $article->refresh()->load(['category', 'tags', 'user']);
    }

    /**
     * Delete the given article.
     */
    public function deleteArticle(Article $article): void
    {
        $article->delete();
    }

    /**
     * Estimate reading time in minutes (200 words per minute).
     */
    public function calculateReadingTime(string $content): int
    {
        $wordCount = str_word_count(strip_tags($content));

        return max(1, (int) ceil($wordCount / 200));
    }

    /**
     * Generate a unique URL slug for an article title.
     */
    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug !== '' ? $baseSlug : 'article';
        $counter = 2;

        while (
            Article::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = ($baseSlug !== '' ? $baseSlug : 'article') . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
