<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages;
use App\Models\Article;
use App\Models\Category;
use App\Services\StaticHtmlService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;
    protected static ?string $navigationIcon  = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = '文章管理';
    protected static ?string $navigationGroup = '内容管理';
    protected static ?string $modelLabel      = '文章';
    protected static ?string $pluralModelLabel = '文章';
    protected static ?int    $navigationSort  = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('基本信息')
                ->icon('heroicon-o-document-text')
                ->schema([
                    Forms\Components\Grid::make(2)
                        ->schema([
                            Forms\Components\Select::make('category_id')
                                ->label('所属分类')
                                ->options(Category::orderBy('sort_order')->pluck('name', 'id'))
                                ->required()
                                ->searchable()
                                ->preload(),
                            Forms\Components\TextInput::make('title')
                                ->label('标题')
                                ->required()
                                ->maxLength(255)
                                ->placeholder('请输入文章标题'),
                        ]),
                    Forms\Components\FileUpload::make('image')
                        ->label('封面图')
                        ->image()
                        ->imageEditor()
                        ->openable()
                        ->downloadable()
                        ->directory('article-covers')
                        ->disk('site_uploads')
                        ->helperText('建议上传 16:9 或 4:3 的横版图片，或使用「生成缩略图」按钮。'),
                    Forms\Components\Textarea::make('summary')
                        ->label('摘要')
                        ->rows(3)
                        ->maxLength(500)
                        ->placeholder('前台列表页和搜索页会优先展示摘要。'),
                ])
                ->columnSpanFull(),

            Forms\Components\Section::make('正文编辑')
                ->icon('heroicon-o-pencil-square')
                ->schema([
                    Forms\Components\RichEditor::make('content')
                        ->label('可视化编辑器')
                        ->hint('支持直接粘贴网页或公众号 HTML')
                        ->toolbarButtons([
                            'attachFiles', 'blockquote', 'bold', 'bulletList', 'codeBlock',
                            'h2', 'h3', 'italic', 'link', 'orderedList', 'redo',
                            'strike', 'underline', 'undo',
                        ])
                        ->fileAttachmentsDisk('public')
                        ->fileAttachmentsDirectory('uploads/editor')
                        ->extraAttributes(['style' => 'min-height: 520px;'])
                        ->columnSpanFull(),
                    Forms\Components\Section::make('原始 HTML（高级）')
                        ->description('此处留空即可。仅在需要粘贴完整 HTML 代码时使用，保存后会覆盖上方编辑器内容。')
                        ->schema([
                            Forms\Components\Textarea::make('content_raw')
                                ->label('原始 HTML')
                                ->rows(20)
                                ->placeholder('如需粘贴原始 HTML，请在此输入…')
                                ->columnSpanFull()
                                ->extraAttributes(['style' => 'font-family:monospace;font-size:12px;']),
                        ])
                        ->collapsed()
                        ->collapsible(),
                ])
                ->collapsible()
                ->columnSpanFull(),

            Forms\Components\Section::make('SEO 设置')
                ->icon('heroicon-o-magnifying-glass')
                ->schema([
                    Forms\Components\TextInput::make('seo_title')
                        ->label('SEO 标题')
                        ->maxLength(100)
                        ->placeholder('不填则默认使用文章标题'),
                    Forms\Components\TextInput::make('seo_keywords')
                        ->label('关键词')
                        ->maxLength(200),
                    Forms\Components\Textarea::make('seo_description')
                        ->label('描述')
                        ->rows(3)
                        ->maxLength(300),
                ])
                ->columns(1)
                ->collapsed()
                ->collapsible()
                ->columnSpanFull(),

            Forms\Components\Section::make('发布设置')
                ->icon('heroicon-o-paper-airplane')
                ->schema([
                    Forms\Components\Toggle::make('is_published')
                        ->label('发布')
                        ->default(true)
                        ->inline(false),
                    Forms\Components\TextInput::make('sort_order')
                        ->label('排序（越小越前）')
                        ->numeric()
                        ->default(0),
                    Forms\Components\DateTimePicker::make('published_at')
                        ->label('发布时间'),
                ])
                ->columns(3)
                ->collapsed()
                ->collapsible()
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('封面')
                    ->disk('site_uploads')
                    ->width(80)->height(60)
                    ->defaultImageUrl('/images/no-image.png'),
                Tables\Columns\TextColumn::make('title')
                    ->label('标题')
                    ->searchable()
                    ->limit(40),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('分类')
                    ->badge()
                    ->sortable(),
                Tables\Columns\ToggleColumn::make('is_published')
                    ->label('已发布')
                    ->afterStateUpdated(function ($record, $state) {
                        $svc = app(StaticHtmlService::class);
                        if ($state) {
                            if (!$record->published_at) {
                                $record->update(['published_at' => now()]);
                            }
                            $svc->generateArticle($record->id);
                        } else {
                            $svc->deleteArticle($record->id);
                        }
                    }),
                Tables\Columns\TextColumn::make('view_count')
                    ->label('浏览')
                    ->sortable(),
                Tables\Columns\TextColumn::make('published_at')
                    ->label('发布时间')
                    ->dateTime('Y-m-d')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('分类')
                    ->options(Category::orderBy('sort_order')->pluck('name', 'id')),
                Tables\Filters\TernaryFilter::make('is_published')
                    ->label('发布状态'),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('预览')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn ($record) => route('article.show', $record->id))
                    ->openUrlInNewTab()
                    ->color('gray'),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('publish')
                        ->label('批量发布')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn ($records) => $records->each->update(['is_published' => true]))
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('unpublish')
                        ->label('批量下线')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->action(fn ($records) => $records->each->update(['is_published' => false]))
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}
