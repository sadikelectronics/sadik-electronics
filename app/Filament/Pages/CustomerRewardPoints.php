<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\HasPagePermission;
use App\Models\RewardSetting;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use UnitEnum;

class CustomerRewardPoints extends Page
{
    use HasPagePermission;

    protected static function permission(): array
    {
        return ['customer-points', 'view'];
    }

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Customer Manage';

    protected static ?string $navigationLabel = 'Customer Reward Points';

    protected static ?string $title = 'Reward Setting';

    protected static ?string $slug = 'reward-setting';

    protected static ?int $navigationSort = 3;

    protected string $view = 'filament.pages.customer-reward-points';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(RewardSetting::current()->only([
            'taka_per_point',
            'purchase_per_point',
            'min_redeem_points',
        ]));
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('General Member Exchange Rate')
                    ->columns(3)
                    ->schema([
                        TextInput::make('taka_per_point')
                            ->label('1 taka for point')
                            ->numeric()->minValue(0)->required(),
                        TextInput::make('purchase_per_point')
                            ->label('1 point for purchase taka')
                            ->numeric()->minValue(0)->required(),
                        TextInput::make('min_redeem_points')
                            ->label('Range Point')
                            ->numeric()->minValue(0)->required(),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        RewardSetting::current()->update($data);

        Notification::make()->title('Reward setting updated')->success()->send();
    }
}
