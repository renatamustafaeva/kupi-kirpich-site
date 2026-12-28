<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @property list<string> $formats
 * @property list<string> $uses
 * @property list<string>|null $gallery
 */
class Product extends Model
{
    public const FORMATS = ['Скол' => 'Скол (камень)', 'На сетке' => 'На сетке', 'Поштучно' => 'Поштучно'];

    public const COLORS = ['Белый', 'Бежевый', 'Серый', 'Красный', 'Коричневый', 'Черный'];

    public const USES = ['Квартира', 'Фасад', 'Ванная и кухня', 'Печи и камины'];

    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_stone' => 'boolean', 'is_base' => 'boolean', 'is_active' => 'boolean', 'in_hero' => 'boolean', 'formats' => 'array', 'uses' => 'array', 'gallery' => 'array'];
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

    /** Главное фото: кладка из нескольких кирпичей, у камня сам лист. */
    public function mainPhoto(): string
    {
        return $this->getAttribute('cover') ?: $this->image;
    }

    /** @return list<string> Галерея в карточке товара, пути от public. */
    public function photos(): array
    {
        return array_values(array_unique([$this->mainPhoto(), $this->photo, ...($this->gallery ?? [])]));
    }

    /**
     * Поля для скриптов: стена, калькулятор.
     *
     * @return array<string, mixed>
     */
    public function forJs(): array
    {
        return ['id' => $this->slug, 'n' => $this->name, 'img' => '/'.$this->image, 'hero' => $this->in_hero, 'fmt' => $this->formats, 'stone' => $this->is_stone, 'base' => $this->is_base, 'pr' => [$this->price_low, $this->price_high], 'art' => $this->sku];
    }

    public static function rub(?int $price): string
    {
        return $price ? "$price\u{00A0}₽" : 'по запросу';
    }
}
