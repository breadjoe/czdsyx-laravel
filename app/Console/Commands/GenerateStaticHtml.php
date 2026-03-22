<?php

namespace App\Console\Commands;

use App\Services\StaticHtmlService;
use Illuminate\Console\Command;

class GenerateStaticHtml extends Command
{
    protected $signature = 'html:generate
        {--all : 生成全部已发布文章的静态 HTML}
        {--article= : 生成指定文章 ID 的静态 HTML}
        {--category= : 生成指定分类 ID 的静态 HTML}
        {--sitemap : 仅生成网站地图 sitemap.xml}
        {--clean : 先清除所有已有静态 HTML 文件}';

    protected $description = '生成静态 HTML 文件（文章/分类/Sitemap）';

    public function handle(StaticHtmlService $service): int
    {
        if ($this->option('clean')) {
            $count = $service->cleanAll();
            $this->info("已清除 {$count} 个静态 HTML 文件。");
        }

        if ($this->option('sitemap')) {
            $path = $service->generateSitemap();
            $this->info("Sitemap 已生成：{$path}");
            return Command::SUCCESS;
        }

        if ($articleId = $this->option('article')) {
            $result = $service->generateArticle((int) $articleId);
            $this->info($result
                ? "文章 #{$articleId} 静态 HTML 已生成。"
                : "文章 #{$articleId} 生成失败（未发布或不存在）。");
            return Command::SUCCESS;
        }

        if ($categoryId = $this->option('category')) {
            $result = $service->generateCategory((int) $categoryId);
            $this->info($result
                ? "分类 #{$categoryId} 静态 HTML 已生成。"
                : "分类 #{$categoryId} 生成失败。");
            return Command::SUCCESS;
        }

        if ($this->option('all')) {
            $this->info('正在生成全部文章静态 HTML……');
            $bar   = $this->output->createProgressBar();
            $count = 0;

            $ids = \App\Models\Article::where('is_published', 1)->pluck('id');
            $bar->start(count($ids));

            foreach ($ids as $id) {
                $service->generateArticle($id) && $count++;
                $bar->advance();
            }
            $bar->finish();
            $this->newLine();
            $this->info("完成：共生成 {$count} 篇文章静态 HTML。");

            $this->info('正在生成 Sitemap……');
            $service->generateSitemap();
            $this->info('Sitemap 已生成。');

            return Command::SUCCESS;
        }

        $this->info('可用选项：--all | --article=N | --category=N | --sitemap | --clean');
        $stats = $service->countFiles();
        $this->table(['目录', '文件数'], [
            ['news/', $stats['news']],
            ['category/', $stats['category']],
            ['合计', $stats['total']],
        ]);

        return Command::SUCCESS;
    }
}
