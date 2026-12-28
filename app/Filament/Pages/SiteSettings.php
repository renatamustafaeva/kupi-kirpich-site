<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/** @property-read Schema $form */
class SiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Настройки и калькулятор';

    protected static ?string $title = 'Настройки и калькулятор';

    protected static ?string $slug = 'nastrojki';

    protected static ?int $navigationSort = 4;

    protected string $view = 'filament.site-settings';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Setting::values());
    }

    public function form(Schema $schema): Schema
    {
        $sections = [];
        foreach (config('site.settings') as $group => $fields) {
            $inputs = [];
            foreach ($fields as $key => [$label, , $type]) {
                $input = $type === 'textarea' ? Textarea::make($key)->rows(4)->columnSpanFull() : TextInput::make($key);
                if ($type === 'text') {
                    $input->maxLength(255);
                }
                if ($input instanceof TextInput && $type === 'number') {
                    $input->numeric()->minValue($key === 'discount' || $key === 'partner_discount' ? 0 : 0.001)
                        ->maxValue(match ($key) {
                            'discount', 'partner_discount' => 100, 'high_from', 'high_to' => 12, default => 10000000
                        });
                }
                if ($key === 'joints') {
                    $input->regex('/^\s*(.+\s#[0-9a-fA-F]{6}\s*)+$/u')->validationMessages(['regex' => 'В каждой строке название и код цвета, например: Серый #8f8b84']);
                }
                if ($key === 'email') {
                    $input->rule('email');
                }
                if ($key === 'vk') {
                    $input->rule('url:https');
                }
                $inputs[] = $input->label($label)->required();
            }
            $sections[] = Section::make($group)->schema($inputs)->columns(2)->collapsible();
        }

        return $schema->components($sections)->statePath('data');
    }

    public function save(): void
    {
        foreach ($this->form->getState() as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => trim((string) $value)]);
        }
        Notification::make()->success()->title('Сохранено, на сайте уже новые данные')->send();
    }

    protected function getHeaderActions(): array
    {
        return [Action::make('save')->label('Сохранить')->action('save')];
    }
}
