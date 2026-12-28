<x-filament-panels::page>
    <p>Эти данные подставляются сразу во все тексты, формы, документы и калькулятор. Цены за м² меняются в разделе «Товары и цены».</p>
    <form wire:submit="save">
        {{ $this->form }}
        <div style="margin-top: 24px"><x-filament::button type="submit">Сохранить</x-filament::button></div>
    </form>
</x-filament-panels::page>
