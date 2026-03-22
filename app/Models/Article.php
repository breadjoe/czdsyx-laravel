<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $fillable = [
        'category_id', 'title', 'image', 'summary', 'content',
        'seo_title', 'seo_keywords', 'seo_description',
        'is_published', 'sort_order', 'view_count',
        'source', 'external_url', 'published_at',
        'thumbnail_params',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'thumbnail_params' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) return null;
        if (str_starts_with($this->image, 'http')) return $this->image;
        return '/uploads/' . ltrim($this->image, '/');
    }

    public function getUrlAttribute(): string
    {
        return route('article.show', $this->id);
    }

    // 增加阅读次数
    public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }

    // 同分类相关文章
    public function relatedArticles(int $limit = 6)
    {
        return static::where('category_id', $this->category_id)
            ->where('id', '!=', $this->id)
            ->where('is_published', 1)
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    // 上一篇
    public function prevArticle(): ?self
    {
        return static::where('id', '<', $this->id)
            ->where('is_published', 1)
            ->orderByDesc('id')
            ->first();
    }

    // 下一篇
    public function nextArticle(): ?self
    {
        return static::where('id', '>', $this->id)
            ->where('is_published', 1)
            ->orderBy('id')
            ->first();
    }

    // 获取最新文章
    public static function latest_published(int $limit = 10)
    {
        return static::where('is_published', 1)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }
}
