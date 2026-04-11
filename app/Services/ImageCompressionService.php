<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Intervention\Image\Interfaces\ImageInterface;
use Intervention\Image\Laravel\Facades\Image;

class ImageCompressionService
{
    /**
     * 如果图片文件超过大小阈值，自动压缩（缩放 + 降质量）。
     * 就地覆盖原文件，保持原格式（JPEG / PNG / WebP）。
     *
     * @param  string  $realPath           磁盘上的真实路径
     * @param  int     $maxWidth           最大宽度（px）
     * @param  int     $maxHeight          最大高度（px）
     * @param  int     $quality            JPEG / WebP 编码质量 (1-100)
     * @param  int     $sizeThresholdBytes 仅当文件 >= 此字节数时才压缩
     */
    public static function compressIfNeeded(
        string $realPath,
        int $maxWidth = 2000,
        int $maxHeight = 2000,
        int $quality = 85,
        int $sizeThresholdBytes = 512_000, // 500 KB
    ): void {
        try {
            if (!file_exists($realPath)) {
                return;
            }

            $fileSize = filesize($realPath);
            if ($fileSize < $sizeThresholdBytes) {
                return;
            }

            $mime = mime_content_type($realPath);
            if (!$mime || !str_starts_with($mime, 'image/')) {
                return;
            }

            $image = Image::read($realPath);

            // 按比例缩放到 maxWidth × maxHeight 以内（只缩小，不放大）
            $image->scaleDown($maxWidth, $maxHeight);

            // 根据原始格式编码并覆盖
            match ($mime) {
                'image/png'  => $image->toPng()->save($realPath),
                'image/webp' => $image->toWebp($quality)->save($realPath),
                'image/gif'  => null, // GIF 不压缩（可能动图）
                default      => $image->toJpeg($quality)->save($realPath),
            };

            $newSize = filesize($realPath);
            Log::info("图片压缩完成: {$realPath}，{$fileSize} → {$newSize} bytes");
        } catch (\Throwable $e) {
            Log::warning("图片压缩失败 ({$realPath}): {$e->getMessage()}");
        }
    }
}
