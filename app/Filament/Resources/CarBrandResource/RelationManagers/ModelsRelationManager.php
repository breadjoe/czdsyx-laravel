<?php

namespace App\Filament\Resources\CarBrandResource\RelationManagers;

use App\Models\CarModel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ModelsRelationManager extends RelationManager
{
    protected static string $relationship = 'models';
    protected static ?string $title = '车型列表';
    protected static ?string $modelLabel = '车型';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(2)->schema([
                Forms\Components\TextInput::make('key')
                    ->label('英文标识')
                    ->required()
                    ->placeholder('camry')
                    ->maxLength(50)
                    ->rules(['regex:/^[a-z0-9\-]+$/'])
                    ->helperText('仅英文小写和横线'),
                Forms\Components\TextInput::make('name')
                    ->label('中文名称')
                    ->required()
                    ->placeholder('凯美瑞')
                    ->maxLength(80),
            ]),
            Forms\Components\FileUpload::make('image')
                ->label('车型图片')
                ->image()
                ->imageEditor()
                ->openable()
                ->directory('car-library')
                ->disk('site_uploads')
                ->helperText('建议 800×600 横版图片'),
            Forms\Components\TextInput::make('sort_order')
                ->label('排序')
                ->numeric()
                ->default(0),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('图片')
                    ->disk('site_uploads')
                    ->width(80)
                    ->height(60),
                Tables\Columns\TextColumn::make('name')
                    ->label('车型名称')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('key')
                    ->label('标识')
                    ->color('gray')
                    ->searchable(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('排序')
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $this->moveImageToLibrary($data);
                        return $data;
                    }),
                Tables\Actions\Action::make('batchUpload')
                    ->label('批量上传')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->color('info')
                    ->modalHeading('批量上传车型图片')
                    ->form([
                        Forms\Components\FileUpload::make('images')
                            ->label('选择图片')
                            ->image()
                            ->multiple()
                            ->directory('car-library-tmp')
                            ->disk('site_uploads')
                            ->helperText('文件名将用作车型标识（如 camry.jpg → camry），中文名稍后可逐个修改'),
                    ])
                    ->modalSubmitActionLabel('上传并添加')
                    ->action(function (array $data) {
                        $brand = $this->getOwnerRecord();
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

                            CarModel::updateOrCreate(
                                ['car_brand_id' => $brand->id, 'key' => $modelKey],
                                ['image' => "car-library/{$brand->key}/{$modelKey}.jpg", 'name' => $modelKey]
                            );
                            $added++;
                        }

                        @rmdir("{$uploadsRoot}/car-library-tmp");

                        Notification::make()
                            ->title("成功添加 {$added} 个车型")
                            ->success()->send();
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $this->moveImageToLibrary($data);
                        return $data;
                    }),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    private function moveImageToLibrary(array &$data): void
    {
        if (empty($data['image']) || empty($data['key'])) return;

        $brand = $this->getOwnerRecord();
        $uploadsRoot = rtrim(config('filesystems.disks.site_uploads.root'), '/');
        $targetDir = "car-library/{$brand->key}";
        $targetPath = "{$targetDir}/{$data['key']}.jpg";

        if (!is_dir("{$uploadsRoot}/{$targetDir}")) {
            mkdir("{$uploadsRoot}/{$targetDir}", 0755, true);
        }

        // If image was uploaded to a different location, move it
        if ($data['image'] !== $targetPath && file_exists("{$uploadsRoot}/{$data['image']}")) {
            rename("{$uploadsRoot}/{$data['image']}", "{$uploadsRoot}/{$targetPath}");
            $data['image'] = $targetPath;
        }
    }
}
