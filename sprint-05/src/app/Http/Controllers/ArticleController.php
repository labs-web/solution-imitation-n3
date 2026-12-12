<?php

namespace App\Http\Controllers;

use App\Services\ArticleService;
use Illuminate\Contracts\View\View;

class ArticleController extends Controller
{
    public function __construct(
        private readonly ArticleService $articleService
    ) {
    }

    /**
     * Display a published article or return HTTP 404.
     */
    public function show(int $id): View
    {
        $article = $this->articleService->getPublishedArticleOrFail($id);
        $this->articleService->recordView($article);

        return view('articles.show', compact('article'));
    }
}
