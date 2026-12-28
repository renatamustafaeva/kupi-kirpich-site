<?php

namespace App\Filament\Resources\PaletteColorResource;

use App\Filament\Resources\PaletteColorResource;
use App\Models\PaletteColor;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManagePaletteColors extends ManageRecords
{
    protected static string $resource = PaletteColorResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Добавить цвет')->mutateDataUsing(fn (array $data) => $data + ['sort' => PaletteColor::max('sort') + 1])];
    }
}
