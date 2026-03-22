<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CarBrandResource\Pages;
use App\Filament\Resources\CarBrandResource\RelationManagers;
use App\Models\CarBrand;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CarBrandResource extends Resource
{
    protected static ?string $model = CarBrand::class;
    protected static ?string $navigationIcon  = 'heroicon-o-truck';
    protected static ?string $navigationLabel = '车型图库';
    protected static ?string $navigationGroup = '内容管理';
    protected static ?string $modelLabel      = '品牌';
    protected static ?string $pluralModelLabel = '车型图库';
    protected static ?int    $navigationSort  = 8;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('品牌信息')
                ->schema([
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TextInput::make('key')
                            ->label('英文标识')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->placeholder('toyota')
                            ->helperText('用于图片目录名，仅英文小写和横线')
                            ->maxLength(50)
                            ->rules(['regex:/^[a-z0-9\-]+$/']),
                        Forms\Components\TextInput::make('name')
                            ->label('品牌名称')
                            ->required()
                            ->placeholder('丰田')
                            ->maxLength(50),
                        Forms\Components\Select::make('region')
                            ->label('地区')
                            ->options([
                                '日系' => '日系',
                                '德系' => '德系',
                                '美系' => '美系',
                                '韩系' => '韩系',
                                '国产' => '国产',
                                '英系' => '英系',
                                '瑞典' => '瑞典',
                                '意大利' => '意大利',
                                '其他' => '其他',
                            ])
                            ->default('其他'),
                    ]),
                    Forms\Components\TextInput::make('sort_order')
                        ->label('排序')
                        ->numeric()
                        ->default(0),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('品牌')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('key')
                    ->label('标识')
                    ->color('gray')
                    ->searchable(),
                Tables\Columns\TextColumn::make('region')
                    ->label('地区')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        '日系' => 'danger',
                        '德系' => 'info',
                        '美系' => 'warning',
                        '国产' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('models_count')
                    ->label('车型数')
                    ->counts('models')
                    ->sortable(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('排序')
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('region')
                    ->label('地区')
                    ->options([
                        '日系' => '日系',
                        '德系' => '德系',
                        '美系' => '美系',
                        '韩系' => '韩系',
                        '国产' => '国产',
                        '英系' => '英系',
                        '瑞典' => '瑞典',
                        '意大利' => '意大利',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ModelsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCarBrands::route('/'),
            'create' => Pages\CreateCarBrand::route('/create'),
            'edit'   => Pages\EditCarBrand::route('/{record}/edit'),
        ];
    }
}
