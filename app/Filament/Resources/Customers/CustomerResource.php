<?php

namespace App\Filament\Resources\Customers;

use App\Enums\OrderStatus;
use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\Customers\Pages\ListCustomers;
use App\Filament\Resources\Customers\Pages\ViewCustomer;
use App\Filament\Resources\Customers\RelationManagers\OrdersRelationManager;
use App\Filament\Resources\Customers\RelationManagers\PointTransactionsRelationManager;
use App\Models\Customer;
use App\Models\CustomerAddress;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class CustomerResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = Customer::class;

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Customer Manage';

    protected static ?string $navigationLabel = 'Customer List';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function canCreate(): bool
    {
        return false;
    }

    /** Orders that count as a real sale (same rule as the dashboard and sales report). */
    protected static function salesStatuses(): array
    {
        return [
            OrderStatus::Confirmed->value,
            OrderStatus::PreparedForDelivery->value,
            OrderStatus::InDelivery->value,
            OrderStatus::InDeliveryPathao->value,
            OrderStatus::Delivered->value,
        ];
    }

    protected static function canSeeMoney(): bool
    {
        return (bool) Filament::auth()->user()?->hasPermission('sales-report', 'view');
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('User Details')
                ->columns(3)
                ->schema([
                    TextEntry::make('id')->label('Customer Id'),
                    TextEntry::make('name')->label('Customer Name'),
                    TextEntry::make('email')->label('Email')->placeholder('-'),
                    TextEntry::make('phone')->label('Mobile Number'),
                    TextEntry::make('points')->label('Points'),
                    TextEntry::make('total_amount')
                        ->label('Total Spent')
                        ->state(fn (Customer $record) => $record->orders()
                            ->whereIn('status', static::salesStatuses())
                            ->sum('total'))
                        ->formatStateUsing(fn ($state) => '৳'.number_format((float) $state))
                        ->weight('bold')
                        ->visible(fn () => static::canSeeMoney()),
                ]),

            Section::make('Saved Addresses')
                ->schema([
                    RepeatableEntry::make('addresses')
                        ->hiddenLabel()
                        ->placeholder('No saved addresses')
                        ->columns(6)
                        ->schema([
                            TextEntry::make('label')
                                ->label('Type')
                                ->badge()
                                ->formatStateUsing(fn ($state) => CustomerAddress::LABELS[$state] ?? ucfirst((string) $state)),
                            TextEntry::make('name')->label('Name'),
                            TextEntry::make('phone')->label('Phone'),
                            TextEntry::make('area.name')->label('Area')->placeholder('-'),
                            TextEntry::make('city.name')->label('City')->placeholder('-'),
                            TextEntry::make('division.name')->label('Division')->placeholder('-'),
                            TextEntry::make('address')->label('Street Address')->columnSpanFull(),
                        ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withCount('orders')
                ->withSum(['orders as spent' => fn ($q) => $q->whereIn('status', static::salesStatuses())], 'total')
                ->withMax('orders as last_order_at', 'created_at'))
            ->columns([
                TextColumn::make('id')->label('ID'),
                TextColumn::make('name')->label('Name'),
                TextColumn::make('email')->label('Email')->placeholder('-'),
                TextColumn::make('phone')->label('Phone'),
                TextColumn::make('points')->label('Point'),
                TextColumn::make('orders_count')
                    ->label('Orders')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('spent')
                    ->label('Total spent')
                    ->formatStateUsing(fn ($state) => '৳'.number_format((float) $state))
                    ->sortable()
                    ->visible(fn () => static::canSeeMoney()),
                TextColumn::make('last_order_at')
                    ->label('Last order')
                    ->dateTime('d M Y')
                    ->timezone('Asia/Dhaka')
                    ->placeholder('-')
                    ->sortable(),
            ])
            ->filters([
                Filter::make('search')
                    ->schema([
                        Select::make('field')
                            ->label('Search by')
                            ->options(['name' => 'Name', 'email' => 'Email', 'phone' => 'Phone'])
                            ->default('name')
                            ->selectablePlaceholder(false),
                        TextInput::make('q')
                            ->label('Search')
                            ->placeholder('Search here...'),
                    ])
                    ->columns(2)
                    ->query(function (Builder $query, array $data): Builder {
                        $value = trim((string) ($data['q'] ?? ''));
                        $field = in_array($data['field'] ?? 'name', ['name', 'email', 'phone'], true)
                            ? $data['field']
                            : 'name';

                        return $value !== '' ? $query->where($field, 'like', "%{$value}%") : $query;
                    }),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(1)
            ->deferFilters()
            ->defaultSort('id', 'desc')
            ->recordUrl(null)
            ->recordAction(null)
            ->recordActions([
                ViewAction::make()
                    ->iconButton()
                    ->icon(Heroicon::OutlinedEye)
                    ->tooltip('View customer'),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            OrdersRelationManager::class,
            PointTransactionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCustomers::route('/'),
            'view' => ViewCustomer::route('/{record}'),
        ];
    }
}
