<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RejectArticleRequest;
use App\Models\Article;
use App\Services\ArticleService;
use App\Services\ArticleStateService;
use DomainException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ModerationController extends Controller
{
    public function __construct(
        private readonly ArticleService $articleService,
        private readonly ArticleStateService $articleStateService
    ) {
    }

    /**
     * Display the moderation queue of articles waiting in review.
     */
    public function index(): View
    {
        $articles = $this->articleService->listArticlesInReview();

        return view('admin.moderation.index', compact('articles'));
    }

    /**
     * Publish an article from the moderation queue.
     */
    public function publish(Article $article): RedirectResponse
    {
        try {
            $this->articleStateService->publish($article);

            return redirect()
                ->route('admin.moderation.index')
                ->with('success', 'Article validé et publié avec succès.');
        } catch (DomainException $exception) {
            return redirect()
                ->route('admin.moderation.index')
                ->with('error', $exception->getMessage());
        }
    }

    /**
     * Reject an article back to draft with a mandatory reason.
     */
    public function reject(RejectArticleRequest $request, Article $article): RedirectResponse
    {
        try {
            $this->articleStateService->reject(
                $article,
                $request->validated('rejection_reason')
            );

            return redirect()
                ->route('admin.moderation.index')
                ->with('success', 'Article renvoyé en brouillon avec motif.');
        } catch (DomainException $exception) {
            return redirect()
                ->route('admin.moderation.index')
                ->with('error', $exception->getMessage());
        }
    }
}
