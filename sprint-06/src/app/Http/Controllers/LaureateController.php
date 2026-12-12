<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Contracts\View\View;

class LaureateController extends Controller
{
    public function __construct(
        private readonly UserService $userService
    ) {
    }

    /**
     * Display the public directory of laureates.
     */
    public function index(): View
    {
        $laureates = $this->userService->listLaureatesWithArticleCount();

        return view('laureats.index', compact('laureates'));
    }

    /**
     * Display a laureate's public profile and published articles.
     */
    public function show(int $id): View
    {
        $laureate = $this->userService->getLaureateWithPublishedArticlesOrFail($id);

        return view('laureats.show', compact('laureate'));
    }
}
