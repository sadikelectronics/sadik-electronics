<?php

namespace App\Filament\Resources\CustomerPoints\Pages;

use App\Filament\Resources\CustomerPoints\CustomerPointResource;
use App\Models\Customer;
use App\Services\RewardPoints;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;

class ListCustomerPoints extends ListRecords
{
    protected static string $resource = CustomerPointResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('adjust')
                ->label('Adjust points')
                ->icon(Heroicon::OutlinedPlusCircle)
                ->modalHeading('Adjust customer points')
                ->modalSubmitActionLabel('Save')
                ->schema([
                    Select::make('customer_id')
                        ->label('Customer')
                        ->placeholder('Search by name or phone')
                        ->searchable()
                        ->required()
                        ->live()
                        ->getSearchResultsUsing(fn(string $search) => Customer::query()
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->limit(20)
                            ->get()
                            ->mapWithKeys(fn($c) => [$c->id => $c->name . ' — ' . $c->phone . ' (' . $c->points . ' pts)'])
                            ->all())
                        ->getOptionLabelUsing(fn($value) => ($c = Customer::find($value))
                            ? $c->name . ' — ' . $c->phone . ' (' . $c->points . ' pts)'
                            : null),

                    Radio::make('direction')
                        ->label('Action')
                        ->options(['add' => 'Add points', 'deduct' => 'Deduct points'])
                        ->default('add')
                        ->inline()
                        ->required()
                        ->live(),

                    TextInput::make('points')
                        ->label('Points')
                        ->numeric()
                        ->integer()
                        ->minValue(1)
                        ->required()
                        ->rules([
                            fn(Get $get): Closure => function (string $attribute, $value, Closure $fail) use ($get) {
                                if ($get('direction') === 'deduct') {
                                    $balance = (int) Customer::whereKey($get('customer_id'))->value('points');

                                    if ((int) $value > $balance) {
                                        $fail("This customer only has {$balance} points.");
                                    }
                                }
                            },
                        ]),

                    Textarea::make('note')
                        ->label('Reason')
                        ->placeholder('e.g. Compensation for delayed delivery')
                        ->required()
                        ->rows(2),
                ])
                ->action(function (array $data) {
                    $customer = Customer::findOrFail($data['customer_id']);
                    $points = (int) $data['points'] * ($data['direction'] === 'deduct' ? -1 : 1);

                    RewardPoints::adjust($customer, $points, $data['note'], auth()->id());

                    Notification::make()
                        ->title(($points > 0 ? 'Added ' : 'Deducted ') . abs($points) . ' points — ' . $customer->name)
                        ->success()
                        ->send();
                }),
        ];
    }
}
