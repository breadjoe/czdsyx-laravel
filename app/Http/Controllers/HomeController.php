<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Banner;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        // 首页 Banner
        $banners = Banner::where('position', 'home')
            ->where('status', 1)
            ->orderBy('sort_order')
            ->get();

        // 改装案例（分类type=case）
        $caseCategories = Category::where('type', 'case')
            ->where('parent_id', 0)
            ->orderByDesc('sort_order')
            ->with(['articles' => function ($q) {
                $q->where('is_published', 1)
                    ->orderByDesc('id')
                    ->limit(6);
            }])
            ->get();

        // 产品系列
        $productCategories = Category::where('type', 'product')
            ->where('parent_id', 0)
            ->orderByDesc('sort_order')
            ->get();

        // 最新改装案例
        $featuredCases = Article::where('is_published', 1)
            ->whereHas('category', fn($q) => $q->where('type', 'case'))
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('home.index', compact(
            'banners', 'caseCategories',
            'productCategories', 'featuredCases'
        ));
    }

    public function search()
    {
        $keyword = trim(request('q', ''));

        $articles = collect();
        if ($keyword) {
            $articles = Article::where('is_published', 1)
                ->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%")
                        ->orWhere('summary', 'like', "%{$keyword}%")
                        ->orWhere('content', 'like', "%{$keyword}%");
                })
                ->orderByDesc('id')
                ->paginate(15);
        }

        return view('home.search', compact('articles', 'keyword'));
    }
}
