<?php

namespace App\Filament\Resources\ProductAttributes;

use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\ProductAttributes\Pages\ManageProductAttributes;
use App\Filament\Resources\ProductAttributes\Pages\ManageProductAttributeTerms;
use App\Models\ProductAttribute;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class ProductAttributeResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = ProductAttribute::class;

    protected static ?string $slug = 'attributes';

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Product Manage';

    protected static ?string $navigationLabel = 'Attributes';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true)
                ->helperText('Name for the attribute (shown on the front-end).'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('values'))
            ->columns([
                TextColumn::make('name')
                    ->label('Name'),

                TextColumn::make('terms')
                    ->label('Terms')
                    ->state(fn (ProductAttribute $record) => $record->values->pluck('name')->implode(', '))
                    ->wrap()
                    ->limit(200),
            ])
            ->defaultSort('id')
            ->recordUrl(null)
            ->recordAction(null)
            ->actionsColumnLabel('Action')
            ->recordActions([
                EditAction::make()->modalHeading('Edit attribute'),
                Action::make('terms')
                    ->label('Terms')
                    ->icon(Heroicon::OutlinedEye)
                    ->url(fn (ProductAttribute $record): string => static::getUrl('terms', ['record' => $record])),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageProductAttributes::route('/'),
            'terms' => ManageProductAttributeTerms::route('/{record}/terms'),
        ];
    }
}
