<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Resources\ArticleResource;
use App\Services\ArticleService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ArticleApiController extends Controller
{
    public function __construct(
        private readonly ArticleService $articleService
    ) {
    }

    /**
     * Return paginated published articles filtered by search, category or tag.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $search = $this->cleanQueryParam($request->query('q'));
        $categorySlug = $this->cleanQueryParam($request->query('category'));
        $tagSlug = $this->cleanQueryParam($request->query('tag'));

        $articles = $this->articleService->listPublishedArticles(9, $categorySlug, $tagSlug, $search);

        return ArticleResource::collection($articles);
    }

    /**
     * Return a single published article or HTTP 404 JSON.
     */
    public function show(int $id): ArticleResource|JsonResponse
    {
        try {
            $article = $this->articleService->getPublishedArticleOrFail($id);

            return new ArticleResource($article);
        } catch (ModelNotFoundException) {
            return response()->json(['message' => 'Article introuvable.'], 404);
        }
    }

    /**
     * List all articles owned by the Sanctum-authenticated author.
     */
    public function myArticles(Request $request): AnonymousResourceCollection
    {
        $articles = $this->articleService->listArticlesForAuthor($request->user());

        return ArticleResource::collection($articles);
    }

    /**
     * Create a new draft article for the Sanctum-authenticated author.
     */
    public function store(StoreArticleRequest $request): JsonResponse
    {
        $article = $this->articleService->createArticleForUser(
            $request->user(),
            $request->validated()
        );

        return (new ArticleResource($article))
            ->response()
            ->setStatusCode(201);
    }

    private function cleanQueryParam(mixed $value): ?string
    {
        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }
}
