<?php

namespace App\Livewire;

use App\Models\City;
use App\Models\Division;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class CityTable extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithSchemas;
    use InteractsWithTable;

    public ?int $selectedCityId = null;

    protected function fields(): array
    {
        return [
            TextInput::make('name')
                ->label('Name')
                ->required()
                ->maxLength(255),

            Select::make('division_id')
                ->label('Division')
                ->options(fn () => Division::orderBy('id')->pluck('name', 'id'))
                ->required(),

            Select::make('status')
                ->options([
                    'active' => 'Active',
                    'inactive' => 'Inactive',
                ])
                ->default('active')
                ->required()
                ->selectablePlaceholder(false),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => City::query()->with('division'))
            ->heading('City')
            ->columns([
                TextColumn::make('id')->label('ID'),
                TextColumn::make('name')->label('City')->searchable(),
                TextColumn::make('division.name')->label('Division'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state) => $state === 'active' ? 'success' : 'danger')
                    ->formatStateUsing(fn ($state) => ucfirst($state)),
            ])
            ->defaultSort('id')
            ->recordClasses(fn (City $record) => $record->id === $this->selectedCityId ? 'bg-gray-100 dark:bg-white/10' : null)
            ->headerActions([
                CreateAction::make()
                    ->model(City::class)
                    ->label('Add New')
                    ->modalHeading('Add City')
                    ->schema($this->fields()),
            ])
            ->recordActions([
                Action::make('select')
                    ->label('Select')
                    ->color('gray')
                    ->disabled(fn (City $record) => $record->id === $this->selectedCityId)
                    ->action(function (City $record) {
                        $this->selectedCityId = $record->id;
                        $this->dispatch('city-selected', cityId: $record->id);
                    }),

                EditAction::make()
                    ->modalHeading('Edit City')
                    ->schema($this->fields()),

                DeleteAction::make(),
            ]);
    }

    public function render(): View
    {
        return view('livewire.city-table');
    }
}
