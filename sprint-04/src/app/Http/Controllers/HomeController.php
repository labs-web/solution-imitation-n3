<?php

namespace App\Http\Controllers;

use App\Services\ArticleService;
use App\Services\CategoryService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(
        private readonly ArticleService $articleService,
        private readonly CategoryService $categoryService
    ) {
    }

    /**
     * Display the public home page with carousel, category filters and paginated articles.
     */
    public function index(Request $request): View
    {
        $rawCategory = $request->query('category');
        $activeCategorySlug = is_string($rawCategory) && trim($rawCategory) !== ''
            ? trim($rawCategory)
            : null;

        $featuredArticles = $this->articleService->getFeaturedArticles(3);
        $categories = $this->categoryService->listCategoriesForPublicFilter();
        $articles = $this->articleService->listPublishedArticles(9, $activeCategorySlug);

        return view('home', compact(
            'featuredArticles',
            'categories',
            'articles',
            'activeCategorySlug'
        ));
    }
}
