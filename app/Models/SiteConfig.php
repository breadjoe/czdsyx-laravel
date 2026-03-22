<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteConfig extends Model
{
    protected $table = 'site_configs';

    protected $fillable = ['key', 'label', 'value', 'type', 'is_hidden', 'sort_order'];

    // 获取单个配置值
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember("site_config_{$key}", 3600, function () use ($key, $default) {
            $config = static::where('key', $key)->first();
            return $config ? $config->value : $default;
        });
    }

    // 获取所有配置（以key=>value形式）
    public static function all_configs(): array
    {
        return Cache::remember('site_configs_all', 3600, function () {
            return static::where('is_hidden', '!=', 1)
                ->orderByDesc('sort_order')
                ->pluck('value', 'key')
                ->toArray();
        });
    }

    // 保存后清除缓存
    protected static function boot(): void
    {
        parent::boot();
        static::saved(function ($model) {
            Cache::forget("site_config_{$model->key}");
            Cache::forget('site_configs_all');
        });
    }
}
