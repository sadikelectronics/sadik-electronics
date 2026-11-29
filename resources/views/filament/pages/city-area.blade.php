<x-filament-panels::page>
    <div class="grid items-start gap-6 lg:grid-cols-2">
        <div>
            @livewire(\App\Livewire\CityTable::class)
        </div>
        <div>
            @livewire(\App\Livewire\AreaTable::class)
        </div>
    </div>
</x-filament-panels::page>