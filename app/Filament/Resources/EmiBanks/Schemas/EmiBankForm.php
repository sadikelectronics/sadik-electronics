<?php

namespace App\Filament\Resources\EmiBanks\Schemas;

use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EmiBankForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Bank')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Bank name')
                            ->placeholder('e.g. City Bank')
                            ->required()
                            ->maxLength(100),

                        Toggle::make('is_active')
                            ->label('Show this bank on product pages')
                            ->default(true)
                            ->inline(false),

                        CuratorPicker::make('logo_id')
                            ->label('Bank logo')
                            ->columnSpanFull(),
                    ]),

                Section::make('EMI plans of this bank')
                    ->description('Add each month option with this bank\'s interest percent.')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('plans')
                            ->relationship()
                            ->label('')
                            ->minItems(1)
                            ->defaultItems(1)
                            ->reorderable(false)
                            ->addActionLabel('Add month')
                            ->columns(2)
                            ->itemLabel(fn(array $state): string => empty($state['months'])
                                ? 'New plan'
                                : $state['months'] . ' months · ' . (((float) ($state['interest_percent'] ?? 0)) == 0 ? 'No interest' : rtrim(rtrim((string) $state['interest_percent'], '0'), '.') . '%'))
                            ->schema([
                                TextInput::make('months')
                                    ->label('Months')
                                    ->placeholder('e.g. 6')
                                    ->required()
                                    ->integer()
                                    ->minValue(1)
                                    ->maxValue(60)
                                    ->distinct()
                                    ->suffix('months'),

                                TextInput::make('interest_percent')
                                    ->label('Interest')
                                    ->placeholder('0')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->default(0)
                                    ->suffix('%')
                                    ->helperText('Total for the whole plan, not per month. 0 = no interest.'),
                            ]),
                    ]),
            ]);
    }
}
