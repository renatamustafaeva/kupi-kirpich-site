<?php

namespace App\Filament\Resources;

use App\Models\Page;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencilSquare;

    protected static ?string $navigationLabel = 'Страницы и тексты';

    protected static ?string $modelLabel = 'страница';

    protected static ?string $pluralModelLabel = 'страницы и тексты';

    protected static ?string $slug = 'stranicy';

    protected static ?int $navigationSort = 1;

    /** Адреса, занятые самим сайтом. */
    private const RESERVED = ['admin', 'build', 'css', 'dashboard', 'email', 'favicon', 'filament', 'flux', 'fonts', 'forgot-password', 'img', 'js', 'livewire', 'login', 'logout', 'passkeys', 'redaktor', 'reset-password', 'settings', 'storage', 'two-factor-challenge', 'up', 'uploads', 'user', 'video', 'zayavka'];

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Название в админке')->required()->maxLength(255),
            TextInput::make('path')->label('Адрес страницы')->prefix('/')->required()->maxLength(80)
                ->regex('/^[a-z0-9][a-z0-9-]*$/')->unique(ignoreRecord: true)->notIn(self::RESERVED)
                ->validationMessages(['regex' => 'Только латинские буквы, цифры и дефис.', 'not_in' => 'Этот адрес занят сайтом.', 'unique' => 'Такая страница уже есть.'])
                ->helperText('Латиницей, например: akcii')->visibleOn('create'),
            TextInput::make('title')->label('Заголовок для поиска (title)')->required()->maxLength(255)->columnSpanFull(),
            Textarea::make('description')->label('Описание для поиска (description)')->rows(3)->maxLength(500)->columnSpanFull(),
            Toggle::make('has_form')->label('Показывать внизу форму «Пришлем прайс и образцы»')->default(true)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Страница'),
                TextColumn::make('path')->label('Адрес')->formatStateUsing(fn (string $state) => '/'.ltrim($state, '/')),
            ])
            ->defaultSort('id')
            ->paginated(false)
            ->recordUrl(fn (Page $record) => $record->url().'?edit=1')
            ->recordActions([
                Action::make('visual')->label('Править тексты и фото')->icon(Heroicon::OutlinedPencilSquare)->button()->url(fn (Page $record) => $record->url().'?edit=1'),
                EditAction::make()->label('Для поиска')->modalHeading('Название и описание для поиска'),
                DeleteAction::make()->visible(fn (Page $record) => ! $record->is_system),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => PageResource\ManagePages::route('/')];
    }
}
