<x-filament-panels::page>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="p-5 bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="text-3xl font-bold text-primary-600">{{ $stats['news'] ?? 0 }}</div>
            <div class="text-sm text-gray-500 mt-1">文章静态 HTML（news/）</div>
        </div>
        <div class="p-5 bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="text-3xl font-bold text-warning-600">{{ $stats['category'] ?? 0 }}</div>
            <div class="text-sm text-gray-500 mt-1">分类静态 HTML（category/）</div>
        </div>
        <div class="p-5 bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="text-3xl font-bold text-success-600">{{ $stats['total'] ?? 0 }}</div>
            <div class="text-sm text-gray-500 mt-1">合计静态文件</div>
        </div>
    </div>

    <div class="p-5 bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-200 dark:border-blue-800">
        <h3 class="font-semibold text-blue-800 dark:text-blue-300 mb-2">静态 HTML 说明</h3>
        <ul class="text-sm text-blue-700 dark:text-blue-400 space-y-1 list-disc list-inside">
            <li>生成后静态文件保存在 <code class="bg-blue-100 px-1 rounded">public/news/{id}.html</code> 和 <code class="bg-blue-100 px-1 rounded">public/category/{id}.html</code></li>
            <li>Nginx 的 <code>try_files $uri</code> 规则会自动优先返回静态文件，节省 PHP 资源</li>
            <li>编辑文章保存后，对应静态文件<strong>自动删除</strong>，下次访问动态重新生成</li>
            <li>点击"批量生成"可为所有已发布文章预生成静态文件，提升访问速度</li>
        </ul>
    </div>

    <div class="mt-4 p-5 bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-700">
        <h3 class="font-semibold text-gray-800 dark:text-gray-200 mb-2">Artisan 命令行</h3>
        <div class="text-sm font-mono space-y-1 text-gray-600 dark:text-gray-400">
            <div class="p-2 bg-gray-100 dark:bg-gray-800 rounded">php artisan html:generate --all</div>
            <div class="p-2 bg-gray-100 dark:bg-gray-800 rounded">php artisan html:generate --article=123</div>
            <div class="p-2 bg-gray-100 dark:bg-gray-800 rounded">php artisan html:generate --sitemap</div>
            <div class="p-2 bg-gray-100 dark:bg-gray-800 rounded">php artisan html:generate --clean</div>
        </div>
    </div>
</x-filament-panels::page>
