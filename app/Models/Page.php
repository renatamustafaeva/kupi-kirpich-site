<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['has_form' => 'boolean', 'is_system' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::created(function (Page $page) {
            if ($page->is_system) {
                return;
            }
            $name = e($page->name);
            Block::create(['page' => $page->path, 'name' => 'Заголовок', 'sort' => 1, 'html' => "<div class=\"wrap ph\"><div class=\"crumbs\"><a href=\"/\">Главная</a> / $name</div><h1>$name</h1><p class=\"lead mute\">Короткое вступление.</p></div>"]);
            [$title, $html] = Block::templates('_new')['text'];
            Block::create(['page' => $page->path, 'name' => $title, 'html' => $html, 'sort' => 2, 'is_custom' => true]);
        });
        static::deleting(fn (Page $page) => ! $page->is_system);
        static::deleted(fn (Page $page) => Block::where('page', $page->path)->delete());
    }

    public function url(): string
    {
        return url($this->path);
    }
}
