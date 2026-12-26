<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/**
 * Guarda cada imagem em três larguras WebP para o site e uma JPG 1200x630
 * para o cartão das redes sociais. O banco guarda só o caminho base.
 */
class ImageStore
{
    public const WIDTHS = [480, 960, 1600];

    public function store(string $file, string $folder): string
    {
        $base = trim($folder, '/').'/'.Str::lower(Str::ulid());
        $manager = new ImageManager(new Driver);
        $disk = Storage::disk('public');

        foreach (self::WIDTHS as $width) {
            $image = $manager->read($file)->scaleDown(width: $width);
            $disk->put("$base-$width.webp", (string) $image->toWebp(80));
        }
        $disk->put("$base-social.jpg", (string) $manager->read($file)->cover(1200, 630)->toJpeg(82));

        return $base;
    }

    public function delete(?string $base): void
    {
        if ($base) {
            Storage::disk('public')->delete([
                ...array_map(fn ($w) => "$base-$w.webp", self::WIDTHS),
                "$base-social.jpg",
            ]);
        }
    }

    public static function url(string $base, int|string $size): string
    {
        return Storage::disk('public')->url($size === 'social' ? "$base-social.jpg" : "$base-$size.webp");
    }

    public static function srcset(string $base): string
    {
        return implode(', ', array_map(fn ($w) => self::url($base, $w)." {$w}w", self::WIDTHS));
    }
}
