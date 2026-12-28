<?php

namespace App\Support;

use App\Models\Block;
use App\Models\Product;
use App\Models\Setting;
use Dom\HTMLDocument;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;

/** Собирает страницу из блоков: подставляет [вставки] из настроек и товаров, в режиме правки размечает элементы для редактора. */
class Content
{
    /** @var array<string, string> */
    public readonly array $values;

    /** @var Collection<int, Product> */
    public readonly Collection $products;

    public function __construct(public readonly bool $edit = false, private readonly ?Product $product = null)
    {
        $this->products = Product::shown()->get();
        $s = Setting::values();
        $tel = fn (string $phone) => preg_replace('/[^\d+]/', '', $phone);
        [$stone, $brick] = array_values($this->prices());
        $s += [
            'phone_link' => $tel($s['phone']), 'phone2_link' => $tel($s['phone2']),
            'stone_low' => $stone[0] ?? '—', 'stone_high' => $stone[1] ?? '—',
            'brick_low' => $brick[0] ?? '—', 'brick_high' => $brick[1] ?? '—',
            'price_min' => $this->products->whereNotNull('price_low')->min('price_low') ?? '—',
        ];
        if ($p = $product) {
            $s += [
                'p_slug' => $p->slug, 'p_name' => $p->name, 'p_title' => $p->fullName(), 'p_desc' => $p->description, 'p_sku' => $p->sku,
                'p_cover' => '/'.$p->mainPhoto(), 'p_texture' => $p->texture, 'p_uses' => implode(', ', $p->uses),
                'p_term' => $p->is_base ? "Базовый цвет, делаем за {$s['days']} дней" : "Под заказ, {$s['days_order']} дней",
                'p_low' => Product::rub($p->price_low), 'p_high' => ($p->price_high ? 'от ' : '').Product::rub($p->price_high),
            ];
        }
        $this->values = array_map(strval(...), $s);
    }

    /** @return array{stone: array{int|null, int|null}, brick: array{int|null, int|null}} Минимальные цены по сезонам. */
    public function prices(): array
    {
        $min = fn (bool $stone, string $field) => $this->products->where('is_stone', $stone)->whereNotNull($field)->min($field);

        return ['stone' => [$min(true, 'price_low'), $min(true, 'price_high')], 'brick' => [$min(false, 'price_low'), $min(false, 'price_high')]];
    }

    public function page(string $page): HtmlString
    {
        return $this->render(Block::where('page', $page)->orderBy('sort')->get());
    }

    public function common(string $key): HtmlString
    {
        return $this->render(Block::where('page', '_common')->where('key', $key)->get());
    }

    /** Вставки в обычном тексте, например в описании для поиска. */
    public function text(string $text): string
    {
        return strtr($text, $this->pairs(false));
    }

    /** @return list<array{string, string}> Вопросы и ответы страницы для разметки schema.org. */
    public static function faq(string $html): array
    {
        if (! str_contains($html, '<details')) {
            return [];
        }
        $faq = [];
        foreach (HTMLDocument::createFromString("<!DOCTYPE html><body>$html", LIBXML_NOERROR, 'UTF-8')->querySelectorAll('.faq details') as $item) {
            $faq[] = [trim($item->querySelector('summary')->textContent ?? ''), trim($item->querySelector('p')->textContent ?? '')];
        }

        return $faq;
    }

    /** @param Collection<int, Block> $blocks */
    private function render(Collection $blocks): HtmlString
    {
        $html = $blocks->filter(fn (Block $b) => $b->is_visible || $this->edit)
            ->map(fn (Block $b) => $this->edit ? BlockHtml::editable($b->html, $this->values, $b) : $b->html)
            ->implode("\n");
        if ($this->product && ! in_array('На сетке', $this->product->formats, true)) {
            $html = preg_replace('~<tr[^>]*data-if="mesh".*?</tr>~su', '', $html);
        }

        $html = strtr($html, $this->pairs(true) + $this->widgets($html));

        return new HtmlString($this->edit ? $html : self::spaced($html));
    }

    /** Пробел между словами соседних элементов: робот снимает теги, и «Каталог</a><a>Цены» превращается в «КаталогЦены». */
    public static function spaced(string $html): string
    {
        // Соседи, которые заполняет скрипт: подпись и кнопки выбора, счетчик и кнопка.
        $html = (string) preg_replace('~(</(?:label|div|p|button)>|</b>(?=<(?:span|div))|</span>(?=<button|</div>))(?=<)~', '$1 ', $html);

        return (string) preg_replace_callback('~(?<=[^\s<>])((?:<[^<>]+>)+)(?=[\p{L}\d+«(@©№])~u', function (array $m) {
            // Одиночный тег внутри слова или числа не разрываем: м<sup>2</sup>, <b>Сев</b>Брик.
            return preg_match('~^</?(b|strong|i|em|a|span|sup|sub)\b[^>]*>$~i', $m[1]) ? $m[1] : (string) preg_replace('~^(</[^>]+>)?~', '$1 ', $m[1], 1); // после закрывающего тега: пробел внутри ссылки был бы подчеркнут
        }, $html);
    }

    /** @return array<string, string> */
    private function pairs(bool $escape): array
    {
        $pairs = [];
        foreach ($this->values as $key => $value) {
            $pairs["[$key]"] = $escape ? e($value) : $value;
        }

        return $pairs;
    }

    /** @return array<string, string> Списки товаров вместо [w:…]; считаются только те, что есть на странице. */
    private function widgets(string $html): array
    {
        $p = $this->product;
        $cards = fn (Collection $items) => $items->map(fn (Product $item) => view('site.partials.card', ['p' => $item, 's' => $this->values])->render())->implode("\n");
        $widgets = [
            '[w:stone]' => fn () => $cards($this->products->where('is_stone', true)),
            '[w:brick]' => fn () => $cards($this->products->where('is_stone', false)->where('is_base', true)),
            '[w:all]' => fn () => $cards($this->products),
            '[w:related]' => fn () => $p ? $cards($this->products->where('is_stone', $p->is_stone)->where('id', '!=', $p->id)->take(3)) : '',
            '[w:gallery]' => fn () => $p ? collect($p->photos())->map(fn ($img, $i) => '<button type="button" aria-pressed="'.($i ? 'false' : 'true').'" data-s="/'.e($img).'" aria-label="Фото '.($i + 1).'"><img src="/'.e($img).'" alt=""></button>')->implode('') : '',
            '[w:formats]' => fn () => $p ? collect($p->formats)->values()->map(fn ($f, $i) => '<button type="button" aria-pressed="'.($i ? 'false' : 'true').'">'.e($f).'</button>')->implode('') : '',
        ];

        return array_map(fn ($make) => $make(), array_filter($widgets, fn ($key) => str_contains($html, $key), ARRAY_FILTER_USE_KEY));
    }
}
