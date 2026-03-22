<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactController;

// Sitemap
Route::get('/sitemap.xml', function () {
    $articles = \App\Models\Article::where('is_published', 1)
        ->select('id', 'updated_at', 'published_at')
        ->orderByDesc('published_at')
        ->get();
    $categories = \App\Models\Category::where('is_nav', 1)
        ->select('id', 'updated_at')
        ->get();

    return response()->view('sitemap', compact('articles', 'categories'))
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

// 首页
Route::get('/', [HomeController::class, 'index'])->name('home');

// 搜索
Route::get('/search', [HomeController::class, 'search'])->name('search');

// 文章详情 - 兼容旧URL格式 /news/{id}.html
Route::get('/news/{id}.html', [ArticleController::class, 'show'])->name('article.show');
Route::get('/news/{id}', [ArticleController::class, 'show']);

// 分类列表 - 兼容旧URL格式 /category/{id}.html
Route::get('/category/{id}.html', [CategoryController::class, 'show'])->name('category.show');
Route::get('/category/{id}', [CategoryController::class, 'show']);

// 分类别名路由（导航用，如 /about /contact /case 等）
Route::get('/{slug}.html', [CategoryController::class, 'showBySlug'])->name('category.slug');
Route::get('/{slug}', [CategoryController::class, 'showBySlug'])->where('slug', '[a-z_]+');

// 联系我们表单提交
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
