<?php

namespace App\Providers;

use App\Services\ImageCompressionService;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Storage;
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

        // ── 全局图片压缩：FileUpload 组件（客户端缩放，上传前在浏览器完成） ──
        FileUpload::configureUsing(function (FileUpload $component) {
            $component
                ->imageResizeMode('contain')
                ->imageResizeTargetWidth(2000)
                ->imageResizeTargetHeight(2000)
                ->imageResizeUpscale(false);
        });

        // ── 全局图片压缩：RichEditor 富文本附件（服务端压缩后存储） ──
        RichEditor::configureUsing(function (RichEditor $richEditor) {
            $richEditor->saveUploadedFileAttachmentsUsing(function (TemporaryUploadedFile $file, RichEditor $component) {
                // 先压缩临时文件（Trix 编辑器无客户端缩放能力）
                $mime = $file->getMimeType();
                if ($mime && str_starts_with($mime, 'image/')) {
                    ImageCompressionService::compressIfNeeded($file->getRealPath());
                }

                // 复刻 Filament 默认的 handleFileAttachmentUpload 逻辑
                $storeMethod = $component->getFileAttachmentsVisibility() === 'public' ? 'storePublicly' : 'store';

                return $file->{$storeMethod}(
                    $component->getFileAttachmentsDirectory(),
                    $component->getFileAttachmentsDiskName(),
                );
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
