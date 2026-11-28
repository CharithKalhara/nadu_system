<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        {{ $this->getSchema('form') }}

        <div class="company-data-form__actions flex justify-end" style="padding-top: 1.5rem;">
            <x-filament::button type="submit">
                {{ $this->setupFirstDocument ? 'Next' : 'Save company data' }}
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
