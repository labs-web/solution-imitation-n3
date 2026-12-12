<?php

namespace App\Http\Controllers;

use App\Services\ArticleService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly ArticleService $articleService
    ) {
    }

    /**
     * Display the public home page with paginated published articles.
     */
    public function index(): View
    {
        $articles = $this->articleService->listPublishedArticles(9);

        return view('home', compact('articles'));
    }
}
