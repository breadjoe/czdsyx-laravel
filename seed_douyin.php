<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$items = [
    ['key' => 'douyin_url', 'value' => 'https://v.douyin.com/6WDWQSGincA/', 'label' => '抖音团购链接'],
    ['key' => 'douyin_title', 'value' => '哈曼卡顿音悦传真·汽车音响', 'label' => '抖音模块标题'],
    ['key' => 'douyin_subtitle', 'value' => '常州旗舰店 · 抖音官方团购', 'label' => '抖音模块副标题'],
    ['key' => 'douyin_desc', 'value' => '打开抖音扫码领取专属优惠券，到店即享团购特惠价格！汽车音响改装、隔音降噪、音响升级，品质保障。', 'label' => '抖音模块描述'],
];

foreach ($items as $i) {
    App\Models\SiteConfig::updateOrCreate(
        ['key' => $i['key']],
        ['value' => $i['value'], 'label' => $i['label'], 'type' => 'input', 'is_hidden' => 0]
    );
}

Illuminate\Support\Facades\Cache::flush();
echo "Done: " . count($items) . " configs seeded\n";
