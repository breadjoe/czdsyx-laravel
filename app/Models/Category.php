<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    protected $fillable = [
        'parent_id', 'name', 'slug', 'type', 'image',
        'is_nav', 'sort_order',
        'seo_title', 'seo_keywords', 'seo_description',
    ];

    protected $casts = [
        'is_nav' => 'boolean',
    ];

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) return null;
        if (str_starts_with($this->image, 'http')) return $this->image;
        return '/uploads/' . ltrim($this->image, '/');
    }

    public function getUrlAttribute(): string
    {
        return route('category.show', $this->id);
    }

    // 获取导航菜单（顶级分类）
    public static function navItems()
    {
        return static::where('parent_id', 0)
            ->where('is_nav', 1)
            ->orderBy('sort_order', 'desc')
            ->with('children')
            ->get();
    }
}
