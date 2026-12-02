<?php

namespace App\Filament\Resources\Categories\Schemas;

use Awcodes\Curator\Components\Forms\CuratorPicker;
use Closure;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CategoryForm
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
                                Section::make('Category details')
                                    ->schema([
                                        TextInput::make('name')
                                            ->required()
                                            ->maxLength(255)
                                            ->helperText('The name is how it appears on your site.')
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
                                            ->unique(ignoreRecord: true)
                                            ->helperText('The URL-friendly version of the name: lowercase letters, numbers and hyphens only.'),

                                        Select::make('parent_id')
                                            ->label('Parent category')
                                            ->relationship(
                                                'parent',
                                                'name',
                                                fn (Builder $query, ?Model $record) => $record
                                                    ? $query->whereKeyNot([$record->getKey(), ...$record->descendantIds()])
                                                    : $query,
                                            )
                                            ->rules([
                                                fn (?Model $record): Closure => function (string $attribute, $value, Closure $fail) use ($record) {
                                                    if ($record && $value && in_array((int) $value, array_map('intval', [$record->getKey(), ...$record->descendantIds()]), true)) {
                                                        $fail('A category cannot be placed under itself or one of its own subcategories.');
                                                    }
                                                },
                                            ])
                                            ->searchable()
                                            ->preload()
                                            ->placeholder('Select a parent category if you have one')
                                            ->helperText('Assign a parent to create a hierarchy. "Phones and Tablets" would be the parent of "iPhone" and "Xiaomi".'),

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

                                        RichEditor::make('description')
                                            ->toolbarButtons([
                                                ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link'],
                                                ['h1', 'h2', 'h3'],
                                                ['alignStart', 'alignCenter', 'alignEnd'],
                                                ['blockquote', 'codeBlock', 'bulletList', 'orderedList'],
                                                ['table', 'attachFiles'],
                                                ['undo', 'redo'],
                                            ]),
                                    ]),
                            ]),

                        // Right: images
                        Group::make()
                            ->columnSpan(['lg' => 1])
                            ->schema([
                                Section::make('Category logo')
                                    ->schema([
                                        CuratorPicker::make('logo_id')
                                            ->hiddenLabel(),
                                    ]),

                                Section::make('Category banner')
                                    ->schema([
                                        CuratorPicker::make('banner_id')
                                            ->hiddenLabel(),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
