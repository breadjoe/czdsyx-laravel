<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Category;
use App\Models\SiteConfig;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Model::shouldBeStrict(!app()->isProduction());

        // 使用 Bootstrap 3 分页样式
        Paginator::useBootstrap();

        // 向所有视图共享导航和网站配置
        View::composer('*', function ($view) {
            static $navItems = null;
            static $configs = null;

            if ($navItems === null) {
                try {
                    $navItems = Category::navItems();
                } catch (\Throwable) {
                    $navItems = collect();
                }
            }
            if ($configs === null) {
                try {
                    $configs = SiteConfig::all_configs();
                } catch (\Throwable) {
                    $configs = [];
                }
            }

            $view->with(['navItems' => $navItems, 'configs' => $configs]);
        });
    }
}
