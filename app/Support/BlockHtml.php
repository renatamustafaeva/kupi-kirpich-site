<?php

namespace App\Support;

use App\Models\Block;
use Dom\Element;
use Dom\HTMLDocument;
use Dom\Text;
use Dom\XPath;
use InvalidArgumentException;

/**
 * Правка html блоков по номеру элемента. Номера ставит editable() и по тому же порядку находит apply(),
 * поэтому в базу попадает только то, что человек изменил, а не вся страница из браузера.
 */
class BlockHtml
{
    /** Что остается внутри текста, остальные теги снимаются. */
    private const INLINE = ['a', 'b', 'strong', 'i', 'em', 'span', 'small', 'sup', 'sub', 'br'];

    private const DROP = 'script,style,iframe,object,embed,svg,math,template,link,meta,form,input,textarea,select,button,img,video';

    private const ATTRS = [
        'a' => ['href'],
        'img' => ['src', 'alt'],
        'video' => ['src', 'poster'],
        'input' => ['placeholder'],
        'textarea' => ['placeholder'],
    ];

    private static function body(string $html): Element
    {
        return HTMLDocument::createFromString("<!DOCTYPE html><html><head></head><body>$html</body></html>", LIBXML_NOERROR, 'UTF-8')->body
            ?? throw new InvalidArgumentException('Пустой документ');
    }

    /** @return list<Element> */
    private static function kids(Element $el): array
    {
        return array_values(array_filter(iterator_to_array($el->childNodes), fn ($n) => $n instanceof Element));
    }

    private static function outer(Element $el): string
    {
        /** @var HTMLDocument $doc */
        $doc = $el->ownerDocument;

        return $doc->saveHtml($el);
    }

    public static function normalize(string $html): string
    {
        return trim(self::body(trim($html))->innerHTML);
    }

    /** @return list<array{string, string}> [название, html] разделов верхнего уровня */
    public static function split(string $html): array
    {
        $blocks = [];
        foreach (self::kids(self::body($html)) as $el) {
            $blocks[] = [mb_strimwidth(trim(preg_replace('/\s+/u', ' ', $el->querySelector('h1,h2')->textContent ?? 'Блок')), 0, 60, '…'), self::outer($el)];
        }

        return $blocks;
    }

