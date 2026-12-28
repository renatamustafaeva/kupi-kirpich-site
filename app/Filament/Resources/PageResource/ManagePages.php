<?php

namespace App\Filament\Resources\PageResource;

use App\Filament\Resources\PageResource;
use App\Models\Page;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManagePages extends ManageRecords
{
    protected static string $resource = PageResource::class;

    protected static ?string $title = 'Страницы и тексты';

    protected function getHeaderActions(): array
    {
        $card = fn (string $name, string $label, bool $stone) => Action::make($name)->label($label)->color('gray')
            ->visible(fn () => Product::shown()->where('is_stone', $stone)->exists())
            ->url(fn () => url('catalog/'.Product::shown()->where('is_stone', $stone)->value('slug')).'?edit=1');

        return [
            $card('stone', 'Шаблон карточки камня', true),
            $card('brick', 'Шаблон карточки кирпича', false),
            CreateAction::make()->label('Новая страница')->successRedirectUrl(fn (Page $record) => $record->url().'?edit=1'),
        ];
    }
}
