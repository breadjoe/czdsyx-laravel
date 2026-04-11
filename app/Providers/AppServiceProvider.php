<?php

namespace App\Providers;

use App\Services\ImageCompressionService;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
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

        // ── 全局图片压缩：FileUpload 组件 ──
        FileUpload::configureUsing(function (FileUpload $component) {
            $component->afterStateUpdated(function ($state) {
                if ($state === null) {
                    return;
                }

                // 兼容 multiple() 模式（数组）和单文件
                $files = is_array($state) ? $state : [$state];

                foreach ($files as $file) {
                    if (!$file instanceof TemporaryUploadedFile) {
                        continue;
                    }

                    $mime = $file->getMimeType();
                    if ($mime && str_starts_with($mime, 'image/')) {
                        ImageCompressionService::compressIfNeeded($file->getRealPath());
                    }
                }
            });
        });

        // ── 全局图片压缩：RichEditor 富文本附件 ──
        RichEditor::configureUsing(function (RichEditor $component) {
            $component->saveUploadedFileAttachmentsUsing(function (TemporaryUploadedFile $file, $component, $record) {
                // 先压缩临时文件
                $mime = $file->getMimeType();
                if ($mime && str_starts_with($mime, 'image/')) {
                    ImageCompressionService::compressIfNeeded($file->getRealPath());
                }

                // 按 Filament 默认逻辑存储附件
                $disk = $component->getFileAttachmentsDisk();
                $directory = $component->getFileAttachmentsDirectory();
                $visibility = $component->getFileAttachmentsVisibility();

                $storedPath = $file->storeAs(
                    $directory,
                    $file->getClientOriginalName(),
                    [
                        'disk' => $disk,
                        'visibility' => $visibility,
                    ],
                );

                return \Illuminate\Support\Facades\Storage::disk($disk)->url($storedPath);
            });
        });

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
