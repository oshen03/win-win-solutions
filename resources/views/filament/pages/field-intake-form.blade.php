<x-filament-panels::page>
    <form wire:submit="submit" class="max-w-2xl space-y-6">
        {{ $this->form }}

        <div>
            <x-filament::button type="submit" size="lg" color="primary" icon="heroicon-o-check-circle" class="w-full md:w-auto">
                Submit Field Record
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
