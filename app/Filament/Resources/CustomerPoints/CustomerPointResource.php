<?php

namespace App\Filament\Resources\CustomerPoints;

use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\CustomerPoints\Pages\ListCustomerPoints;
use App\Filament\Resources\Customers\CustomerResource;
use App\Models\CustomerPointTransaction;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class CustomerPointResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = CustomerPointTransaction::class;

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Customer Manage';

    protected static ?string $navigationLabel = 'Customer Points';

    protected static ?string $modelLabel = 'Point entry';

    protected static ?string $pluralModelLabel = 'Customer Points';

    protected static ?string $slug = 'customer-points';

    protected static ?int $navigationSort = 2;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['customer', 'order', 'creator']))
            ->columns([
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d/m/Y h:i A'),

                TextColumn::make('customer.name')
                    ->label('Customer')
                    ->weight('bold')
                    ->description(fn (CustomerPointTransaction $record) => $record->customer?->phone)
                    ->url(fn (CustomerPointTransaction $record) => $record->customer_id
                        ? CustomerResource::getUrl('view', ['record' => $record->customer_id])
                        : null),

                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'earned' => 'Earned',
                        'reversed' => 'Reversed',
                        'adjusted' => 'Manual',
                        'spent' => 'Spent',
                        'expired' => 'Expired',
                        default => ucfirst((string) $state),
                    })
                    ->color(fn ($state) => match ($state) {
                        'earned' => 'success',
                        'reversed' => 'danger',
                        'adjusted' => 'warning',
                        'spent' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('order.code')
                    ->label('Order')
                    ->placeholder('-'),

                TextColumn::make('points')
                    ->label('Points')
                    ->weight('bold')
                    ->formatStateUsing(fn ($state) => ($state > 0 ? '+' : '').number_format($state))
                    ->color(fn ($state) => $state > 0 ? 'success' : 'danger'),

                TextColumn::make('note')
                    ->label('Note')
                    ->wrap()
                    ->width('22rem')
                    ->description(fn (CustomerPointTransaction $record) => $record->creator ? 'by '.$record->creator->name : null),
            ])
            ->filters([
                Filter::make('customer')
                    ->schema([
                        TextInput::make('q')->label('Customer')->placeholder('Name or phone'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $value = trim((string) ($data['q'] ?? ''));

                        return $value === '' ? $query : $query->whereHas('customer', fn (Builder $c) => $c
                            ->where('name', 'like', "%{$value}%")
                            ->orWhere('phone', 'like', "%{$value}%"));
                    }),

                Filter::make('type')
                    ->schema([
                        Select::make('type')
                            ->label('Type')
                            ->placeholder('All')
                            ->options([
                                'earned' => 'Earned',
                                'reversed' => 'Reversed',
                                'adjusted' => 'Manual',
                                'spent' => 'Spent',
                                'expired' => 'Expired',
                            ]),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => filled($data['type'] ?? null)
                        ? $query->where('type', $data['type'])
                        : $query),

                Filter::make('date')
                    ->schema([
                        DatePicker::make('from')->label('From'),
                        DatePicker::make('until')->label('Until'),
                    ])
                    ->columns(2)
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['from'] ?? null, fn (Builder $q, $d) => $q->whereDate('created_at', '>=', $d))
                        ->when($data['until'] ?? null, fn (Builder $q, $d) => $q->whereDate('created_at', '<=', $d))),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(4)
            ->deferFilters()
            ->defaultSort('created_at', 'desc')
            ->recordUrl(null)
            ->recordAction(null);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCustomerPoints::route('/'),
        ];
    }
}
