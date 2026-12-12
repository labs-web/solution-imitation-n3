<?php

namespace App\Http\Controllers;

use App\Services\ArticleService;
use App\Services\CategoryService;
use App\Services\TagService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(
        private readonly ArticleService $articleService,
        private readonly CategoryService $categoryService,
        private readonly TagService $tagService
    ) {
    }

    /**
     * Display the public home page with carousel, category/tag filters and SPA search.
     */
    public function index(Request $request): View
    {
        $activeCategorySlug = $this->cleanQueryParam($request->query('category'));
        $activeTagSlug = $this->cleanQueryParam($request->query('tag'));
        $searchQuery = $this->cleanQueryParam($request->query('q'));

        $featuredArticles = $this->articleService->getFeaturedArticles(3);
        $categories = $this->categoryService->listCategoriesForPublicFilter();
        $tags = $this->tagService->listAllTags();
        $articles = $this->articleService->listPublishedArticles(
            9,
            $activeCategorySlug,
            $activeTagSlug,
            $searchQuery
        );

        return view('home', compact(
            'featuredArticles',
            'categories',
            'tags',
            'articles',
            'activeCategorySlug',
            'activeTagSlug',
            'searchQuery'
        ));
    }

    private function cleanQueryParam(mixed $value): ?string
    {
        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }
}
