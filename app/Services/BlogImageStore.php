<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Stores uploaded blog pictures on the public disk. Big photos (straight from a phone or camera)
 * are scaled down so the blog pages stay fast; small pictures are stored as they are.
 */
class BlogImageStore
{
    // Upload limit in kilobytes, used by the validation rules (10 MB).
    public const MAX_KILOBYTES = 10240;

    public function store(UploadedFile $file, string $directory, int $maxWidth): string
    {
        $info = @getimagesize($file->getRealPath());
        $type = $info[2] ?? null;

        if (! $info || ! in_array($type, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            return $file->store($directory, 'public');
        }

        $orientation = $type === IMAGETYPE_JPEG ? $this->orientation($file) : 1;
        $tooWide = max($info[0], $info[1]) > $maxWidth;

        // Nothing to fix: keep the original file.
        if (! $tooWide && $orientation === 1 && $file->getSize() <= 1024 * 1024) {
            return $file->store($directory, 'public');
        }

        // Decoding a large photo needs more memory than PHP's default 128 MB.
        ini_set('memory_limit', '512M');

        $image = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if (! $image) {
            return $file->store($directory, 'public');
        }

        $image = $this->rotate($image, $orientation);

        if (imagesx($image) > $maxWidth) {
            $scaled = imagescale($image, $maxWidth);
            imagedestroy($image);
            $image = $scaled;
        }

        $extension = match ($type) {
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_WEBP => 'webp',
            default => 'jpg',
        };

        ob_start();
        match ($type) {
            IMAGETYPE_PNG => (function () use ($image) {
                imagesavealpha($image, true);
                imagepng($image, null, 6);
            })(),
            IMAGETYPE_WEBP => imagewebp($image, null, 82),
            default => imagejpeg($image, null, 82),
        };
        $contents = (string) ob_get_clean();
        imagedestroy($image);

        $path = trim($directory, '/').'/'.Str::random(40).'.'.$extension;
        Storage::disk('public')->put($path, $contents);

        return $path;
    }

    // Phones save photos sideways and set an EXIF flag to turn them; re-encoding drops that flag.
    private function orientation(UploadedFile $file): int
    {
        if (! function_exists('exif_read_data')) {
            return 1;
        }

        $exif = @exif_read_data($file->getRealPath());

        return (int) ($exif['Orientation'] ?? 1);
    }

    private function rotate(GdImage $image, int $orientation): GdImage
    {
        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };

        if ($rotated !== $image && $rotated !== false) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }
}
