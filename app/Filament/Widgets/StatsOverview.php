<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\VisitLog;
use App\Services\StaticHtmlService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = -1;

    protected function getStats(): array
    {
        $staticStats = app(StaticHtmlService::class)->countFiles();

        return [
            Stat::make('已发布文章', Article::where('is_published', 1)->count())
                ->description('草稿：' . Article::where('is_published', 0)->count() . ' 篇')
                ->color('success')
                ->icon('heroicon-o-document-text'),

            Stat::make('总浏览量', number_format(Article::sum('view_count')))
                ->description('全部文章累计')
                ->color('info')
                ->icon('heroicon-o-eye'),

            Stat::make('分类数量', Category::count())
                ->description('顶级：' . Category::where('parent_id', 0)->count())
                ->color('warning')
                ->icon('heroicon-o-folder'),

            Stat::make('未读留言', ContactMessage::whereNull('read_at')->count())
                ->description('点击查看留言')
                ->url(filament()->getUrl() . '/contact-messages')
                ->color('danger')
                ->icon('heroicon-o-envelope'),

            Stat::make('静态 HTML', $staticStats['total'] . ' 个')
                ->description("文章 {$staticStats['news']} / 分类 {$staticStats['category']}")
                ->color('gray')
                ->icon('heroicon-o-code-bracket'),

            Stat::make('今日访问', VisitLog::whereDate('visited_at', today())->count())
                ->description('独立 IP：' . VisitLog::whereDate('visited_at', today())->distinct('ip')->count('ip'))
                ->url(filament()->getUrl() . '/visit-logs')
                ->color('primary')
                ->icon('heroicon-o-cursor-arrow-rays'),
        ];
    }
}
