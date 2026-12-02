<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\HasPagePermission;
use App\Models\City;
use App\Models\DeliveryType;
use App\Models\Division;
use BackedEnum;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;
use UnitEnum;

class CityUnderDelivery extends Page
{
    use HasPagePermission;

    protected static function permission(): array
    {
        return ['delivery-areas', 'view'];
    }

    protected string $view = 'filament.pages.city-under-delivery';

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Delivery Manage';

    protected static ?string $navigationLabel = 'City Under Delivery';

    protected static ?string $title = 'City Under Delivery';

    protected static ?string $slug = 'city-under-delivery';

    protected static ?int $navigationSort = 4;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Select Delivery Type And Division')
                    ->columns(2)
                    ->schema([
                        Select::make('delivery_type_id')
                            ->label('Select Delivery Type')
                            ->placeholder('Select Delivery Type')
                            ->options(fn () => DeliveryType::orderBy('id')->pluck('name', 'id'))
                            ->live()
                            ->afterStateUpdated(fn (Get $get, Set $set) => $set(
                                'city_ids',
                                $this->selectedCityIds($get('delivery_type_id'), $get('division_id')),
                            )),

                        Select::make('division_id')
                            ->label('Select Division')
                            ->placeholder('Select Division')
                            ->options(fn () => Division::orderBy('id')->pluck('name', 'id'))
                            ->live()
                            ->afterStateUpdated(fn (Get $get, Set $set) => $set(
                                'city_ids',
                                $this->selectedCityIds($get('delivery_type_id'), $get('division_id')),
                            )),
                    ]),

                Section::make('Available Area')
                    ->visible(fn (Get $get) => filled($get('delivery_type_id')) && filled($get('division_id')))
                    ->schema([
                        CheckboxList::make('city_ids')
                            ->hiddenLabel()
                            ->columns(1)
                            ->options(fn (Get $get) => City::where('division_id', $get('division_id'))
                                ->orderBy('id')
                                ->pluck('name', 'id'))
                            ->live()
                            ->afterStateUpdated(function ($state, Get $get) {
                                $type = DeliveryType::find($get('delivery_type_id'));

                                if (! $type) {
                                    return;
                                }

                                $divisionCityIds = City::where('division_id', $get('division_id'))->pluck('id');

                                $type->cities()->detach($divisionCityIds);
                                $type->cities()->attach(array_map('intval', $state ?? []));

                                Notification::make()->title('Saved')->success()->send();
                            }),
                    ]),
            ])
            ->statePath('data');
    }

    protected function selectedCityIds($deliveryTypeId, $divisionId): array
    {
        if (blank($deliveryTypeId) || blank($divisionId)) {
            return [];
        }

        return DB::table('delivery_type_city')
            ->where('delivery_type_id', $deliveryTypeId)
            ->whereIn('city_id', City::where('division_id', $divisionId)->pluck('id'))
            ->pluck('city_id')
            ->map(fn ($id) => (string) $id)
            ->all();
    }
}
