<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Collection;

class TagService
{
    /**
     * List all available tags alphabetically.
     *
     * @return Collection<int, Tag>
     */
    public function listAllTags(): Collection
    {
        return Tag::query()
            ->orderBy('name')
            ->get();
    }

    /**
     * Synchronize tags on an article.
     *
     * @param array<int, int|string> $tagIds
     */
    public function syncArticleTags(Article $article, array $tagIds): void
    {
        $article->tags()->sync($tagIds);
    }
}
