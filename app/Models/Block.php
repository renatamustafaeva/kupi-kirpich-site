<?php

namespace App\Models;

use App\Support\BlockHtml;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Блок страницы. page: адрес страницы, `_common` (шапка, подвал, формы), `_stone` и `_brick` (карточка товара). */
class Block extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean', 'is_custom' => 'boolean'];
    }

    /** @return HasMany<BlockVersion, $this> */
    public function versions(): HasMany
    {
        return $this->hasMany(BlockVersion::class);
    }

    /** Отпечаток: правка поверх чужой правки отклоняется. */
    public function hash(): string
    {
        return md5($this->html);
    }

    public function change(string $html): void
    {
        if ($html === $this->html) {
            return;
        }
        $this->versions()->create(['html' => $this->html]);
        $this->versions()->whereNotIn('id', $this->versions()->latest('id')->limit(30)->pluck('id'))->delete();
        $this->update(['html' => $html]);
    }

    /** @return array<string, array{string, string}> Блоки из файла: ключ => [название, html] */
    public static function templates(string $file): array
    {
        $blocks = [];
        $parts = preg_split('/<!-- block: (\w+) \| (.+?) -->/u', (string) file_get_contents(database_path("content/$file.html")), -1, PREG_SPLIT_DELIM_CAPTURE) ?: [];
        for ($i = 1; $i < count($parts); $i += 3) {
            $blocks[$parts[$i]] = [$parts[$i + 1], BlockHtml::normalize($parts[$i + 2])];
        }

        return $blocks;
    }

    /** Начальное содержимое страницы из database/content. Без меток каждый раздел верхнего уровня становится блоком. */
    public static function import(string $page, string $file): void
    {
        $blocks = static::templates($file);
        $rows = $blocks
            ? array_map(fn ($key, $b) => [$key, ...$b], array_keys($blocks), $blocks)
            : array_map(fn ($b) => [null, ...$b], BlockHtml::split((string) file_get_contents(database_path("content/$file.html"))));
        foreach ($rows as $i => [$key, $name, $html]) {
            static::create(['page' => $page, 'key' => $key, 'name' => $name, 'html' => $html, 'sort' => $i + 1]);
        }
    }
}
