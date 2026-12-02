<?php

namespace App\Livewire;

use App\Models\Area;
use App\Models\City;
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
use Livewire\Attributes\On;
use Livewire\Component;

class AreaTable extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithSchemas;
    use InteractsWithTable;

    public ?int $cityId = null;

    #[On('city-selected')]
    public function setCity(int $cityId): void
    {
        $this->cityId = $cityId;
    }

    protected function fields(): array
    {
        return [
            TextInput::make('name')
                ->label('Name')
                ->required()
                ->maxLength(255),

            Select::make('city_id')
                ->label('City')
                ->options(fn () => City::orderBy('name')->pluck('name', 'id'))
                ->searchable()
                ->default(fn () => $this->cityId)
                ->required(),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => Area::query()->where('city_id', $this->cityId ?? 0))
            ->heading(fn () => $this->cityId ? 'Areas of '.City::find($this->cityId)?->name : 'Areas')
            ->columns([
                TextColumn::make('id')->label('ID'),
                TextColumn::make('name')->label('Area')->searchable(),
            ])
            ->defaultSort('id')
            ->paginated(false)
            ->emptyStateHeading(fn () => $this->cityId ? 'No areas yet' : 'Select a city to see its areas')
            ->headerActions([
                CreateAction::make()
                    ->model(Area::class)
                    ->label('Add New')
                    ->modalHeading('Add area')
                    ->schema($this->fields())
                    ->visible(fn () => filled($this->cityId)),
            ])
            ->recordActions([
                EditAction::make()
                    ->modalHeading('Edit area')
                    ->schema($this->fields()),

                DeleteAction::make(),
            ]);
    }

    public function render(): View
    {
        return view('livewire.area-table');
    }
}
