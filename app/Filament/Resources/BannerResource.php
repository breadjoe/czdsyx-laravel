<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Models\Banner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;
    protected static ?string $navigationIcon  = 'heroicon-o-photo';
    protected static ?string $navigationLabel = 'Banner 管理';
    protected static ?string $navigationGroup = '内容管理';
    protected static ?string $modelLabel      = 'Banner';
    protected static ?string $pluralModelLabel = 'Banner 管理';
    protected static ?int    $navigationSort  = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\FileUpload::make('image')
                ->label('Banner图片')
                ->image()
                ->required()
                ->directory('banners')
                ->disk('site_uploads'),
            Forms\Components\TextInput::make('title')->label('标题')->maxLength(100),
            Forms\Components\TextInput::make('link')->label('点击链接')->maxLength(500),
            Forms\Components\TextInput::make('sort_order')->label('排序（越小越前）')->numeric()->default(0),
            Forms\Components\Toggle::make('status')->label('启用')->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('image')->label('图片')->width(120)->height(60)->disk('site_uploads'),
            Tables\Columns\TextColumn::make('title')->label('标题'),
            Tables\Columns\ToggleColumn::make('status')->label('启用'),
            Tables\Columns\TextColumn::make('sort_order')->label('排序')->sortable(),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])])
        ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}
