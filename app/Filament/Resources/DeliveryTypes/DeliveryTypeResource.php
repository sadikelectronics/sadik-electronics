<?php

namespace App\Filament\Resources\DeliveryTypes;

use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\DeliveryTypes\Pages\ManageDeliveryTypes;
use App\Models\DeliveryType;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class DeliveryTypeResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = DeliveryType::class;

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Delivery Manage';

    protected static ?string $navigationLabel = 'Delivery Type';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Delivery Type Name')
                ->required()
                ->maxLength(255),

            Select::make('status')
                ->options([
                    'active' => 'Active',
                    'inactive' => 'Inactive',
                ])
                ->default('active')
                ->required()
                ->selectablePlaceholder(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID'),

                TextColumn::make('name')
                    ->label('Delivery Type')
                    ->wrap(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state) => $state === 'active' ? 'success' : 'danger')
                    ->formatStateUsing(fn ($state) => $state === 'active' ? 'Active' : 'Inactive'),
            ])
            ->defaultSort('id')
            ->recordUrl(null)
            ->recordAction(null)
            ->actionsColumnLabel('Actions')
            ->recordActions([
                EditAction::make()->modalHeading('Edit Delivery Type'),

                Action::make('toggleStatus')
                    ->label(fn (DeliveryType $record) => $record->isActive() ? 'Inactive' : 'Active')
                    ->color(fn (DeliveryType $record) => $record->isActive() ? 'danger' : 'success')
                    ->action(fn (DeliveryType $record) => $record->update([
                        'status' => $record->isActive() ? 'inactive' : 'active',
                    ])),

                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageDeliveryTypes::route('/'),
        ];
    }
}
