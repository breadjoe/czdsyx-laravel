<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\Log;

class StaticHtmlService
{
    /**
     * 生成单篇文章的静态 HTML，保存到 public/news/{id}.html
     */
    public function generateArticle(int $id): bool
    {
        try {
            $article = Article::with('category')->findOrFail($id);

            if (!$article->is_published) return false;

            $category = $article->category;
            $related  = $article->relatedArticles();
            $prev     = $article->prevArticle();
            $next     = $article->nextArticle();

            $html = view('article.show', compact(
                'article', 'category', 'related', 'prev', 'next'
            ))->render();

            $dir = public_path('news');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            file_put_contents(public_path("news/{$id}.html"), $html);
            return true;
        } catch (\Throwable $e) {
            Log::error("StaticHtml: article {$id} failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * 删除单篇文章的静态 HTML（文章更新后调用，确保用户看到最新内容）
     */
    public function deleteArticle(int $id): void
    {
        $path = public_path("news/{$id}.html");
        if (file_exists($path)) {
            unlink($path);
        }
    }

    /**
     * 生成所有已发布文章的静态 HTML
     */
    public function generateAll(): int
    {
        $count = 0;
        $ids   = Article::where('is_published', 1)->pluck('id');
        foreach ($ids as $id) {
            $this->generateArticle($id) && $count++;
        }
        return $count;
    }

    /**
     * 清除所有已生成的静态 HTML
     */
    public function cleanAll(): int
    {
        $count = 0;
        foreach (['news', 'category'] as $dir) {
            $path = public_path($dir);
            if (is_dir($path)) {
                foreach (glob("{$path}/*.html") as $file) {
                    unlink($file);
                    $count++;
                }
            }
        }
        return $count;
    }

    /**
     * 统计已生成的静态文件数量
     */
    public function countFiles(): array
    {
        $news     = count(glob(public_path('news') . '/*.html') ?: []);
        $category = count(glob(public_path('category') . '/*.html') ?: []);
        return ['news' => $news, 'category' => $category, 'total' => $news + $category];
    }

    /**
     * 生成分类静态 HTML，保存到 public/category/{id}.html
     */
    public function generateCategory(int $id): bool
    {
        try {
            $category  = Category::findOrFail($id);

            if ($category->type === 'page') {
                $article = Article::where('category_id', $id)
                    ->where('is_published', 1)
                    ->orderByDesc('id')
                    ->first();
                $html = view('category.page', compact('category', 'article'))->render();
            } else {
                $subCategories = Category::where('parent_id', $id)
                    ->orderByDesc('sort_order')
                    ->get();
                $categoryIds = $subCategories->isNotEmpty()
                    ? $subCategories->pluck('id')->push($id)
                    : collect([$id]);
                $filterCategoryId = 0;
                $articles = Article::whereIn('category_id', $categoryIds)
                    ->where('is_published', 1)
                    ->orderByDesc('id')
                    ->paginate(12);
                $html = view('category.show', compact(
                    'category', 'subCategories', 'articles', 'filterCategoryId'
                ))->render();
            }

            $dir = public_path('category');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            file_put_contents(public_path("category/{$id}.html"), $html);
            return true;
        } catch (\Throwable $e) {
            Log::error("StaticHtml: category {$id} failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * 生成 sitemap.xml（复用 Blade 模板，与动态路由保持一致）
     */
    public function generateSitemap(): string
    {
        $articles = Article::where('is_published', 1)
            ->select('id', 'updated_at', 'published_at')
            ->orderByDesc('published_at')
            ->get();
        $categories = Category::where('is_nav', 1)
            ->select('id', 'updated_at')
            ->get();

        $xml = view('sitemap', compact('articles', 'categories'))->render();

        $path = public_path('sitemap.xml');
        file_put_contents($path, $xml);
        return $path;
    }
}
