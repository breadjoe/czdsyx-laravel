<?php
namespace App\Filament\Resources\ArticleResource\Pages;

use App\Filament\Resources\ArticleResource;
use App\Services\StaticHtmlService;
use App\Services\ThumbnailService;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditArticle extends EditRecord
{
    protected static string $resource = ArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('generateThumbnail')
                ->label('生成缩略图')
                ->icon('heroicon-o-photo')
                ->color('info')
                ->modalHeading('生成 VLOG 风格缩略图')
                ->modalDescription(function () {
                    $img = $this->record->image ?? null;
                    if (!$img) return '选择车型图库或自行提供图片，一键生成统一风格的专业缩略图。';
                    $url = '/uploads/' . ltrim($img, '/');
                    return new \Illuminate\Support\HtmlString(
                        '<div style="margin-bottom:8px;">当前封面图：</div>'
                        . '<img src="' . e($url) . '" style="max-width:300px;max-height:180px;border-radius:8px;border:1px solid #e5e7eb;">'
                    );
                })
                ->modalWidth('lg')
                ->fillForm(function () {
                    return $this->record->thumbnail_params ?? [];
                })
                ->form([
                    Forms\Components\Section::make('图片来源（三选一）')
                        ->description('优先使用图库，其次网络图片，最后上传。')
                        ->schema([
                            Forms\Components\Select::make('lib_car')
                                ->label('车型图库')
                                ->options(function () {
                                    $options = [];
                                    foreach (\App\Models\CarBrand::with('models')->orderBy('sort_order')->get() as $brand) {
                                        $group = $brand->name;
                                        foreach ($brand->models as $model) {
                                            $options[$group]["{$brand->key}/{$model->key}"] = $model->name;
                                        }
                                    }
                                    if (empty($options)) {
                                        foreach (config('car_library', []) as $brandKey => $brand) {
                                            $group = $brand['label'];
                                            foreach ($brand['models'] as $modelKey => $modelName) {
                                                $options[$group]["{$brandKey}/{$modelKey}"] = $modelName;
                                            }
                                        }
                                    }
                                    return $options;
                                })
                                ->searchable()
                                ->preload()
                                ->placeholder('搜索品牌或车型，如"宝马""X5"')
                                ->helperText('选择后将使用图库图片，车型名称留空时自动填入。'),
                            Forms\Components\TextInput::make('source_url')
                                ->label('或：网络图片 URL')
                                ->url()
                                ->placeholder('粘贴车型图片地址'),
                            Forms\Components\FileUpload::make('source_file')
                                ->label('或：上传图片')
                                ->image()
                                ->directory('tmp-thumbsrc')
                                ->disk('site_uploads'),
                        ])
                        ->columns(1),

                    Forms\Components\TextInput::make('car_model')
                        ->label('车型名称（缩略图大标题）')
                        ->placeholder('例如：传祺 GS8、宝马 X5')
                        ->helperText('留空时，使用图库会自动填入品牌+车型名称')
                        ->maxLength(50),
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('brand')
                            ->label('音响品牌')
                            ->placeholder('例如：ALPINE、JBL')
                            ->maxLength(50),
                        Forms\Components\TextInput::make('tagline')
                            ->label('方案描述')
                            ->placeholder('例如：日系无损升级')
                            ->maxLength(50),
                    ]),
                    Forms\Components\TextInput::make('tag_text')
                        ->label('左上角标签')
                        ->default('音响改装案例')
                        ->maxLength(20),
                ])
                ->modalSubmitActionLabel('生成缩略图')
                ->action(function (array $data) {
                    // Determine source: car library > URL > uploaded file
                    $source = null;
                    if (!empty($data['lib_car'])) {
                        [$brandKey, $modelKey] = explode('/', $data['lib_car'], 2);
                        // Try database first
                        $dbModel = \App\Models\CarModel::whereHas('brand', fn ($q) => $q->where('key', $brandKey))
                            ->where('key', $modelKey)->first();
                        if ($dbModel && $dbModel->image) {
                            $uploadsRoot = rtrim(config('filesystems.disks.site_uploads.root'), '/');
                            if (file_exists("{$uploadsRoot}/{$dbModel->image}")) {
                                $source = $dbModel->image;
                            }
                            if (empty($data['car_model'])) {
                                $data['car_model'] = "{$dbModel->brand->name} {$dbModel->name}";
                            }
                        }
                        // Fallback to config file
                        if (!$source) {
                            $libPath = "car-library/{$brandKey}/{$modelKey}.jpg";
                            $uploadsRoot = rtrim(config('filesystems.disks.site_uploads.root'), '/');
                            if (file_exists("{$uploadsRoot}/{$libPath}")) {
                                $source = $libPath;
                            }
                            if (empty($data['car_model'])) {
                                $lib = config("car_library.{$brandKey}");
                                if ($lib) {
                                    $data['car_model'] = "{$lib['label']} " . ($lib['models'][$modelKey] ?? $modelKey);
                                }
                            }
                        }
                    }
                    if (!$source && !empty($data['source_url'])) {
                        $source = $data['source_url'];
                    }
                    if (!$source && !empty($data['source_file'])) {
                        $source = $data['source_file'];
                    }

                    if (!$source) {
                        Notification::make()
                            ->title('请选择图库车型、提供图片 URL 或上传图片')
                            ->danger()->send();
                        return;
                    }

                    if (empty($data['car_model'])) {
                        Notification::make()
                            ->title('请填写车型名称')
                            ->danger()->send();
                        return;
                    }

                    try {
                        $relPath = app(ThumbnailService::class)->generate(
                            source:   $source,
                            carModel: $data['car_model'],
                            brand:    $data['brand'] ?? '',
                            tagline:  $data['tagline'] ?? '',
                            tag:      $data['tag_text'] ?? '音响改装案例',
                        );

                        $this->record->update([
                            'image' => $relPath,
                            'thumbnail_params' => [
                                'lib_car'  => $data['lib_car'] ?? null,
                                'car_model' => $data['car_model'] ?? '',
                                'brand'    => $data['brand'] ?? '',
                                'tagline'  => $data['tagline'] ?? '',
                                'tag_text' => $data['tag_text'] ?? '音响改装案例',
                            ],
                        ]);

                        Notification::make()
                            ->title('缩略图生成成功')
                            ->body('已自动设为文章封面图。')
                            ->success()->send();

                        $this->redirect($this->getResource()::getUrl('edit', ['record' => $this->record]));

                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title('生成失败')
                            ->body($e->getMessage())
                            ->danger()->send();
                    }
                }),

            Actions\Action::make('publish')
                ->label('发布')
                ->icon('heroicon-o-paper-airplane')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('确认发布')
                ->modalDescription('发布后文章将对外可见，确定要发布吗？')
                ->visible(fn () => !$this->record->is_published)
                ->action(function () {
                    $this->record->update([
                        'is_published' => true,
                        'published_at' => $this->record->published_at ?? now(),
                    ]);
                    $this->regenerateHtml();
                    Notification::make()->title('文章已发布')->success()->send();
                    $this->redirect($this->getResource()::getUrl('index'));
                }),

            Actions\Action::make('unpublish')
                ->label('下线')
                ->icon('heroicon-o-x-circle')
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading('确认下线')
                ->modalDescription('下线后文章将不再对外可见。')
                ->visible(fn () => $this->record->is_published)
                ->action(function () {
                    $this->record->update(['is_published' => false]);
                    app(StaticHtmlService::class)->deleteArticle($this->record->id);
                    Notification::make()->title('文章已下线')->success()->send();
                    $this->redirect($this->getResource()::getUrl('index'));
                }),

            Actions\DeleteAction::make(),
        ];
    }

    protected function getFormActions(): array
    {
        return [
            Actions\Action::make('save')
                ->label('保存')
                ->action('save')
                ->color('gray'),

            Actions\Action::make('saveAndPublish')
                ->label('保存并发布')
                ->icon('heroicon-o-paper-airplane')
                ->color('primary')
                ->action(function () {
                    $this->data['is_published'] = true;
                    $this->data['published_at'] = $this->data['published_at'] ?? now()->format('Y-m-d H:i:s');
                    $this->save();
                }),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // content_raw 留空，只在用户主动粘贴 HTML 时才生效
        $data['content_raw'] = '';
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // 仅当用户在「原始 HTML」区域主动输入了内容，才用它覆盖可视化编辑器
        if (!empty($data['content_raw'])) {
            $data['content'] = $data['content_raw'];
        }
        unset($data['content_raw']);
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function afterSave(): void
    {
        $this->regenerateHtml();
    }

    private function regenerateHtml(): void
    {
        $svc = app(StaticHtmlService::class);
        if ($this->record->is_published) {
            $svc->generateArticle($this->record->id);
        } else {
            $svc->deleteArticle($this->record->id);
        }
    }
}
