<?php

namespace App\Http\Controllers;

use App\Models\Block;
use App\Models\Product;
use App\Support\BlockHtml;
use App\Support\Content;
use App\Support\Upload;
use Dom\HTMLDocument;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

/** Запросы визуального редактора. Доступ только администратору, проверка в маршрутах. */
class EditorController extends Controller
{
    /** Правка текста, фото, ссылки или повторяющегося элемента внутри блока. */
    public function update(Request $request, Block $block): JsonResponse
    {
        $data = $request->validate([
            'hash' => ['required', 'string'],
            'change' => ['nullable', 'array:i,html,options,attrs'],
            'change.i' => ['required_with:change', 'integer', 'min:0'],
            'change.html' => ['sometimes', 'string', 'encoding:UTF-8', 'max:50000'],
            'change.options' => ['sometimes', 'array', 'min:1', 'max:30'],
            'change.options.*' => ['required', 'string', 'encoding:UTF-8', 'max:200'],
            'change.attrs' => ['sometimes', 'array'],
            'change.attrs.*' => ['present', 'nullable', 'string', 'encoding:UTF-8', 'max:1000'],
            'op' => ['nullable', 'array:do,i'],
            'op.do' => ['required_with:op', Rule::in(['dup', 'del', 'up', 'down'])],
            'op.i' => ['required_with:op', 'integer', 'min:0'],
        ]);
        if ($data['hash'] !== $block->hash()) {
            return response()->json(['message' => 'Блок уже изменили в другом окне. Обновите страницу.'], 409);
        }

        $change = $data['change'] ?? null;
        if (isset($change['attrs'])) {
            $change['attrs'] = array_map(strval(...), $change['attrs']);
        }
        // Вставки p_* есть только в карточке товара, нужен любой товар для примера.
        $values = (new Content(true, Product::first()))->values;
        $before = $this->count($block->html);
        try {
            $block->change(BlockHtml::apply($block->html, $change ? [$change] : [], $data['op'] ?? null, array_keys($values)));
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['hash' => $block->hash(), 'delta' => $this->count($block->html) - $before, 'undo' => $block->versions()->count(), 'html' => isset($change['html']) ? $this->inner($block, $change['i'], $values) : null]);
    }

    public function undo(Block $block): JsonResponse
    {
        $version = $block->versions()->latest('id')->first() ?? abort(404);
        $block->update(['html' => $version->html]);
        $version->delete();

        return response()->json(['ok' => true]);
    }

    public function move(Request $request, Block $block): JsonResponse
    {
        $do = $request->validate(['do' => ['required', Rule::in(['up', 'down', 'toggle', 'dup', 'del'])]])['do'];
        // Общие блоки и карточка товара должны быть на месте, свои блоки можно копировать и удалять.
        abort_if(str_starts_with($block->page, '_') || in_array($do, ['dup', 'del'], true) && ! $block->is_custom, 422, 'С этим блоком так нельзя');

        if ($do === 'toggle') {
            $block->update(['is_visible' => ! $block->is_visible]);
        } elseif ($do === 'del') {
            $block->delete();
        } elseif ($do === 'dup') {
            $this->insert($block->replicate(), $block);
        } else {
            $other = Block::where('page', $block->page)->where('sort', $do === 'up' ? '<' : '>', $block->sort)->orderBy('sort', $do === 'up' ? 'desc' : 'asc')->first();
            if ($other) {
                [$a, $b] = [$block->sort, $other->sort];
                $block->update(['sort' => $b]);
                $other->update(['sort' => $a]);
            }
        }

        return response()->json(['ok' => true]);
    }

    /** Новый блок из заготовки после указанного. */
    public function add(Request $request, Block $block): JsonResponse
    {
        abort_if(str_starts_with($block->page, '_'), 422, 'Сюда блок добавить нельзя');
        $templates = Block::templates('_new');
        $key = $request->validate(['key' => ['required', Rule::in(array_keys($templates))]])['key'];
        $this->insert(new Block(['page' => $block->page, 'name' => $templates[$key][0], 'html' => $templates[$key][1], 'is_custom' => true]), $block);

        return response()->json(['ok' => true]);
    }

    public function upload(Request $request): JsonResponse
    {
        $request->validate(['file' => ['required', 'file', 'mimetypes:image/jpeg,image/png,image/webp,video/mp4', 'max:204800']], [
            'file.mimetypes' => 'Подойдут фото JPG, PNG, WebP и видео MP4.',
            'file.max' => 'Файл больше 200 МБ.',
        ]);

        return response()->json(['path' => '/'.Upload::store($request->file('file'))]);
    }

    private function insert(Block $new, Block $after): void
    {
        Block::where('page', $after->page)->where('sort', '>', $after->sort)->increment('sort');
        $new->sort = $after->sort + 1;
        $new->save();
    }

    private function doc(string $html): HTMLDocument
    {
        return HTMLDocument::createFromString("<!DOCTYPE html><body>$html", LIBXML_NOERROR, 'UTF-8');
    }

    private function count(string $html): int
    {
        return $this->doc($html)->body->querySelectorAll('*')->length;
    }

    /** @param array<string, string> $values */
    private function inner(Block $block, int $i, array $values): ?string
    {
        $html = $this->doc(BlockHtml::editable($block->html, $values))->querySelector("[data-i=\"$i\"]")?->innerHTML;

        return $html === null ? null : strtr($html, array_combine(array_map(fn ($k) => "[$k]", array_keys($values)), array_map(e(...), $values)));
    }
}
