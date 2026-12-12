<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    /**
     * Determine whether the user can update the article.
     */
    public function update(User $user, Article $article): bool
    {
        return (int) $article->user_id === (int) $user->id;
    }

    /**
     * Determine whether the user can delete the article.
     */
    public function delete(User $user, Article $article): bool
    {
        return (int) $article->user_id === (int) $user->id;
    }
}
