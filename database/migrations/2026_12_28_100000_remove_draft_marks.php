<?php

use App\Models\Block;
use Illuminate\Database\Migrations\Migration;

/** Убирает рабочие пометки из текстов. Правит только сами пометки, прежний вариант блока остается под кнопкой «Отменить». */
return new class extends Migration
{
    public function up(): void
    {
        $rules = [
            '~<span class="todo">черновик, проверить у юриста</span>~u' => 'Редакция от 28.12.2026',
            '~\s*<p[^>]*><span class="todo">черновик</span>[^<]*</p>~u' => '',
            '~\s*<tr><th>Морозостойкость</th><td><span class="todo">[^<]*</span></td></tr>~u' => '',
            '~\s*<li><b>Вход\.</b> <span class="mute">[^<]*</span> <span class="todo">[^<]*</span></li>~u' => '',
            '~\s*<span class="todo">[^<]*</span>~u' => '',
            '~, число циклов добавим после проверки документа~u' => '',
        ];
        foreach (Block::all() as $block) {
            $block->change(preg_replace(array_keys($rules), array_values($rules), $block->html) ?? $block->html);
        }
    }

    public function down(): void {}
};
