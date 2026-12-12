<?php

namespace App\Services;

use App\Enums\ArticleStatus;
use App\Models\Article;
use DomainException;

class ArticleStateService
{
    /**
     * Submit a draft article for editorial moderation review.
     */
    public function submitForReview(Article $article): Article
    {
        return $this->transition($article, ArticleStatus::Review, [
            'is_published' => false,
            'rejection_reason' => null,
        ]);
    }

    /**
     * Approve and publish an article currently in review.
     */
    public function publish(Article $article): Article
    {
        return $this->transition($article, ArticleStatus::Published, [
            'is_published' => true,
            'published_at' => $article->published_at ?? now(),
            'rejection_reason' => null,
        ]);
    }

    /**
     * Reject an article in review back to draft with a mandatory reason.
     */
    public function reject(Article $article, string $reason): Article
    {
        $cleanReason = trim($reason);
        if ($cleanReason === '') {
            throw new DomainException('Un motif de renvoi est obligatoire.');
        }

        return $this->transition($article, ArticleStatus::Draft, [
            'is_published' => false,
            'rejection_reason' => $cleanReason,
        ]);
    }

    /**
     * Archive a published article so it is hidden from public views.
     */
    public function archive(Article $article): Article
    {
        return $this->transition($article, ArticleStatus::Archived, [
            'is_published' => false,
        ]);
    }

    /**
     * Reopen an archived article back into draft status.
     */
    public function reopenAsDraft(Article $article): Article
    {
        return $this->transition($article, ArticleStatus::Draft, [
            'is_published' => false,
            'rejection_reason' => null,
        ]);
    }

    /**
     * Validate and apply a status transition on the article.
     *
     * @param array<string, mixed> $attributes
     * @throws DomainException
     */
    private function transition(Article $article, ArticleStatus $target, array $attributes = []): Article
    {
        $current = $article->status instanceof ArticleStatus
            ? $article->status
            : ArticleStatus::from((string) ($article->status ?? ArticleStatus::Draft->value));

        if (! $current->canTransitionTo($target)) {
            throw new DomainException(
                "Transition interdite de '{$current->value}' vers '{$target->value}'."
            );
        }

        $article->update(array_merge($attributes, [
            'status' => $target->value,
        ]));

        return $article->refresh();
    }
}
