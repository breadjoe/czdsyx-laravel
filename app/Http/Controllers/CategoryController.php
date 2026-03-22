<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;

class CategoryController extends Controller
{
    // 按ID加载分类
    public function show(int $id)
    {
        $category = Category::findOrFail($id);
        return $this->renderCategory($category);
    }

    // 按slug加载分类（如 /about.html）
    public function showBySlug(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        return $this->renderCategory($category);
    }

    private function renderCategory(Category $category)
    {
        // 单页类型（关于我们等）
        if ($category->type === 'page') {
            $article = Article::where('category_id', $category->id)
                ->where('is_published', 1)
                ->orderByDesc('id')
                ->first();
            return view('category.page', compact('category', 'article'));
        }

        // 列表类型：获取子分类或本分类文章
        $subCategories = Category::where('parent_id', $category->id)
            ->orderByDesc('sort_order')
            ->get();

        // 如果有子分类，获取所有子分类的文章；否则获取本分类文章
        if ($subCategories->isNotEmpty()) {
            $categoryIds = $subCategories->pluck('id')->push($category->id);
        } else {
            $categoryIds = collect([$category->id]);
        }

        // 当前筛选子分类
        $filterCategoryId = request()->integer('cid', 0);
        if ($filterCategoryId) {
            // 筛选的子分类可能自身还有下级分类，需要一起包含
            $childIds = Category::where('parent_id', $filterCategoryId)->pluck('id');
            $categoryIds = $childIds->push($filterCategoryId);
        }

        $articles = Article::whereIn('category_id', $categoryIds)
            ->where('is_published', 1)
            ->orderByDesc('id')
            ->paginate(12);

        return view('category.show', compact(
            'category', 'subCategories', 'articles', 'filterCategoryId'
        ));
    }
}
