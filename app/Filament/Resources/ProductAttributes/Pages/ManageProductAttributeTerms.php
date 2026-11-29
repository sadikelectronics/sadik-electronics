<?php

namespace App\Filament\Resources\ProductAttributes\Pages;

use App\Filament\Resources\ProductAttributes\ProductAttributeResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class ManageProductAttributeTerms extends ManageRelatedRecords
{
    protected static string $resource = ProductAttributeResource::class;

    protected static string $relationship = 'values';

    public static function getNavigationLabel(): string
    {
        return 'Terms';
    }

    public function getTitle(): string
    {
        return $this->getRecord()->name . ' — Terms';
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->maxLength(255)
                ->unique(
                    ignoreRecord: true,
                    modifyRuleUsing: fn(Unique $rule) => $rule->where('product_attribute_id', $this->getRecord()->getKey()),
                )
                ->helperText('Name for the term (shown on the front-end).'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')->label('Name')->searchable(),
            ])
            ->defaultSort('id')
            ->recordUrl(null)
            ->recordAction(null)
            ->actionsColumnLabel('Action')
            ->headerActions([
                CreateAction::make()
                    ->label('Add new value')
                    ->modalHeading('Add new value'),
                Action::make('back')
                    ->label('Back to attributes')
                    ->color('gray')
                    ->url(fn(): string => ProductAttributeResource::getUrl()),
            ])
            ->recordActions([
                EditAction::make()->modalHeading('Edit value'),
                DeleteAction::make(),
            ]);
    }
}
