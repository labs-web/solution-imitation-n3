<?php

namespace App\Services;

use App\Enums\ArticleStatus;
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
     * List published articles for public display with optional category, tag and search filters.
     */
    public function listPublishedArticles(
        int $perPage = 9,
        ?string $categorySlug = null,
        ?string $tagSlug = null,
        ?string $search = null
    ): LengthAwarePaginator {
        return Article::query()
            ->with(['category', 'tags', 'user'])
            ->published()
            ->search($search)
            ->when(
                $categorySlug !== null && $categorySlug !== '',
                fn ($query) => $query->whereHas(
                    'category',
                    fn ($categoryQuery) => $categoryQuery->where('slug', $categorySlug)
                )
            )
            ->when(
                $tagSlug !== null && $tagSlug !== '',
                fn ($query) => $query->whereHas(
                    'tags',
                    fn ($tagQuery) => $tagQuery->where('slug', $tagSlug)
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
     * Increment the public view counter for an article.
     */
    public function recordView(Article $article): void
    {
        $article->increment('views_count');
        $article->refresh();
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
     * Compute aggregate editorial and view statistics for an author.
     *
     * @return array{total_views: int, published_count: int, review_count: int}
     */
    public function getAuthorStats(User $user): array
    {
        $query = Article::query()->where('user_id', $user->id);

        return [
            'total_views' => (int) (clone $query)->sum('views_count'),
            'published_count' => (clone $query)->where('status', ArticleStatus::Published->value)->count(),
            'review_count' => (clone $query)->where('status', ArticleStatus::Review->value)->count(),
        ];
    }

    /**
     * List all articles awaiting moderation in review status.
     */
    public function listArticlesInReview(int $perPage = 10): LengthAwarePaginator
    {
        return Article::query()
            ->with(['category', 'user', 'tags'])
            ->where('status', ArticleStatus::Review->value)
            ->latest('updated_at')
            ->paginate($perPage);
    }

    /**
     * Create a new draft article authored by the given user and sync tags.
     *
     * @param array{title: string, category_id: int, excerpt: string, content: string, tags?: array<int, int>} $data
     */
    public function createArticleForUser(User $user, array $data): Article
    {
        $article = Article::query()->create([
            'category_id' => $data['category_id'],
            'user_id' => $user->id,
            'title' => trim($data['title']),
            'slug' => $this->generateUniqueSlug($data['title']),
            'excerpt' => trim($data['excerpt']),
            'content' => trim($data['content']),
            'author_name' => $user->name,
            'reading_time' => $this->calculateReadingTime($data['content']),
            'views_count' => 0,
            'is_published' => false,
            'status' => ArticleStatus::Draft->value,
            'published_at' => null,
        ]);

        $article->tags()->sync($data['tags'] ?? []);

        return $article->load(['category', 'tags', 'user']);
    }

    /**
     * Update an existing article content, reading time and tags without bypassing status workflow.
     *
     * @param array{title: string, category_id: int, excerpt: string, content: string, tags?: array<int, int>} $data
     */
    public function updateArticle(Article $article, array $data): Article
    {
        $article->update([
            'category_id' => $data['category_id'],
            'title' => trim($data['title']),
            'slug' => $this->generateUniqueSlug($data['title'], $article->id),
            'excerpt' => trim($data['excerpt']),
            'content' => trim($data['content']),
            'reading_time' => $this->calculateReadingTime($data['content']),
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
