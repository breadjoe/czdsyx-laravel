<?php

namespace App\Filament\Pages;

use App\Models\SiteConfig;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;

class HomepageConfig extends Page
{
    protected static ?string $navigationIcon  = 'heroicon-o-home';
    protected static ?string $navigationLabel = '首页配置';
    protected static ?string $navigationGroup = '内容管理';
    protected static ?string $title           = '首页配置';
    protected static ?int    $navigationSort  = 9;
    protected static string  $view            = 'filament.pages.homepage-config';

    public ?array $data = [];

    /** 所有受管理的 site_config 键及其默认值 */
    private static function defaults(): array
    {
        return [
            'home_hero_title'    => '常州道声专业汽车音响隔音',
            'home_hero_subtitle' => '专业汽车音响改装 · 隔音工程 · 魔乐歌 · 布鲁斯',
            'home_hero_btn1'     => '查看改装案例',
            'home_hero_btn2'     => '免费预约咨询',
            'home_stat1_num'     => '15+',
            'home_stat1_label'   => '年专业经验',
            'home_stat2_num'     => '3000+',
            'home_stat2_label'   => '改装案例',
            'home_stat3_num'     => '10+',
            'home_stat3_label'   => '合作品牌',
            'home_feat1_icon'    => 'fa-trophy',
            'home_feat1_title'   => '专业品牌',
            'home_feat1_desc'    => '魔乐歌、布鲁斯等顶级品牌官方授权',
            'home_feat2_icon'    => 'fa-cog',
            'home_feat2_title'   => '专业施工',
            'home_feat2_desc'    => '原车位无损安装，不破坏任何内饰',
            'home_feat3_icon'    => 'fa-headphones',
            'home_feat3_title'   => '专业调音',
            'home_feat3_desc'    => 'MECA赛事冠军调音师坐镇，极致音质',
            'home_feat4_icon'    => 'fa-check-circle',
            'home_feat4_title'   => '品质保障',
            'home_feat4_desc'    => '正品行货，施工全程质保无忧',
            'douyin_url'         => 'https://v.douyin.com/6WDWQSGincA/',
            'douyin_kouling'     => 'e76meldVR49',
            'douyin_title'       => '常州道声汽车音响',
            'douyin_subtitle'    => '钟楼区汽修保养人气榜 · 抖音官方团购',
            'douyin_price'       => '310',
            'douyin_rank'        => '钟楼区汽修保养人气榜第10名',
            'douyin_desc'        => '长按复制口令，打开抖音APP搜索即可查看门店详情与团购套餐！汽车音响改装、隔音降噪、音响升级，品质保障。',
        ];
    }

