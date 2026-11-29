<x-filament-panels::page>
    <form wire:submit="submit" class="space-y-6">
        {{ $this->form }}

        <div class="flex items-center justify-end gap-3">
            <x-filament::button type="button" color="gray" wire:click="resetForm">
                Reset
            </x-filament::button>

            <x-filament::button type="submit">
                Submit
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>