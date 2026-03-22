<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteConfigResource\Pages;
use App\Models\SiteConfig;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SiteConfigResource extends Resource
{
    protected static ?string $model = SiteConfig::class;
    protected static ?string $navigationIcon  = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = '配置项管理';
    protected static ?string $navigationGroup = '系统设置';
    protected static ?string $modelLabel      = '配置项';
    protected static ?string $pluralModelLabel = '配置项';
    protected static ?int    $navigationSort  = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('key')->label('配置键')->required()->maxLength(100)->disabled(fn ($record) => $record !== null),
            Forms\Components\TextInput::make('label')->label('名称')->required()->maxLength(100),
            Forms\Components\Select::make('type')
                ->label('类型')
                ->options(['input' => '文本', 'textarea' => '多行文本', 'file' => '图片/文件'])
                ->default('input')
                ->reactive(),
            Forms\Components\TextInput::make('value')
                ->label('内容')
                ->visible(fn ($get) => $get('type') === 'input'),
            Forms\Components\Textarea::make('value')
                ->label('内容')
                ->rows(4)
                ->visible(fn ($get) => $get('type') === 'textarea'),
            Forms\Components\FileUpload::make('value')
                ->label('图片')
                ->image()
                ->directory('site-configs')
                ->disk('public')
                ->visible(fn ($get) => $get('type') === 'file'),
            Forms\Components\TextInput::make('sort_order')->label('排序')->numeric()->default(0),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('key')->label('配置键')->searchable(),
            Tables\Columns\TextColumn::make('label')->label('名称'),
            Tables\Columns\TextColumn::make('value')->label('内容')->limit(60),
            Tables\Columns\TextColumn::make('sort_order')->label('排序')->sortable(),
        ])
        ->actions([Tables\Actions\EditAction::make()])
        ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiteConfigs::route('/'),
            'create' => Pages\CreateSiteConfig::route('/create'),
            'edit' => Pages\EditSiteConfig::route('/{record}/edit'),
        ];
    }
}
