<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Файлы из админки: фото ужимается до 1920 px и webp, видео сохраняется как есть. Путь от public: uploads/… */
class Upload
{
    public static function store(UploadedFile $file): string
    {
        $dir = public_path('uploads');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = (Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'file').'-'.Str::lower(Str::random(6));

        if ($file->getMimeType() === 'video/mp4') {
            copy($file->getRealPath(), "$dir/$name.mp4");

            return "uploads/$name.mp4";
        }

        $image = @imagecreatefromstring((string) $file->getContent());
        if ($image === false) {
            throw ValidationException::withMessages(['file' => 'Не удалось прочитать фото. Подойдут JPG, PNG и WebP.']);
        }
        // Фото с телефона хранят поворот отдельно, GD его сам не применяет.
        $exif = function_exists('exif_read_data') ? @exif_read_data($file->getRealPath()) : false;
        $orientation = $exif['Orientation'] ?? 1;
        $image = imagerotate($image, [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0, 0) ?: $image;
        if (max(imagesx($image), imagesy($image)) > 1920) {
            $scale = 1920 / max(imagesx($image), imagesy($image));
            $image = imagescale($image, max(1, (int) round(imagesx($image) * $scale)), max(1, (int) round(imagesy($image) * $scale))) ?: $image;
        }
        imagepalettetotruecolor($image);
        imagesavealpha($image, true);
        imagewebp($image, "$dir/$name.webp", 85);

        return "uploads/$name.webp";
    }
}
