<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ModerationController as AdminModerationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dashboard\ArticleController as DashboardArticleController;
use App\Http\Controllers\Dashboard\TokenController as DashboardTokenController;
use App\Http\Controllers\HelloWorldController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaureateController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/articles/{id}', [ArticleController::class, 'show'])
    ->whereNumber('id')
    ->name('articles.show');
Route::get('/laureats', [LaureateController::class, 'index'])->name('laureates.index');
Route::get('/laureats/{id}', [LaureateController::class, 'show'])
    ->whereNumber('id')
    ->name('laureates.show');
Route::get('/hello', [HelloWorldController::class, 'index'])->name('hello');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::prefix('dashboard')->name('dashboard.')->middleware('role:admin,moderator,laureate')->group(function (): void {
        Route::resource('articles', DashboardArticleController::class)->except(['show']);
        Route::post('articles/{article}/submit', [DashboardArticleController::class, 'submit'])->name('articles.submit');
        Route::post('articles/{article}/archive', [DashboardArticleController::class, 'archive'])->name('articles.archive');
        Route::post('articles/{article}/reopen', [DashboardArticleController::class, 'reopen'])->name('articles.reopen');

        Route::get('tokens', [DashboardTokenController::class, 'index'])->name('tokens.index');
        Route::post('tokens', [DashboardTokenController::class, 'store'])->name('tokens.store');
        Route::delete('tokens/{tokenId}', [DashboardTokenController::class, 'destroy'])->name('tokens.destroy');
    });

    Route::prefix('admin')->name('admin.')->group(function (): void {
        Route::middleware('role:admin,moderator')->group(function (): void {
            Route::resource('categories', AdminCategoryController::class)->except(['show']);

            Route::middleware('active.profile')->group(function (): void {
                Route::get('moderation', [AdminModerationController::class, 'index'])->name('moderation.index');
                Route::post('moderation/{article}/publish', [AdminModerationController::class, 'publish'])->name('moderation.publish');
                Route::post('moderation/{article}/reject', [AdminModerationController::class, 'reject'])->name('moderation.reject');
            });
        });

        Route::middleware('role:admin')->group(function (): void {
            Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
            Route::put('users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.updateRole');
        });
    });
});
