<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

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
            ->with('category')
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
            ->with('category')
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
            ->with('category')
            ->published()
            ->find($id);

        if ($article === null) {
            throw (new ModelNotFoundException())->setModel(Article::class, [$id]);
        }

        return $article;
    }

    /**
     * Estimate reading time in minutes (200 words per minute).
     */
    public function calculateReadingTime(string $content): int
    {
        $wordCount = str_word_count(strip_tags($content));

        return max(1, (int) ceil($wordCount / 200));
    }
}
