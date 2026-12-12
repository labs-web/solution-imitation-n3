<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\CategoryService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryApiController extends Controller
{
    public function __construct(
        private readonly CategoryService $categoryService
    ) {
    }

    /**
     * List all categories with linked article counts.
     */
    public function index(): AnonymousResourceCollection
    {
        $categories = $this->categoryService->listCategoriesWithArticleCount();

        return CategoryResource::collection($categories);
    }

    /**
     * Store a newly created category and return HTTP 201 JSON.
     */
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->createCategory($request->validated());
        $category->loadCount('articles');

        return (new CategoryResource($category))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Update an existing category and return its JSON resource.
     */
    public function update(UpdateCategoryRequest $request, Category $category): CategoryResource
    {
        $updated = $this->categoryService->updateCategory($category, $request->validated());
        $updated->loadCount('articles');

        return new CategoryResource($updated);
    }

    /**
     * Delete an empty category or return HTTP 422 when articles are linked.
     */
    public function destroy(Category $category): JsonResponse
    {
        try {
            $this->categoryService->deleteCategory($category);

            return response()->json([
                'message' => 'Catégorie supprimée avec succès.',
            ], 200);
        } catch (DomainException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }
    }
}
