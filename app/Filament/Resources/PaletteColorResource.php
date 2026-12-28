<?php

namespace App\Filament\Resources;

use App\Models\PaletteColor;
use App\Support\PhotoField;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class PaletteColorResource extends Resource
{
    protected static ?string $model = PaletteColor::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSwatch;

    protected static ?string $navigationLabel = 'Палитра';

    protected static ?string $modelLabel = 'цвет';

    protected static ?string $pluralModelLabel = 'палитра';

    protected static ?string $slug = 'palitra';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Название')->required()->maxLength(255),
            PhotoField::make('image', 'Фото кирпича, крупно, без фона')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('Фото')->disk('site'),
                TextColumn::make('name')->label('Название'),
                ToggleColumn::make('is_active')->label('На сайте'),
            ])
            ->defaultSort('sort')
            ->reorderable('sort')
            ->paginated(false)
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => PaletteColorResource\ManagePaletteColors::route('/')];
    }
}
