<?php

namespace App\Filament\Resources\Brands\Schemas;

use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(['default' => 1, 'lg' => 3])
                    ->columnSpanFull()
                    ->schema([

                        // Left: main form
                        Group::make()
                            ->columnSpan(['lg' => 2])
                            ->schema([
                                Section::make('Brand details')
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Brand name')
                                            ->required()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (Set $set, ?string $state, string $operation) {
                                                // Make the slug from the name only when adding a new record.
                                                // When editing, the slug stays as it is.
                                                if ($operation === 'create') {
                                                    $set('slug', Str::slug($state ?? ''));
                                                }
                                            }),

                                        TextInput::make('slug')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true),

                                        TextInput::make('sold_by')
                                            ->label('Sold by')
                                            ->maxLength(255),

                                        TextInput::make('priority')
                                            ->required()
                                            ->numeric()
                                            ->minValue(0)
                                            ->default(1)
                                            ->helperText('Brands with a lower number show first.'),

                                        TextInput::make('seo_title')
                                            ->label('SEO title')
                                            ->maxLength(255),

                                        Textarea::make('seo_description')
                                            ->label('SEO description')
                                            ->rows(4),

                                        TextInput::make('header_title')
                                            ->maxLength(255),

                                        Textarea::make('header_description')
                                            ->rows(4),

                                        RichEditor::make('description'),
                                    ]),
                            ]),

                        // Right: publish switch and images
                        Group::make()
                            ->columnSpan(['lg' => 1])
                            ->schema([
                                Section::make('Publish')
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label('ON/OFF (active for slide)')
                                            ->default(true),
                                    ]),

                                Section::make('Brand logo')
                                    ->schema([
                                        CuratorPicker::make('logo_id')
                                            ->hiddenLabel(),
                                    ]),

                                Section::make('Brand banner')
                                    ->schema([
                                        CuratorPicker::make('banner_id')
                                            ->hiddenLabel(),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
