<?php

namespace App\Support;

use Filament\Forms\Components\FileUpload;

/** Поле «фото» для админки: старые фото из img/ и новые из uploads/. */
class PhotoField
{
    public static function make(string $name, string $label): FileUpload
    {
        return FileUpload::make($name)->label($label)
            ->image()->disk('site')->visibility('public')
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(12288)
            ->saveUploadedFileUsing(fn ($file) => Upload::store($file));
    }
}
