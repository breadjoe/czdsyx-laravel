<?php

namespace App\Services;

use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;

class ThumbnailService
{
    /**
     * Generate a VLOG-style thumbnail for an article.
     *
     * @param  string  $source   Source image: local path (relative to uploads root) or URL
     * @param  string  $carModel Car model name, e.g. "传祺 GS8"
     * @param  string  $brand    Audio brand, e.g. "ALPINE"
     * @param  string  $tagline  Description text, e.g. "日系无损升级"
     * @param  string  $tag      Top-left tag text
     * @return string            Relative path under the uploads disk
     */
    public function generate(
        string $source,
        string $carModel,
        string $brand = '',
        string $tagline = '',
        string $tag = '音响改装案例',
    ): string {
        $uploadsRoot = rtrim(config('filesystems.disks.site_uploads.root'), '/');
        $script = base_path('scripts/gen_thumbnail.py');

        // Determine source path
        if (Str::startsWith($source, ['http://', 'https://'])) {
            $sourcePath = $source; // URL — Python script handles download
        } else {
            $sourcePath = $uploadsRoot . '/' . ltrim($source, '/');
        }

        // Output path: article-covers/thumb-{timestamp}-{random}.jpg
        $relPath = 'article-covers/thumb-' . time() . '-' . Str::random(6) . '.jpg';
        $outputPath = $uploadsRoot . '/' . $relPath;

        $cmd = [
            'python3', $script,
            '--source', $sourcePath,
            '--output', $outputPath,
            '--car-model', $carModel,
            '--brand', $brand,
            '--tagline', $tagline,
            '--tag', $tag,
        ];

        $result = Process::timeout(30)->run($cmd);

        if (!$result->successful()) {
            throw new \RuntimeException(
                'Thumbnail generation failed: ' . $result->errorOutput()
            );
        }

        return $relPath;
    }
}
