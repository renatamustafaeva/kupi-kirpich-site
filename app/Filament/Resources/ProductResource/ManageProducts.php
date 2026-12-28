<?php

namespace App\Filament\Resources\ProductResource;

use App\Filament\Resources\ProductResource;
use App\Models\Product;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Support\Str;

class ManageProducts extends ManageRecords
{
    protected static string $resource = ProductResource::class;

    protected static ?string $title = 'Товары и цены';

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Добавить товар')->mutateDataUsing(function (array $data) {
            $slug = $base = Str::slug($data['name']) ?: 'cvet';
            for ($i = 2; Product::where('slug', $slug)->exists(); $i++) {
                $slug = "$base-$i";
            }

            return $data + ['slug' => $slug, 'sort' => Product::max('sort') + 1];
        })];
    }
}