    /**
     * Html для режима правки: data-i у каждого элемента, данные из настроек неизменяемыми вставками.
     *
     * @param  array<string, string>  $tokens
     */
    public static function editable(string $html, array $tokens, ?Block $block = null): string
    {
        $body = self::body($html);
        foreach ($body->querySelectorAll('*') as $i => $el) {
            $el->setAttribute('data-i', (string) $i);
            // Исходные значения со вставками: [phone] не должен превратиться в обычный номер. Скобки другие, чтобы вставка не раскрылась.
            if ($el->hasAttribute('href')) {
                $el->setAttribute('data-h', strtr($el->getAttribute('href'), '[]', '{}'));
            } elseif (strtolower($el->tagName) === 'select') {
                $labels = array_map(fn ($o) => strtr(trim($o->textContent), '[]', '{}'), iterator_to_array($el->querySelectorAll('option')));
                $el->setAttribute('data-opts', implode("\n", $labels));
            }
        }
        if ($block) {
            foreach (self::kids($body) as $root) {
                $root->setAttribute('data-b', (string) $block->id);
                $root->setAttribute('data-block', json_encode(['hash' => $block->hash(), 'name' => $block->name, 'custom' => $block->is_custom, 'visible' => $block->is_visible, 'common' => str_starts_with($block->page, '_'), 'undo' => $block->versions()->count()], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
            }
        }

        $doc = $body->ownerDocument;
        foreach (iterator_to_array((new XPath($doc))->query('.//text()[contains(., "[")]', $body)) as $text) {
            if (! $text instanceof Text || $text->parentElement?->closest('option,textarea,svg')) {
                continue;
            }
            $parts = preg_split('/\[(\w+)\]/', $text->data, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [];
            foreach ($parts as $n => $part) {
                if ($n % 2 === 0) {
                    $text->before($part);
                } elseif (isset($tokens[$part])) {
                    $chip = $doc->createElement('span');
                    $chip->setAttribute('class', 'ed-t');
                    $chip->setAttribute('data-t', $part);
                    $chip->setAttribute('contenteditable', 'false');
                    $chip->textContent = $tokens[$part];
                    $text->before($chip);
                } else {
                    $text->before("[$part]");
                }
            }
            $text->remove();
        }

        return $body->innerHTML;
    }

    /**
     * @param  list<array{i: int, html?: string, options?: list<string>, attrs?: array<string, string>}>  $changes
     * @param  array{do: string, i: int}|null  $op  действие с повторяющимся элементом: dup, del, up, down
     * @param  list<string>  $tokens  известные вставки
     */
    public static function apply(string $html, array $changes, ?array $op, array $tokens): string
    {
        $body = self::body($html);
        $els = iterator_to_array($body->querySelectorAll('*'));
        $get = fn (int $i): Element => $els[$i] ?? throw new InvalidArgumentException('Элемент не найден');

        foreach ($changes as $change) {
            $el = $get($change['i']);
            $tag = strtolower($el->tagName);
            if (isset($change['html'])) {
                if ($el->closest('svg')) {
                    $el->textContent = trim(strip_tags($change['html']));
                } elseif ($el->querySelector(self::DROP) || in_array($tag, ['script', 'style'], true)) {
                    throw new InvalidArgumentException('Этот элемент нельзя править как текст');
                } else {
                    $el->innerHTML = self::clean($change['html'], $el->innerHTML, $tokens);
                }
            }
            if (isset($change['options']) && $tag === 'select' && $el->querySelector('option[value]')) {
                $options = iterator_to_array($el->querySelectorAll('option'));
                if (count($options) !== count($change['options'])) {
                    throw new InvalidArgumentException('По этому списку считает калькулятор: можно менять названия, но не число строк');
                }
                foreach ($options as $n => $option) {
                    $option->textContent = $change['options'][$n];
                }
            } elseif (isset($change['options']) && $tag === 'select') {
                $el->textContent = '';
                foreach ($change['options'] as $label) {
                    $option = $el->ownerDocument->createElement('option');
                    $option->textContent = $label;
                    $el->append($option);
                }
            }
            foreach ($change['attrs'] ?? [] as $name => $value) {
                if (! in_array($name, self::ATTRS[$tag] ?? [], true)) {
                    throw new InvalidArgumentException("Нельзя менять $name");
                }
                self::setAttr($el, $name, trim($value));
            }
        }

        if ($op) {
            self::move($get($op['i']), $op['do']);
        }

        return trim($body->innerHTML);
    }

    private static function setAttr(Element $el, string $name, string $value): void
    {
        if (str_contains((string) $el->getAttribute($name), '[p_')) {
            throw new InvalidArgumentException('Это берется из карточки товара, меняйте в разделе «Товары и цены»');
        }
        if ($name === 'href' && ! self::safeHref($value)) {
            throw new InvalidArgumentException('Ссылка должна начинаться с https://, /, #, tel: или mailto:');
        }
        if (in_array($name, ['src', 'poster'], true) && ! preg_match('~^/(img|video|uploads)/[\w./-]+$~', $value)) {
            throw new InvalidArgumentException('Файл должен быть загружен на сайт');
        }
        $el->setAttribute($name, $value);
        if ($name === 'href') {
            if (str_starts_with($value, 'http')) {
                $el->setAttribute('target', '_blank');
                $el->setAttribute('rel', 'noopener');
            } else {
                $el->removeAttribute('target');
            }
        }
    }

    private static function safeHref(string $value): bool
    {
        return (bool) preg_match('~^(https?://|mailto:|tel:|/|#|\[vk\]$)~i', $value);
    }

    private static function move(Element $el, string $do): void
    {
        $same = fn (?Element $x): bool => $x !== null && $x->tagName === $el->tagName;
        $siblings = array_filter(self::kids($el->parentElement), $same);
        if ($el->closest('form,svg,head') || count($siblings) < 2 && $do !== 'dup') {
            throw new InvalidArgumentException('Этот элемент нельзя двигать или удалять');
        }
        if ($do === 'dup') {
            /** @var Element $copy */
            $copy = $el->cloneNode(true);
            foreach ([$copy, ...iterator_to_array($copy->querySelectorAll('[id]'))] as $x) {
                $x->removeAttribute('id');
            }
            $el->after($copy);
        } elseif ($do === 'del') {
            $el->remove();
        } elseif ($do === 'up' && $same($el->previousElementSibling)) {
            $el->previousElementSibling->before($el);
        } elseif ($do === 'down' && $same($el->nextElementSibling)) {
            $el->nextElementSibling->after($el);
        }
    }

    /** @param list<string> $tokens */
    private static function clean(string $html, string $old, array $tokens): string
    {
        $body = self::body($html);
        foreach (iterator_to_array($body->querySelectorAll('span[data-t]')) as $chip) {
            $key = $chip->getAttribute('data-t');
            in_array($key, $tokens, true) ? $chip->replaceWith("[$key]") : $chip->remove();
        }
        foreach (iterator_to_array($body->querySelectorAll(self::DROP)) as $el) {
            $el->remove();
        }
        foreach (iterator_to_array($body->querySelectorAll('*')) as $el) {
            $tag = strtolower($el->tagName);
            if (! in_array($tag, self::INLINE, true)) {
                $el->replaceWith(...iterator_to_array($el->childNodes));

                continue;
            }
            if ($tag === 'a' && $el->hasAttribute('data-h')) {
                $el->setAttribute('href', strtr($el->getAttribute('data-h'), '{}', '[]'));
            }
            foreach (iterator_to_array($el->attributes) as $attr) {
                $keep = match ($attr->name) {
                    'class', 'target', 'rel' => true,
                    'href' => $tag === 'a' && self::safeHref($attr->value),
                    'style' => str_contains(html_entity_decode($old), $attr->value), // свой стиль шаблона, а не вставка из Word
                    default => false,
                };
                if (! $keep) {
                    $el->removeAttribute($attr->name);
                }
            }
            if ($tag === 'span' && ! $el->hasAttributes()) {
                $el->replaceWith(...iterator_to_array($el->childNodes));
            }
        }

        return trim($body->innerHTML);
    }
}
