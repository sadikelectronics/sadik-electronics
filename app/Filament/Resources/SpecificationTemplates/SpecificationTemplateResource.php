<?php

namespace App\Filament\Resources\SpecificationTemplates;

use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\SpecificationTemplates\Pages\CreateSpecificationTemplate;
use App\Filament\Resources\SpecificationTemplates\Pages\EditSpecificationTemplate;
use App\Filament\Resources\SpecificationTemplates\Pages\ListSpecificationTemplates;
use App\Models\SpecificationTemplate;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class SpecificationTemplateResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = SpecificationTemplate::class;

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Product Manage';

    protected static ?string $navigationLabel = 'Specification Templates';

    protected static ?string $modelLabel = 'Specification Template';

    protected static ?string $pluralModelLabel = 'Specification Templates';

    protected static ?int $navigationSort = 20;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Template name')
                ->placeholder('Television, Air Conditioner, Refrigerator…')
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true)
                ->columnSpanFull(),

            Repeater::make('groups')
                ->label('Groups')
                ->addActionLabel('Add group')
                ->defaultItems(0)
                ->reorderable()
                ->collapsible()
                ->cloneable()
                ->itemLabel(fn (array $state): ?string => $state['name'] ?? 'New group')
                ->columnSpanFull()
                ->schema([
                    TextInput::make('name')
                        ->label('Group name')
                        ->placeholder('General Information')
                        ->required()
                        ->maxLength(255),

                    Repeater::make('fields')
                        ->label('Fields')
                        ->addActionLabel('Add field')
                        ->defaultItems(0)
                        ->reorderable()
                        ->schema([
                            TextInput::make('label')
                                ->label('Field name')
                                ->placeholder('Model')
                                ->required()
                                ->maxLength(255),
                        ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Template')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('groups_total')
                    ->label('Groups')
                    ->state(fn (SpecificationTemplate $record) => count($record->groups ?? [])),

                TextColumn::make('products_count')
                    ->label('Products')
                    ->counts('products'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('name');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSpecificationTemplates::route('/'),
            'create' => CreateSpecificationTemplate::route('/create'),
            'edit' => EditSpecificationTemplate::route('/{record}/edit'),
        ];
    }
}
