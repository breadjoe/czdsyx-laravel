<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ExportCarLibraryJson extends Command
{
    protected $signature = 'car-library:export-json';
    protected $description = '导出车型图库配置为 JSON，供 Python 脚本使用';

    public function handle(): int
    {
        $library = config('car_library');
        $output = base_path('scripts/car_library.json');
        file_put_contents($output, json_encode($library, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        $this->info("Exported to {$output}");
        return 0;
    }
}
