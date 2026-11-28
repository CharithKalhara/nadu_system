<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        {{ $this->getSchema('form') }}

        <div class="company-data-form__actions flex justify-end" style="padding-top: 1.5rem;">
            <x-filament::button type="submit">
                {{ request()->boolean('setup_first_document') ? 'Next' : 'Save company data' }}
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
