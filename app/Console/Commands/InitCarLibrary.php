<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;

class InitCarLibrary extends Command
{
    protected $signature = 'car-library:init
        {--brands= : 仅处理指定品牌（逗号分隔）}
        {--skip-existing : 跳过已有图片}
        {--delay=1.0 : 下载间隔秒数}';

    protected $description = '初始化车型图库 - 从网络下载各车型图片';

    public function handle(): int
    {
        // Export config to JSON
        $jsonPath = base_path('scripts/car_library.json');
        $library = config('car_library');
        file_put_contents($jsonPath, json_encode($library, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        $uploadsRoot = rtrim(config('filesystems.disks.site_uploads.root'), '/');
        $outputDir = $uploadsRoot . '/car-library';
        $script = base_path('scripts/init_car_library.py');

        $cmd = ['python3', $script, '--config', $jsonPath, '--output', $outputDir];

        if ($this->option('skip-existing')) {
            $cmd[] = '--skip-existing';
        }

        if ($brands = $this->option('brands')) {
            $cmd[] = '--brands';
            foreach (explode(',', $brands) as $b) {
                $cmd[] = trim($b);
            }
        }

        $cmd[] = '--delay';
        $cmd[] = $this->option('delay');

        $this->info('Starting car library initialization...');
        $this->info("Output: {$outputDir}");

        $result = Process::timeout(600)->run($cmd);

        $this->line($result->output());

        if (!$result->successful()) {
            $this->error($result->errorOutput());
            return 1;
        }

        $this->info('Car library initialization complete!');
        return 0;
    }
}
