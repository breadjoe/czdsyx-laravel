<?php

namespace App\Filament\Pages;

use App\Services\StaticHtmlService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class Tools extends Page
{
    protected static ?string $navigationIcon  = 'heroicon-o-wrench-screwdriver';
    protected static ?string $navigationLabel = '工具箱';
    protected static ?string $navigationGroup = '系统设置';
    protected static ?string $title           = '工具箱';
    protected static ?int    $navigationSort  = 2;
    protected static string  $view            = 'filament.pages.tools';

    public array $stats = [];

    public function mount(): void
    {
        $this->refreshStats();
    }

    public function refreshStats(): void
    {
        $this->stats = app(StaticHtmlService::class)->countFiles();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generate_all')
                ->label('批量生成全部文章 HTML')
                ->icon('heroicon-o-arrow-path')
                ->color('primary')
                ->requiresConfirmation()
                ->modalDescription('将为所有已发布文章生成静态 HTML，文件数量较多时需要几秒到几十秒，请耐心等待。')
                ->action(function () {
                    $count = app(StaticHtmlService::class)->generateAll();
                    $this->refreshStats();
                    Notification::make()
                        ->title("成功生成 {$count} 篇文章静态 HTML")
                        ->success()
                        ->send();
                }),

            Action::make('generate_sitemap')
                ->label('生成 Sitemap')
                ->icon('heroicon-o-map')
                ->color('success')
                ->action(function () {
                    app(StaticHtmlService::class)->generateSitemap();
                    Notification::make()
                        ->title('sitemap.xml 已生成')
                        ->body('文件路径：public/sitemap.xml')
                        ->success()
                        ->send();
                }),

            Action::make('clear_static')
                ->label('清除所有静态 HTML')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalDescription('将删除 public/news/ 和 public/category/ 下所有静态 HTML，操作不可恢复。')
                ->action(function () {
                    $count = app(StaticHtmlService::class)->cleanAll();
                    $this->refreshStats();
                    Notification::make()
                        ->title("已删除 {$count} 个静态 HTML 文件")
                        ->success()
                        ->send();
                }),

            Action::make('clear_cache')
                ->label('清除 PHP 缓存')
                ->icon('heroicon-o-no-symbol')
                ->color('warning')
                ->action(function () {
                    Cache::flush();
                    Artisan::call('view:clear');
                    Artisan::call('config:clear');
                    Notification::make()
                        ->title('缓存已清除')
                        ->success()
                        ->send();
                }),
        ];
    }
}
