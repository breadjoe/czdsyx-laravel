<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;
    protected static ?string $navigationIcon  = 'heroicon-o-folder';
    protected static ?string $navigationLabel = '分类管理';
    protected static ?string $navigationGroup = '内容管理';
    protected static ?string $modelLabel      = '分类';
    protected static ?string $pluralModelLabel = '分类';
    protected static ?int    $navigationSort  = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make('分类设置')
                ->tabs([
                    Forms\Components\Tabs\Tab::make('基础信息')
                        ->icon('heroicon-o-folder')
                        ->schema([
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\Select::make('parent_id')
                                        ->label('父分类')
                                        ->options(Category::where('parent_id', 0)->pluck('name', 'id'))
                                        ->placeholder('（顶级分类）')
                                        ->default(0)
                                        ->searchable()
                                        ->preload()
                                        ->helperText('顶级分类会直接出现在导航中，子分类通常用于内容细分。'),
                                    Forms\Components\TextInput::make('name')
                                        ->label('分类名称')
                                        ->required()
                                        ->maxLength(100)
                                        ->placeholder('例如：关于我们 / 改装案例 / 新闻动态'),
                                    Forms\Components\TextInput::make('slug')
                                        ->label('别名（URL）')
                                        ->maxLength(100)
                                        ->placeholder('例如：about-us')
                                        ->helperText('可选。填写后更利于生成清晰链接，建议只用英文、数字和中划线。'),
                                    Forms\Components\Select::make('type')
                                        ->label('类型')
                                        ->options([
                                            'news' => '新闻动态',
                                            'case' => '案例',
                                            'product' => '产品',
                                            'page' => '单页',
                                        ])
                                        ->default('news')
                                        ->native(false)
                                        ->live()
                                        ->helperText('单页适合“关于我们 / 联系我们”这类独立内容页。'),
                                    Forms\Components\TextInput::make('sort_order')
                                        ->label('排序')
                                        ->numeric()
                                        ->default(0)
                                        ->helperText('数值越大越靠前显示。'),
                                ]),
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\FileUpload::make('image')
                                        ->label('分类图片')
                                        ->image()
                                        ->imageEditor()
                                        ->openable()
                                        ->downloadable()
                                        ->directory('category-images')
                                        ->disk('public')
                                        ->helperText('建议上传横向封面图，列表页和内页更协调。'),
                                    Forms\Components\Toggle::make('is_nav')
                                        ->label('显示在导航')
                                        ->default(true)
                                        ->inline(false)
                                        ->helperText('关闭后前台导航不展示，但内容页仍可访问。'),
                                ]),
                            Forms\Components\Placeholder::make('page_type_notice')
                                ->label('单页内容维护说明')
                                ->visible(fn (callable $get) => $get('type') === 'page')
                                ->content(function (): HtmlString {
                                    return new HtmlString('单页类型的正文内容建议在文章管理中维护：创建一篇归属当前分类的文章，再使用富文本编辑器录入正文。这样排版、SEO 和图片上传体验都更完整。');
                                })
                                ->columnSpanFull(),
                        ]),
                    Forms\Components\Tabs\Tab::make('SEO 设置')
                        ->icon('heroicon-o-magnifying-glass')
                        ->schema([
                            Forms\Components\TextInput::make('seo_title')
                                ->label('SEO 标题')
                                ->maxLength(100)
                                ->placeholder('不填则默认使用分类名称'),
                            Forms\Components\TextInput::make('seo_keywords')
                                ->label('SEO 关键词')
                                ->maxLength(200)
                                ->placeholder('多个关键词建议用英文逗号分隔'),
                            Forms\Components\Textarea::make('seo_description')
                                ->label('SEO 描述')
                                ->rows(3)
                                ->placeholder('建议控制在 80-140 字，概括该分类内容。')
                                ->columnSpanFull(),
                        ])->columns(2),
                ])
                ->columnSpanFull(),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
            Tables\Columns\TextColumn::make('name')->label('名称')->searchable(),
            Tables\Columns\TextColumn::make('parent.name')->label('父分类')->default('—'),
            Tables\Columns\TextColumn::make('type')
                ->label('类型')
                ->formatStateUsing(fn (string $state): string => [
                    'news' => '新闻动态',
                    'case' => '案例',
                    'product' => '产品',
                    'page' => '单页',
                ][$state] ?? $state)
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'news' => 'info',
                    'case' => 'success',
                    'product' => 'warning',
                    'page' => 'gray',
                    default => 'gray',
                }),
            Tables\Columns\ToggleColumn::make('is_nav')->label('导航显示'),
            Tables\Columns\TextColumn::make('sort_order')->label('排序')->sortable(),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])])
        ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
