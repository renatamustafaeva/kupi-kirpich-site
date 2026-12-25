<?php

namespace App\Filament\Resources;

use App\Models\Lead;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static ?string $navigationLabel = 'Заявки';

    protected static ?string $modelLabel = 'заявка';

    protected static ?string $pluralModelLabel = 'заявки';

    protected static ?string $slug = 'zayavki';

    protected static ?int $navigationSort = 0;

    public static function getNavigationBadge(): ?string
    {
        return (string) Lead::where('status', 'new')->count() ?: null;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        // Данные клиента только показываем: disabled-поля Filament не сохраняет.
        $shown = fn (string $field, string $label) => Textarea::make($field)->label($label)->disabled()->autosize()->rows(1);

        return $schema->components([
            Select::make('status')->label('Статус')->options(Lead::STATUSES)->required()->native(false),
            Textarea::make('comment')->label('Комментарий')->autosize()->rows(1)->helperText('Заметки для себя, клиент их не видит.'),
            $shown('name', 'Имя'),
            $shown('contact', 'Телефон или почта'),
            $shown('who', 'Кто'),
            $shown('area', 'Площадь, м²'),
            $shown('message', 'Комментарий клиента')->columnSpanFull(),
            $shown('page', 'Страница сайта')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Дата')->dateTime('d.m.Y H:i')->sortable(),
                TextColumn::make('name')->label('Имя')->searchable(),
                TextColumn::make('contact')->label('Контакт')->searchable()->copyable(),
                TextColumn::make('message')->label('Комментарий')->limit(50),
                TextColumn::make('status')->label('Статус')->badge()
                    ->formatStateUsing(fn (string $state) => Lead::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => ['new' => 'danger', 'work' => 'warning'][$state] ?? 'gray'),
            ])
            ->filters([SelectFilter::make('status')->label('Статус')->options(Lead::STATUSES)])
            ->defaultSort('created_at', 'desc')
            ->recordActions([EditAction::make()->label('Открыть'), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => LeadResource\ManageLeads::route('/')];
    }
}
