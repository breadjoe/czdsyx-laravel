<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * 从旧数据库（czds_com）迁移数据到新 Laravel 表结构
 *
 * 运行方式：
 *   php artisan db:seed --class=ImportFromOldDbSeeder
 *
 * 前提：
 *   1. 旧库 czds_com 和新库 czds_laravel（APP_DB_DATABASE）都在同一 MySQL 实例
 *   2. .env 中配置了 OLD_DB_DATABASE=czds_com
 */
class ImportFromOldDbSeeder extends Seeder
{
    // 旧库名（可通过环境变量覆盖）
    private string $old = '';

    public function run(): void
    {
        $this->old = env('OLD_DB_DATABASE', 'czds_com');

        $this->command->info("开始从 {$this->old} 迁移数据...");

        // 清空目标表（避免重复），保留 auto_increment 重置
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('site_configs')->truncate();
        DB::table('categories')->truncate();
        DB::table('articles')->truncate();
        DB::table('friend_links')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->importSiteConfigs();
        $this->importCategories();
        $this->importArticles();

        $this->command->info('数据迁移完成！');
    }

    // -------------------------------------------------------
    // 1. 网站配置  ph_admin_config → site_configs
    //    字段: name(key), key(备用), value, obj_type(type)
    // -------------------------------------------------------
    private function importSiteConfigs(): void
    {
        $this->command->info('迁移网站配置...');

        $rows = DB::select("SELECT * FROM `{$this->old}`.`ph_admin_config` WHERE deleted=0 OR deleted IS NULL");

        $labels = [
            'seo_title'       => 'SEO 标题',
            'seo_keyword'     => 'SEO 关键词',
            'seo_description' => 'SEO 描述',
            'hot_tel'         => '热线电话',
            'company_name'    => '公司名称',
            'address'         => '公司地址',
            'email'           => '邮箱',
            'qq'              => 'QQ',
            'beian'           => 'ICP备案号',
            'copyright'       => '版权信息',
            'logo'            => 'Logo图片',
            'ewm'             => '微信二维码',
            'n_banner'        => '内页Banner',
        ];
        $fileKeys = ['logo', 'ewm', 'n_banner', 'index_banner'];

        $sort = 0;
        foreach ($rows as $row) {
            $key = $row->name ?? $row->key ?? null;
            if (!$key) continue;
            $type = in_array($key, $fileKeys) ? 'file' : ($row->obj_type ?? 'input');
            DB::table('site_configs')->insert([
                'key'        => $key,
                'label'      => $labels[$key] ?? $key,
                'value'      => $row->value ?? '',
                'type'       => $type,
                'sort_order' => $sort++,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('  网站配置迁移完成（' . count($rows) . ' 条）');
    }

    // -------------------------------------------------------
    // 2. 分类  ph_category → categories
    //    字段: id, category_name, category_en_name(slug),
    //          category_type(10=产品类), parent_id, image_url,
    //          is_nav, position(sort_order), seo_t/k/d, deleted
    // -------------------------------------------------------
    private function importCategories(): void
    {
        $this->command->info('迁移分类...');

        $rows = DB::select(
            "SELECT * FROM `{$this->old}`.`ph_category` WHERE deleted=0 ORDER BY parent_id, position"
        );

        // category_type 映射（旧库实际含义）
        // 10 = 页面类（关于我们等）
        // 20 = 新闻资讯类
        // 30 = 产品/案例类（音响改装、代理品牌、隔音等）
        $typeMap = [
            10 => 'page',
            20 => 'news',
            30 => 'case',
            40 => 'page',
        ];

        foreach ($rows as $row) {
            $type = $typeMap[$row->category_type ?? 40] ?? 'page';
            $image = $row->image_url ?? null;
            // 去掉可能的 /uploads/ 前缀
            if ($image && str_starts_with($image, '/uploads/')) {
                $image = ltrim(substr($image, 9), '/');
            }

            DB::table('categories')->insert([
                'id'              => $row->id,
                'parent_id'       => $row->parent_id ?? 0,
                'name'            => $row->category_name ?? '',
                'slug'            => $row->category_en_name ?? null,
                'type'            => $type,
                'image'           => $image,
                'is_nav'          => $row->is_nav ?? 1,
                'sort_order'      => $row->position ?? 0,
                'seo_title'       => $row->seo_t ?? null,
                'seo_keywords'    => $row->seo_k ?? null,
                'seo_description' => $row->seo_d ?? null,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }

        $this->command->info('  分类迁移完成（' . count($rows) . ' 条）');
    }

    // -------------------------------------------------------
    // 3. 文章  ph_news → articles
    //    字段: id, title, keyword, description(summary),
    //          content, news_status(is_published), category_id,
    //          image_url, position(sort_order), count_num(view_count),
    //          publish_time(published_at), seo_t/k/d, deleted
    // -------------------------------------------------------
    private function importArticles(): void
    {
        $this->command->info('迁移文章...');

        $batchSize = 100;
        $offset = 0;
        $total = 0;

        while (true) {
            $rows = DB::select(
                "SELECT * FROM `{$this->old}`.`ph_news` WHERE deleted=0 ORDER BY id LIMIT {$batchSize} OFFSET {$offset}"
            );
            if (empty($rows)) break;

            $insert = [];
            foreach ($rows as $row) {
                $image = $row->image_url ?? null;
                if ($image && str_starts_with($image, '/uploads/')) {
                    $image = ltrim(substr($image, 9), '/');
                }

                $publishedAt = null;
                if (!empty($row->publish_time)) {
                    try {
                        $ts = is_numeric($row->publish_time)
                            ? $row->publish_time
                            : strtotime($row->publish_time);
                        $publishedAt = $ts ? date('Y-m-d H:i:s', $ts) : null;
                    } catch (\Throwable) {}
                }

                $insert[] = [
                    'id'              => $row->id,
                    'category_id'     => $row->category_id ?? 0,
                    'title'           => $row->title ?? '',
                    'image'           => $image,
                    'summary'         => $row->description ?? null,
                    'content'         => $row->content ?? '',
                    'seo_title'       => $row->seo_t ?? null,
                    'seo_keywords'    => $row->seo_k ?? null,
                    'seo_description' => $row->seo_d ?? null,
                    'is_published'    => ($row->news_status ?? 20) == 20 ? 1 : 0,  // 旧库 news_status=20 表示已发布
                    'sort_order'      => $row->position ?? 0,
                    'view_count'      => $row->count_num ?? 0,
                    'published_at'    => $publishedAt,
                    'created_at'      => $publishedAt ?? now(),
                    'updated_at'      => now(),
                ];
            }

            DB::table('articles')->insert($insert);
            $total += count($rows);
            $offset += $batchSize;
            $this->command->info("  已处理 {$total} 篇...");
        }

        $this->command->info("  文章迁移完成（{$total} 篇）");
    }
}