    public function mount(): void
    {
        $values = [];
        foreach (static::defaults() as $key => $default) {
            $values[$key] = SiteConfig::get($key, $default);
        }
        $this->form->fill($values);
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make('首页配置')
                ->tabs([
                    Forms\Components\Tabs\Tab::make('Hero 区块')
                        ->icon('heroicon-o-star')
                        ->schema([
                            Forms\Components\TextInput::make('home_hero_title')
                                ->label('品牌主标题')
                                ->required()
                                ->columnSpanFull(),
                            Forms\Components\TextInput::make('home_hero_subtitle')
                                ->label('副标题')
                                ->columnSpanFull(),
                            Forms\Components\TextInput::make('home_hero_btn1')
                                ->label('主按钮文字'),
                            Forms\Components\TextInput::make('home_hero_btn2')
                                ->label('次按钮文字'),
                            Forms\Components\Section::make('统计数字')
                                ->description('展示在 Hero 下方的三个亮点数据')
                                ->schema([
                                    Forms\Components\TextInput::make('home_stat1_num')->label('数字1（如 15+）'),
                                    Forms\Components\TextInput::make('home_stat1_label')->label('标签1（如 年专业经验）'),
                                    Forms\Components\TextInput::make('home_stat2_num')->label('数字2'),
                                    Forms\Components\TextInput::make('home_stat2_label')->label('标签2'),
                                    Forms\Components\TextInput::make('home_stat3_num')->label('数字3'),
                                    Forms\Components\TextInput::make('home_stat3_label')->label('标签3'),
                                ])->columns(2),
                        ])->columns(2),

                    Forms\Components\Tabs\Tab::make('特色优势')
                        ->icon('heroicon-o-sparkles')
                        ->schema([
                            Forms\Components\Section::make('特色1')
                                ->schema([
                                    Forms\Components\TextInput::make('home_feat1_icon')->label('图标（fa-xxx）')->placeholder('fa-trophy'),
                                    Forms\Components\TextInput::make('home_feat1_title')->label('标题'),
                                    Forms\Components\Textarea::make('home_feat1_desc')->label('描述')->rows(2),
                                ])->columns(3)->compact(),
                            Forms\Components\Section::make('特色2')
                                ->schema([
                                    Forms\Components\TextInput::make('home_feat2_icon')->label('图标'),
                                    Forms\Components\TextInput::make('home_feat2_title')->label('标题'),
                                    Forms\Components\Textarea::make('home_feat2_desc')->label('描述')->rows(2),
                                ])->columns(3)->compact(),
                            Forms\Components\Section::make('特色3')
                                ->schema([
                                    Forms\Components\TextInput::make('home_feat3_icon')->label('图标'),
                                    Forms\Components\TextInput::make('home_feat3_title')->label('标题'),
                                    Forms\Components\Textarea::make('home_feat3_desc')->label('描述')->rows(2),
                                ])->columns(3)->compact(),
                            Forms\Components\Section::make('特色4')
                                ->schema([
                                    Forms\Components\TextInput::make('home_feat4_icon')->label('图标'),
                                    Forms\Components\TextInput::make('home_feat4_title')->label('标题'),
                                    Forms\Components\Textarea::make('home_feat4_desc')->label('描述')->rows(2),
                                ])->columns(3)->compact(),
                        ]),

                    Forms\Components\Tabs\Tab::make('抖音团购')
                        ->icon('heroicon-o-gift')
                        ->schema([
                            Forms\Components\TextInput::make('douyin_url')
                                ->label('抖音链接')
                                ->url()
                                ->placeholder('https://v.douyin.com/...')
                                ->helperText('清空则隐藏首页团购模块')
                                ->columnSpanFull(),
                            Forms\Components\TextInput::make('douyin_kouling')
                                ->label('抖音口令')
                                ->placeholder('e76meldVR49')
                                ->helperText('填写后，首页按钮变为"复制口令"，无需登录即可引导用户打开抖音')
                                ->columnSpanFull(),
                            Forms\Components\TextInput::make('douyin_title')
                                ->label('店铺名称')
                                ->placeholder('常州道声汽车音响'),
                            Forms\Components\TextInput::make('douyin_subtitle')
                                ->label('副标题')
                                ->placeholder('钟楼区汽修保养人气榜 · 抖音官方团购'),
                            Forms\Components\TextInput::make('douyin_price')
                                ->label('人均价格')
                                ->placeholder('310')
                                ->numeric(),
                            Forms\Components\TextInput::make('douyin_rank')
                                ->label('榜单排名')
                                ->placeholder('钟楼区汽修保养人气榜第10名'),
                            Forms\Components\Textarea::make('douyin_desc')
                                ->label('描述文字')
                                ->rows(3)
                                ->columnSpanFull(),
                        ])->columns(2),
                ])
                ->columnSpanFull(),
        ])->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        foreach ($data as $key => $value) {
            SiteConfig::updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? '', 'label' => $key, 'type' => 'input', 'is_hidden' => 0]
            );
            Cache::forget("site_config_{$key}");
        }
        Cache::forget('site_configs_all');

        Notification::make()->title('首页配置已保存')->success()->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')
                ->label('预览首页')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->url(url('/'))
                ->openUrlInNewTab()
                ->color('gray'),
        ];
    }
}
