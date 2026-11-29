<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Models\Role;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        $sections = [];

        foreach (Role::SECTIONS as $key => $label) {
            $isPage = in_array($key, Role::PAGE_SECTIONS, true);

            $sections[] = CheckboxList::make("permissions.$key")
                ->label($label)
                ->options($isPage ? ['view' => 'Access'] : Role::ABILITIES)
                ->columns(4)
                ->bulkToggleable(! $isPage);
        }

        return $schema->columns(1)->components([
            Section::make('Role')->schema([
                TextInput::make('name')
                    ->required()
                    ->maxLength(60)
                    ->unique(ignoreRecord: true),

                Toggle::make('is_super')
                    ->label('Full access (Super Admin)')
                    ->helperText('Can do everything, including managing roles and staff.')
                    ->live(),
            ])->columns(2),

            Section::make('What this role can manage')
                ->description('Tick what people with this role are allowed to do in each section.')
                ->schema($sections)
                 ->columns(['default' => 1, 'md' => 1])
                ->hidden(fn (Get $get): bool => (bool) $get('is_super')),
        ]);
    }
}