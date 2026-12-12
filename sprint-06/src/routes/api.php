<?php

use App\Http\Controllers\Api\V1\ArticleApiController;
use App\Http\Controllers\Api\V1\AuthTokenController;
use App\Http\Controllers\Api\V1\CategoryApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::get('/articles', [ArticleApiController::class, 'index'])->name('articles.index');
    Route::get('/articles/{id}', [ArticleApiController::class, 'show'])
        ->whereNumber('id')
        ->name('articles.show');
    Route::post('/auth/token', [AuthTokenController::class, 'store'])->name('auth.token.store');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::delete('/auth/token', [AuthTokenController::class, 'destroy'])->name('auth.token.destroy');
        Route::get('/my-articles', [ArticleApiController::class, 'myArticles'])->name('my-articles.index');
        Route::post('/my-articles', [ArticleApiController::class, 'store'])->name('my-articles.store');

        Route::prefix('admin')->name('admin.')->middleware('role:admin,moderator')->group(function (): void {
            Route::apiResource('categories', CategoryApiController::class)->except(['show']);
        });
    });
});
