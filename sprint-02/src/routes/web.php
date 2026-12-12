<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HelloWorldController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/articles/{id}', [ArticleController::class, 'show'])
    ->whereNumber('id')
    ->name('articles.show');
Route::get('/hello', [HelloWorldController::class, 'index'])->name('hello');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::resource('categories', AdminCategoryController::class)->except(['show']);
});
