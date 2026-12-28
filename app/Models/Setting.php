<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    protected $guarded = [];

    /** @return array<string, array{string, string, string}> ключ => [подпись, начальное значение, тип] */
    public static function fields(): array
    {
        return array_merge(...array_values(config('site.settings')));
    }

    /** @return array<string, string> Все настройки; если поле новое и в базе его нет, начальное значение. */
    public static function values(): array
    {
        return array_replace(array_map(fn (array $field) => $field[1], static::fields()), static::pluck('value', 'key')->map(fn ($v) => (string) $v)->all());
    }
}
