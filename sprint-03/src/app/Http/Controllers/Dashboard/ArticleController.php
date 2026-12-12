<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use App\Services\ArticleService;
use App\Services\CategoryService;
use App\Services\TagService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ArticleController extends Controller
{
    public function __construct(
        private readonly ArticleService $articleService,
        private readonly CategoryService $categoryService,
        private readonly TagService $tagService
    ) {
    }

    /**
     * List the authenticated laureate's articles.
     */
    public function index(): View
    {
        $articles = $this->articleService->listArticlesForAuthor(Auth::user());

        return view('dashboard.articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new article.
     */
    public function create(): View
    {
        return view('dashboard.articles.create', [
            'categories' => $this->categoryService->listCategoriesWithArticleCount(),
            'tags' => $this->tagService->listAllTags(),
        ]);
    }

    /**
     * Store a newly created article in storage.
     */
    public function store(StoreArticleRequest $request): RedirectResponse
    {
        $this->articleService->createArticleForUser(Auth::user(), $request->validated());

        return redirect()
            ->route('dashboard.articles.index')
            ->with('success', 'Article enregistré avec succès.');
    }

    /**
     * Show the form for editing the specified article.
     */
    public function edit(Article $article): View
    {
        Gate::authorize('update', $article);

        $article->load('tags');

        return view('dashboard.articles.edit', [
            'article' => $article,
            'categories' => $this->categoryService->listCategoriesWithArticleCount(),
            'tags' => $this->tagService->listAllTags(),
        ]);
    }

    /**
     * Update the specified article in storage.
     */
    public function update(UpdateArticleRequest $request, Article $article): RedirectResponse
    {
        Gate::authorize('update', $article);

        $this->articleService->updateArticle($article, $request->validated());

        return redirect()
            ->route('dashboard.articles.index')
            ->with('success', 'Article mis à jour avec succès.');
    }

    /**
     * Remove the specified article from storage.
     */
    public function destroy(Article $article): RedirectResponse
    {
        Gate::authorize('delete', $article);

        $this->articleService->deleteArticle($article);

        return redirect()
            ->route('dashboard.articles.index')
            ->with('success', 'Article supprimé avec succès.');
    }
}
