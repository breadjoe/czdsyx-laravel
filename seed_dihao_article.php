<?php
/**
 * 更新文章：吉利帝豪音响升级全案：布鲁斯六喇叭系统，让每段路都有好声相伴
 *
 * 使用方法：
 * 1. 将 7 张图片上传到服务器 storage/app/public/uploads/editor/ 目录，文件名如下：
 *    - dihao-beruset-01-chanpin.jpg   （产品全家福）
 *    - dihao-beruset-02-menban-r.jpg  （右门板原始状态）
 *    - dihao-beruset-03-menban-l.jpg  （左门板原始状态）
 *    - dihao-beruset-04-geyin-laba.jpg（隔音+喇叭安装）
 *    - dihao-beruset-05-tongzhou.jpg  （同轴喇叭特写）
 *    - dihao-beruset-06-qianmen.jpg   （前门隔音完成）
 *    - dihao-beruset-07-zhongdi.jpg   （中低音喇叭特写）
 *
 * 2. 在项目根目录执行: php seed_dihao_article.php
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Article;

// --- 图片路径（使用原始文件名） ---
$imgBase = '/storage/uploads/editor';
$images = [
    "{$imgBase}/ad4bfec3fc925bb021d78924d595d978.jpg",  // 01 产品全家福
    "{$imgBase}/9063b97e999f33a4c1d5ad7b61a73edb.jpg",  // 02 右门板原始状态
    "{$imgBase}/a34cbb711f4dc7d7cd165715c692a423.jpg",  // 03 左门板原始状态
    "{$imgBase}/12df6a8b878e1555b24f9f7d2f642d95.jpg",  // 04 GT quiet隔音+喇叭
    "{$imgBase}/bed77551a9f3a4538beb1248788656af.jpg",  // 05 同轴喇叭特写
    "{$imgBase}/c0c131b16f034c2d3516bfea04c700d5.jpg",  // 06 前门隔音完成
    "{$imgBase}/c82796e53a9f02c1ab603d179e04865f.jpg",  // 07 中低音喇叭特写
];

// --- 文章正文 HTML ---
$content = <<<HTML
<h2>车型与改装方案</h2>
<p>本次改装车型为<strong>吉利帝豪</strong>，车主对原车音响效果不太满意，希望在合理预算内获得明显的音质提升。经过沟通与试听，我们为车主量身定制了<strong>布鲁斯（BERUSET）六喇叭系统</strong>方案，搭配 DSP 功放与车门隔音，全面提升车内听音体验。</p>

<h2>升级器材一览</h2>
<p>本次音响升级所使用的全套器材展示，包括布鲁斯中低音喇叭、同轴喇叭、高音头及 DSP 功放处理器。所有器材均为正品行货，品质有保障。</p>
<p><img src="{$images[0]}" alt="吉利帝豪音响升级布鲁斯六喇叭系统产品全家福"></p>

<h2>原车门板拆解</h2>
<p>拆开吉利帝豪的车门内饰板后，可以看到原车门板仅有一层薄塑料防水膜，既没有隔音止振处理，喇叭也是普通的低成本单元，声音发散、低频松软，这是原车音响效果不佳的根本原因。</p>
<p><img src="{$images[1]}" alt="吉利帝豪右门板原始状态-塑料防水膜"></p>
<p><img src="{$images[2]}" alt="吉利帝豪左门板原始状态-原车喇叭"></p>

<h2>车门隔音与喇叭安装</h2>
<p>撕掉原车塑料膜后，使用<strong>GT quiet 隔音止振材料</strong>对车门钣金进行全覆盖处理。隔音止振板能有效降低门板共振与路噪传入，同时为喇叭提供一个密封良好的"箱体"环境，让中低频更加扎实饱满。</p>
<p><img src="{$images[3]}" alt="吉利帝豪车门GT quiet隔音止振处理及喇叭安装"></p>

<p>布鲁斯同轴喇叭安装到位的特写效果，喇叭与门板紧密贴合，安装工艺规范扎实。</p>
<p><img src="{$images[4]}" alt="布鲁斯同轴喇叭安装特写"></p>

<p>前门隔音处理完成后的整体效果，高音与中低音各就各位，线材走线整洁有序。</p>
<p><img src="{$images[5]}" alt="吉利帝豪前门隔音完成及喇叭安装全貌"></p>

<h2>中低音喇叭特写</h2>
<p>布鲁斯中低音喇叭采用碳纤维编织振膜，质量轻、刚性强，中频人声醇厚细腻，低频有力而不浑浊，表现远超原车喇叭。</p>
<p><img src="{$images[6]}" alt="布鲁斯中低音喇叭碳纤维振膜特写"></p>

<h2>改装总结</h2>
<p>本次吉利帝豪音响升级采用<strong>布鲁斯六喇叭系统 + GT quiet 车门隔音</strong>的经典组合方案：</p>
<ul>
<li>前门：布鲁斯中低音喇叭 + 高音头</li>
<li>后门：布鲁斯同轴喇叭</li>
<li>DSP 功放：精准调音，充分发挥喇叭潜力</li>
<li>四门隔音：GT quiet 止振板全覆盖</li>
</ul>
<p>升级完成后，车主当场试听非常满意——人声清晰通透、低频有弹性有力度、声场定位精准，无论是流行音乐还是轻音乐都有出色表现。如果您也想提升爱车的音响品质，欢迎到店试听体验！</p>
HTML;

// --- 查找并更新文章 ---
$title = '吉利帝豪音响升级全案：布鲁斯六喇叭系统，让每段路都有好声相伴';
$article = Article::where('title', $title)->first();

if (!$article) {
    echo "❌ 未找到标题为「{$title}」的文章，请确认文章是否已创建。\n";
    echo "数据库中相似文章：\n";
    $similar = Article::where('title', 'like', '%帝豪%')
        ->orWhere('title', 'like', '%布鲁斯%')
        ->select('id', 'title')
        ->get();
    foreach ($similar as $a) {
        echo "  [{$a->id}] {$a->title}\n";
    }
    if ($similar->isEmpty()) {
        echo "  （无匹配结果）\n";
    }
    exit(1);
}

// 更新正文内容
$article->content = $content;
$article->save();

// 清除缓存
Illuminate\Support\Facades\Cache::flush();

echo "✅ 文章已更新！\n";
echo "   ID: {$article->id}\n";
echo "   标题: {$article->title}\n";
echo "   图片数: 7\n";
echo "\n请确认以下图片已上传到 storage/app/public/uploads/editor/ 目录：\n";
foreach ($images as $i => $img) {
    $filename = basename($img);
    $path = __DIR__ . "/storage/app/public/uploads/editor/{$filename}";
    $exists = file_exists($path) ? '✅' : '❌ 缺失';
    echo "  " . ($i + 1) . ". {$filename} {$exists}\n";
}
echo "\n如果图片缺失，请上传后执行: php artisan storage:link（如果还没创建软链接的话）\n";
