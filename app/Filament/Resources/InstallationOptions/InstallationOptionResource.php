<?php

namespace App\Filament\Resources\InstallationOptions;

use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\InstallationOptions\Pages\ManageInstallationOptions;
use App\Models\InstallationOption;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class InstallationOptionResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = InstallationOption::class;

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Delivery Manage';

    protected static ?string $navigationLabel = 'Installation Option';

    protected static ?string $modelLabel = 'Installation Option';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Installation Type Name')
                ->placeholder('Installation Type')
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
            ->heading('Installation List')
            ->columns([
                TextColumn::make('id')
                    ->label('ID'),

                TextColumn::make('name')
                    ->label('Installation Type')
                    ->wrap(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state) => $state === 'active' ? 'success' : 'danger')
                    ->formatStateUsing(fn ($state) => ucfirst($state)),
            ])
            ->defaultSort('id')
            ->recordUrl(null)
            ->recordAction(null)
            ->actionsColumnLabel('Actions')
            ->recordActions([
                EditAction::make()->modalHeading('Installation Option'),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageInstallationOptions::route('/'),
        ];
    }
}
