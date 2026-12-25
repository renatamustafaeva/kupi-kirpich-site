<?php

namespace App\Filament\Resources;

use App\Models\Product;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?string $navigationLabel = 'Товары и цены';

    protected static ?string $modelLabel = 'товар';

    protected static ?string $pluralModelLabel = 'товары и цены';

    protected static ?string $slug = 'tovary';

    // shortcut: фото лежат файлами в public/img, поэтому новых товаров из админки нет; нужна загрузка фото, когда появится новый цвет
    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        $price = fn (string $field, string $label) => TextInput::make($field)->label($label)->integer()->minValue(1)->suffix('₽/м²')->helperText('Пусто: «по запросу».');

        return $schema->components([
            TextInput::make('name')->label('Название')->required()->maxLength(255),
            TextInput::make('sku')->label('Артикул')->required()->maxLength(255),
            Textarea::make('description')->label('Описание')->required()->rows(3)->columnSpanFull(),
            $price('price_low', 'Цена, ноябрь–апрель')->requiredWith('price_high'),
            $price('price_high', 'Цена от, май–октябрь')->requiredWith('price_low'),
            Select::make('color')->label('Цвет в фильтре')->options(array_combine(Product::COLORS, Product::COLORS))->required(),
            TextInput::make('texture')->label('Фактура')->required()->maxLength(255),
            CheckboxList::make('uses')->label('Применение')->options(array_combine(Product::USES, Product::USES))->required(),
            Toggle::make('is_base')->label('Базовый цвет, 5 дней')->helperText('Выключено: под заказ, 5–7 дней.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('Фото')->state(fn (Product $record) => asset('img/'.$record->cover().'.jpg')),
                TextColumn::make('name')->label('Название')->state(fn (Product $record) => $record->fullName()),
                TextColumn::make('price_low')->label('Ноябрь–апрель')->state(fn (Product $record) => Product::rub($record->price_low)),
                TextColumn::make('price_high')->label('Май–октябрь, от')->state(fn (Product $record) => Product::rub($record->price_high)),
                ToggleColumn::make('is_active')->label('На сайте'),
            ])
            ->defaultSort('sort')
            ->reorderable('sort')
            ->paginated(false)
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ProductResource\ManageProducts::route('/')];
    }
}
