<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ArticleController extends Controller
{
    public function show(int $id)
    {
        $article = Article::with('category')->findOrFail($id);

        // 只展示已发布文章
        if (!$article->is_published) {
            abort(404);
        }

        // 增加浏览次数
        $article->incrementViewCount();

        $category = $article->category;

        // 相关文章（同分类）
        $related = $article->relatedArticles();

        // 上一篇 / 下一篇
        $prev = $article->prevArticle();
        $next = $article->nextArticle();

        return view('article.show', compact(
            'article', 'category', 'related', 'prev', 'next'
        ));
    }
}
