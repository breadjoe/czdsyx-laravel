<?php

namespace App\Filament\Pages;

use App\Models\SiteConfig;
use App\Services\StaticHtmlService;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SeoSettings extends Page
{
    protected static ?string $navigationIcon  = 'heroicon-o-magnifying-glass';
    protected static ?string $navigationLabel = 'SEO 与网站设置';
    protected static ?string $navigationGroup = '系统设置';
    protected static ?string $title           = 'SEO 与网站设置';
    protected static ?int    $navigationSort  = 1;
    protected static string  $view            = 'filament.pages.seo-settings';

    public ?array $data = [];

    private static function keys(): array
    {
        return [
            'company_name', 'hot_tel', 'address', 'wechat_id', 'email',
            'seo_title', 'seo_keyword', 'seo_description',
            'seo_title_template',
            'analytics_baidu', 'analytics_ga',
            'robots_content',
            'geo_region', 'geo_placename', 'geo_latitude', 'geo_longitude',
            'geo_business_type', 'geo_opening_hours', 'geo_price_range',
        ];
    }

    public function mount(): void
    {
        $defaults = [
            'company_name'       => '常州道声',
            'hot_tel'            => '18796987555',
            'address'            => '江苏省常州市钟楼区怀德中路275号',
            'wechat_id'          => '18915833160',
            'wechat_qr'          => '',
            'email'              => '',
            'seo_title'          => '常州音响改装,常州汽车音响',
            'seo_keyword'        => '常州音响改装,常州汽车音响,常州道声',
            'seo_description'    => '常州道声主营汽车音响改装、隔音工程',
            'seo_title_template' => '%s - 常州道声',
            'analytics_baidu'   => '',
            'analytics_ga'      => '',
            'robots_content'    => "User-agent: *\nAllow: /\nSitemap: " . url('/sitemap.xml'),
            'geo_region'        => 'CN-JS',
            'geo_placename'     => '常州市',
            'geo_latitude'      => '31.7713',
            'geo_longitude'     => '119.9741',
            'geo_business_type' => 'AutoRepair',
            'geo_opening_hours' => '08:30-18:00',
            'geo_price_range'   => '$$',
        ];
        $values = [];
        foreach (static::keys() as $key) {
            $values[$key] = SiteConfig::get($key, $defaults[$key] ?? '');
        }
        $this->form->fill($values);
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make('设置')
                ->tabs([
                    Forms\Components\Tabs\Tab::make('基础信息')
                        ->icon('heroicon-o-building-office')
                        ->schema([
                            Forms\Components\TextInput::make('company_name')->label('公司名称')->required(),
                            Forms\Components\TextInput::make('hot_tel')->label('咨询热线'),
                            Forms\Components\TextInput::make('address')->label('公司地址')->columnSpanFull(),
                            Forms\Components\TextInput::make('wechat_id')
                                ->label('微信号')
                                ->helperText('用于前台展示，访客添加或扫码联系'),
                            Forms\Components\TextInput::make('email')->label('邮箱'),
                            Forms\Components\FileUpload::make('wechat_qr')
                                ->label('微信二维码图片')
                                ->helperText('上传后自动显示在前台联系区域，建议尺寸 400×400px。当前已有图片地址见下方预览。')
                                ->image()
                                ->disk('site_uploads')
                                ->directory('qr')
                                ->visibility('public')
                                ->imagePreviewHeight('160')
                                ->columnSpanFull()
                                ->dehydrateStateUsing(fn ($state) => $state), // 保持原值逻辑由 save() 处理
                            Forms\Components\Placeholder::make('wechat_qr_preview')
                                ->label('当前二维码预览')
                                ->content(function () {
                                    $url = \App\Models\SiteConfig::get('wechat_qr', '');
                                    if (!$url) return new \Illuminate\Support\HtmlString('<span style="color:#6b7280;font-size:13px;">尚未上传</span>');
                                    $full = str_starts_with($url, 'http') ? $url : url($url);
                                    return new \Illuminate\Support\HtmlString(
                                        "<img src='{$full}' style='width:120px;height:120px;object-fit:contain;border-radius:8px;border:1px solid #374151;'>"
                                    );
                                })
                                ->columnSpanFull(),
                        ])->columns(2),

                    Forms\Components\Tabs\Tab::make('SEO 设置')
                        ->icon('heroicon-o-magnifying-glass')
                        ->schema([
                            Forms\Components\TextInput::make('seo_title')
                                ->label('首页 SEO 标题')
                                ->helperText('显示在浏览器标签页')
                                ->columnSpanFull(),
                            Forms\Components\TextInput::make('seo_title_template')
                                ->label('子页面标题模板')
                                ->helperText('%s 代表页面标题，例如：%s - 常州道声')
                                ->placeholder('%s - 常州道声')
                                ->columnSpanFull(),
                            Forms\Components\Textarea::make('seo_keyword')
                                ->label('首页关键词')
                                ->helperText('多个关键词用英文逗号分隔')
                                ->rows(2)
                                ->columnSpanFull(),
                            Forms\Components\Textarea::make('seo_description')
                                ->label('首页描述')
                                ->rows(3)
                                ->columnSpanFull(),
                            Forms\Components\Textarea::make('robots_content')
                                ->label('robots.txt 内容')
                                ->helperText('保存后自动更新 public/robots.txt')
                                ->rows(6)
                                ->columnSpanFull(),
                        ]),

                    Forms\Components\Tabs\Tab::make('统计代码')
                        ->icon('heroicon-o-chart-bar')
                        ->schema([
                            Forms\Components\Textarea::make('analytics_baidu')
                                ->label('百度统计代码')
                                ->helperText('粘贴完整的 <script>...</script> 代码段')
                                ->rows(6)
                                ->columnSpanFull(),
                            Forms\Components\Textarea::make('analytics_ga')
                                ->label('Google Analytics / 其他统计代码')
                                ->rows(6)
                                ->columnSpanFull(),
                        ]),

                    Forms\Components\Tabs\Tab::make('GEO 优化')
                        ->icon('heroicon-o-globe-alt')
                        ->schema([
                            Forms\Components\Section::make('AI 搜索引擎优化 (GEO)')
                                ->description('让 ChatGPT、Perplexity、Google AI Overview 等 AI 搜索引擎更好地检索和引用网站内容。')
                                ->schema([
                                    Forms\Components\Grid::make(2)->schema([
                                        Forms\Components\TextInput::make('geo_region')
                                            ->label('地区代码')
                                            ->helperText('ISO 3166-2 格式，如 CN-JS（江苏）、CN-SH（上海）')
                                            ->placeholder('CN-JS'),
                                        Forms\Components\TextInput::make('geo_placename')
                                            ->label('城市名称')
                                            ->placeholder('常州市'),
                                    ]),
                                    Forms\Components\Grid::make(2)->schema([
                                        Forms\Components\TextInput::make('geo_latitude')
                                            ->label('纬度')
                                            ->numeric()
                                            ->helperText('可通过高德/百度地图获取')
                                            ->placeholder('31.7713'),
                                        Forms\Components\TextInput::make('geo_longitude')
                                            ->label('经度')
                                            ->numeric()
                                            ->placeholder('119.9741'),
                                    ]),
                                    Forms\Components\Grid::make(3)->schema([
                                        Forms\Components\Select::make('geo_business_type')
                                            ->label('商家类型')
                                            ->options([
                                                'AutoRepair' => '汽车维修/改装 (AutoRepair)',
                                                'AutoDealer' => '汽车经销 (AutoDealer)',
                                                'Store' => '门店 (Store)',
                                                'LocalBusiness' => '本地商家 (LocalBusiness)',
                                            ])
                                            ->helperText('Schema.org 商家类型'),
                                        Forms\Components\TextInput::make('geo_opening_hours')
                                            ->label('营业时间')
                                            ->placeholder('08:30-18:00')
                                            ->helperText('格式：开始-结束'),
                                        Forms\Components\TextInput::make('geo_price_range')
                                            ->label('价格范围')
                                            ->placeholder('$$')
                                            ->helperText('$ 低价 / $$ 中等 / $$$ 高端'),
                                    ]),
                                ])->columnSpanFull(),

                            Forms\Components\Section::make('GEO 状态预览')
                                ->schema([
                                    Forms\Components\Placeholder::make('geo_preview')
                                        ->label('')
                                        ->content(function () {
                                            $c = SiteConfig::all_configs();
                                            $lat = $c['geo_latitude'] ?? '31.7713';
                                            $lng = $c['geo_longitude'] ?? '119.9741';
                                            $region = $c['geo_region'] ?? 'CN-JS';
                                            $place = $c['geo_placename'] ?? '常州市';
                                            $type = $c['geo_business_type'] ?? 'AutoRepair';
                                            $hours = $c['geo_opening_hours'] ?? '08:30-18:00';
                                            $name = $c['company_name'] ?? '常州道声';
                                            $tel = $c['hot_tel'] ?? '';
                                            $addr = $c['address'] ?? '';

                                            $checks = [
                                                ['✅', '地理位置 Meta', "区域 {$region} · {$place} · 坐标 {$lat},{$lng}"],
                                                ['✅', 'Open Graph 标签', '全站自动输出 og:type / og:title / og:description / og:url'],
                                                ['✅', 'Canonical URL', '每个页面自动生成'],
                                                ['✅', "商家 Schema ({$type})", "{$name} · {$tel} · {$addr}"],
                                                ['✅', '文章 Schema', 'Article + BreadcrumbList 自动输出'],
                                                ['✅', 'robots.txt', 'GPTBot / ChatGPT-User / ClaudeBot / PerplexityBot 已允许'],
                                                ['✅', 'sitemap.xml', url('/sitemap.xml')],
                                            ];

                                            $html = '<div style="font-size:13px;line-height:2;">';
                                            foreach ($checks as [$icon, $label, $detail]) {
                                                $html .= "<div>{$icon} <strong>{$label}</strong> — <span style='color:#9ca3af;'>{$detail}</span></div>";
                                            }
                                            $html .= '</div>';
                                            return new \Illuminate\Support\HtmlString($html);
                                        })
                                        ->columnSpanFull(),
                                ])->columnSpanFull(),
                        ]),
                ])
                ->columnSpanFull(),
        ])->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        // 仅在文件已成功落盘后才更新二维码配置，避免把不存在的文件路径写入数据库
        if (isset($data['wechat_qr']) && is_array($data['wechat_qr']) && !empty($data['wechat_qr'])) {
            $filename = ltrim((string) reset($data['wechat_qr']), '/');

            if ($filename !== '' && Storage::disk('site_uploads')->exists($filename)) {
                $url = '/uploads/' . $filename;
                SiteConfig::updateOrCreate(
                    ['key' => 'wechat_qr'],
                    ['value' => $url, 'label' => '微信二维码', 'type' => 'input', 'is_hidden' => 0]
                );
                Cache::forget('site_config_wechat_qr');
            }
        }
        unset($data['wechat_qr'], $data['wechat_qr_preview']);

        foreach ($data as $key => $value) {
            SiteConfig::updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? '', 'label' => $key, 'type' => 'input', 'is_hidden' => 0]
            );
            Cache::forget("site_config_{$key}");
        }
        Cache::forget('site_configs_all');

        // 自动生成 robots.txt
        if (!empty($data['robots_content'])) {
            file_put_contents(public_path('robots.txt'), $data['robots_content']);
        }

        Notification::make()->title('设置已保存')->success()->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generateSitemap')
                ->label('生成 Sitemap')
                ->icon('heroicon-o-map')
                ->color('success')
                ->action(function () {
                    app(StaticHtmlService::class)->generateSitemap();
                    Notification::make()
                        ->title('sitemap.xml 已生成')
                        ->body('文件保存至 public/sitemap.xml')
                        ->success()
                        ->send();
                }),
        ];
    }
}
