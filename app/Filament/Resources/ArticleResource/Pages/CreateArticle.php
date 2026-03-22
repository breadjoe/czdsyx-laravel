<?php
namespace App\Filament\Resources\ArticleResource\Pages;

use App\Filament\Resources\ArticleResource;
use App\Services\StaticHtmlService;
use App\Services\ThumbnailService;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateArticle extends CreateRecord
{
    protected static string $resource = ArticleResource::class;

    public ?string $generatedThumbnail = null;
    public ?array $lastThumbnailParams = null;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('generateThumbnail')
                ->label('生成缩略图')
                ->icon('heroicon-o-photo')
                ->color('info')
                ->modalHeading('生成 VLOG 风格缩略图')
                ->modalDescription(function () {
                    $img = $this->generatedThumbnail ?? null;
                    if (!$img) return '选择车型图库或自行提供图片，一键生成统一风格的专业缩略图。';
                    $url = '/uploads/' . ltrim($img, '/');
                    return new \Illuminate\Support\HtmlString(
                        '<div style="margin-bottom:8px;">已生成封面图：</div>'
                        . '<img src="' . e($url) . '" style="max-width:300px;max-height:180px;border-radius:8px;border:1px solid #e5e7eb;">'
                    );
                })
                ->modalWidth('lg')
                ->fillForm(function () {
                    return $this->lastThumbnailParams ?? [];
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
                    $source = null;
                    if (!empty($data['lib_car'])) {
                        [$brandKey, $modelKey] = explode('/', $data['lib_car'], 2);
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
                        Notification::make()->title('请选择图库车型、提供图片 URL 或上传图片')->danger()->send();
                        return;
                    }
                    if (empty($data['car_model'])) {
                        Notification::make()->title('请填写车型名称')->danger()->send();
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

                        $this->generatedThumbnail = $relPath;
                        $this->lastThumbnailParams = [
                            'lib_car'  => $data['lib_car'] ?? null,
                            'car_model' => $data['car_model'] ?? '',
                            'brand'    => $data['brand'] ?? '',
                            'tagline'  => $data['tagline'] ?? '',
                            'tag_text' => $data['tag_text'] ?? '音响改装案例',
                        ];

                        Notification::make()
                            ->title('缩略图生成成功')
                            ->body('保存文章时将自动设为封面图。')
                            ->success()->send();

                    } catch (\Throwable $e) {
                        Notification::make()->title('生成失败')->body($e->getMessage())->danger()->send();
                    }
                }),
        ];
    }

    protected function getFormActions(): array
    {
        return [
            Actions\Action::make('create')
                ->label('保存')
                ->action('create')
                ->color('gray'),

            Actions\Action::make('createAndPublish')
                ->label('保存并发布')
                ->icon('heroicon-o-paper-airplane')
                ->color('primary')
                ->action(function () {
                    $this->data['is_published'] = true;
                    $this->data['published_at'] = $this->data['published_at'] ?? now()->format('Y-m-d H:i:s');
                    $this->create();
                }),
        ];
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if ($this->generatedThumbnail) {
            $data['image'] = $this->generatedThumbnail;
        }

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

    protected function afterCreate(): void
    {
        if ($this->record->is_published) {
            app(StaticHtmlService::class)->generateArticle($this->record->id);
        }
    }
}
