<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public const FORMATS = ['Скол' => 'Скол (камень)', 'На сетке' => 'На сетке', 'Поштучно' => 'Поштучно'];

    public const COLORS = ['Белый', 'Бежевый', 'Серый', 'Красный', 'Коричневый', 'Черный'];

    public const USES = ['Квартира', 'Фасад', 'Ванная и кухня', 'Печи и камины'];

    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_stone' => 'boolean', 'is_base' => 'boolean', 'is_active' => 'boolean', 'formats' => 'array', 'uses' => 'array'];
    }

    /** @param Builder<self> $query */
    public function scopeShown(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort');
    }

    public function fullName(): string
    {
        return ($this->is_stone ? 'Гибкий камень' : 'Гибкий кирпич')." «{$this->name}»";
    }

    /** Кладка из нескольких кирпичей; у камня сам лист. */
    public function cover(): string
    {
        return $this->is_stone ? $this->image : preg_replace('/^b-/', 'c-', $this->image);
    }

    /**
     * Поля для скриптов: стена, калькулятор.
     *
     * @return array<string, mixed>
     */
    public function forJs(): array
    {
        return ['id' => $this->slug, 'n' => $this->name, 'img' => $this->image, 'fmt' => $this->formats, 'stone' => $this->is_stone, 'base' => $this->is_base, 'pr' => [$this->price_low, $this->price_high], 'art' => $this->sku];
    }

    public static function rub(?int $price): string
    {
        return $price ? "$price\u{00A0}₽" : 'по запросу';
    }
}
