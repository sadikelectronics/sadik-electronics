<?php

namespace App\Filament\Resources\EmiBanks;

use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\EmiBanks\Pages\CreateEmiBank;
use App\Filament\Resources\EmiBanks\Pages\EditEmiBank;
use App\Filament\Resources\EmiBanks\Pages\ListEmiBanks;
use App\Filament\Resources\EmiBanks\Schemas\EmiBankForm;
use App\Filament\Resources\EmiBanks\Tables\EmiBanksTable;
use App\Models\EmiBank;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class EmiBankResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = EmiBank::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalculator;

    protected static string|UnitEnum|null $navigationGroup = 'Setting';

    protected static ?string $navigationLabel = 'EMI Banks';

    protected static ?string $modelLabel = 'EMI Bank';

    protected static ?string $pluralModelLabel = 'EMI Banks';

    protected static ?int $navigationSort = 20;

    public static function form(Schema $schema): Schema
    {
        return EmiBankForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EmiBanksTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEmiBanks::route('/'),
            'create' => CreateEmiBank::route('/create'),
            'edit' => EditEmiBank::route('/{record}/edit'),
        ];
    }
}
