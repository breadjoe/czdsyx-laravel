<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FriendLinkResource\Pages;
use App\Models\FriendLink;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FriendLinkResource extends Resource
{
    protected static ?string $model = FriendLink::class;
    protected static ?string $navigationIcon  = 'heroicon-o-link';
    protected static ?string $navigationLabel = '友情链接';
    protected static ?string $navigationGroup = '内容管理';
    protected static ?string $modelLabel      = '友链';
    protected static ?string $pluralModelLabel = '友情链接';
    protected static ?int    $navigationSort  = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label('网站名称')->required()->maxLength(100),
            Forms\Components\TextInput::make('url')->label('链接地址')->required()->url()->maxLength(255),
            Forms\Components\TextInput::make('sort_order')->label('排序')->numeric()->default(0),
            Forms\Components\Toggle::make('is_active')->label('启用')->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->label('名称')->searchable(),
            Tables\Columns\TextColumn::make('url')->label('链接')->limit(50),
            Tables\Columns\ToggleColumn::make('is_active')->label('启用'),
            Tables\Columns\TextColumn::make('sort_order')->label('排序')->sortable(),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])])
        ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFriendLinks::route('/'),
            'create' => Pages\CreateFriendLink::route('/create'),
            'edit' => Pages\EditFriendLink::route('/{record}/edit'),
        ];
    }
}
