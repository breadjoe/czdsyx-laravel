<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactMessageResource\Pages;
use App\Models\ContactMessage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;
    protected static ?string $navigationIcon  = 'heroicon-o-envelope';
    protected static ?string $navigationLabel = '留言管理';
    protected static ?string $navigationGroup = '互动管理';
    protected static ?string $modelLabel      = '留言';
    protected static ?string $pluralModelLabel = '留言管理';
    protected static ?int    $navigationSort  = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label('姓名')->disabled(),
            Forms\Components\TextInput::make('phone')->label('电话')->disabled(),
            Forms\Components\Textarea::make('content')->label('留言内容')->rows(5)->disabled(),
            Forms\Components\Toggle::make('is_read')->label('标记已读'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->label('姓名'),
            Tables\Columns\TextColumn::make('phone')->label('电话'),
            Tables\Columns\TextColumn::make('content')->label('留言内容')->limit(60),
            Tables\Columns\IconColumn::make('is_read')->label('已读')->boolean(),
            Tables\Columns\TextColumn::make('created_at')->label('时间')->dateTime('Y-m-d H:i')->sortable(),
        ])
        ->actions([Tables\Actions\ViewAction::make(), Tables\Actions\DeleteAction::make()])
        ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])])
        ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactMessages::route('/'),
            'view' => Pages\ViewContactMessage::route('/{record}'),
        ];
    }
}
