<?php

namespace App\Filament\Resources\CarBrandResource\Pages;

use App\Filament\Resources\CarBrandResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions;

class ListCarBrands extends ListRecords
{
    protected static string $resource = CarBrandResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            Actions\Action::make('batchUpload')
                ->label('批量上传车型图')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('info')
                ->modalHeading('批量上传车型图片')
                ->modalDescription('上传图片后自动识别品牌和车型。图片文件名格式：品牌key/车型key.jpg（如 toyota/camry.jpg），或直接上传到已有品牌下。')
                ->modalWidth('lg')
                ->form([
                    \Filament\Forms\Components\Select::make('car_brand_id')
                        ->label('目标品牌')
                        ->options(\App\Models\CarBrand::orderBy('sort_order')->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->required()
                        ->helperText('上传的图片将添加到此品牌下，文件名作为车型标识'),
                    \Filament\Forms\Components\FileUpload::make('images')
                        ->label('选择图片')
                        ->image()
                        ->multiple()
                        ->directory('car-library-tmp')
                        ->disk('site_uploads')
                        ->helperText('支持批量选择，文件名将用作车型英文标识（如 camry.jpg → camry）'),
                ])
                ->modalSubmitActionLabel('上传并添加')
                ->action(function (array $data) {
                    $brand = \App\Models\CarBrand::findOrFail($data['car_brand_id']);
                    $uploadsRoot = rtrim(config('filesystems.disks.site_uploads.root'), '/');
                    $targetDir = "{$uploadsRoot}/car-library/{$brand->key}";

                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0755, true);
                    }

                    $added = 0;
                    foreach ($data['images'] ?? [] as $tmpPath) {
                        $srcFile = "{$uploadsRoot}/{$tmpPath}";
                        if (!file_exists($srcFile)) continue;

                        $basename = pathinfo($tmpPath, PATHINFO_FILENAME);
                        $modelKey = preg_replace('/[^a-z0-9\-]/', '-', strtolower($basename));
                        $modelKey = trim(preg_replace('/-+/', '-', $modelKey), '-');

                        if (empty($modelKey)) continue;

                        $destFile = "{$targetDir}/{$modelKey}.jpg";
                        rename($srcFile, $destFile);

                        \App\Models\CarModel::updateOrCreate(
                            ['car_brand_id' => $brand->id, 'key' => $modelKey],
                            ['image' => "car-library/{$brand->key}/{$modelKey}.jpg", 'name' => $modelKey]
                        );
                        $added++;
                    }

                    // cleanup tmp dir
                    $tmpDir = "{$uploadsRoot}/car-library-tmp";
                    if (is_dir($tmpDir)) {
                        @rmdir($tmpDir);
                    }

                    \Filament\Notifications\Notification::make()
                        ->title("成功添加 {$added} 个车型图片")
                        ->body("已添加到品牌「{$brand->name}」下，请前往编辑页修改中文名称。")
                        ->success()->send();
                }),
        ];
    }
}
