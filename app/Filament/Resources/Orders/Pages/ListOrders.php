<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Enums\OrderStatus;
use App\Exports\OrdersCsv;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected ?string $heading = 'Order List';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportOrders')
                ->label('Export CSV')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                // The file has customer names and phone numbers, so only admin-level roles get it.
                ->visible(fn () => Filament::auth()->user()?->hasPermission('sales-report', 'view') ?? false)
                ->modalHeading('Export orders')
                ->modalSubmitActionLabel('Download CSV')
                ->schema([
                    DatePicker::make('from')
                        ->label('From')
                        ->default(now('Asia/Dhaka')->startOfMonth()->toDateString())
                        ->native(false)
                        ->displayFormat('d/m/Y')
                        ->required(),

                    DatePicker::make('to')
                        ->label('To')
                        ->default(now('Asia/Dhaka')->toDateString())
                        ->native(false)
                        ->displayFormat('d/m/Y')
                        ->afterOrEqual('from')
                        ->required(),

                    Select::make('status')
                        ->label('Status')
                        ->placeholder('All statuses')
                        ->options(collect(OrderStatus::cases())->mapWithKeys(fn (OrderStatus $s) => [$s->value => $s->getLabel()])->all()),

                    Select::make('executive')
                        ->label('Sales executive')
                        ->placeholder('All executives')
                        ->options(fn () => User::query()->salesExecutives()->orderBy('name')->pluck('name', 'id')->all()),
                ])
                ->action(fn (array $data) => OrdersCsv::download($data)),
        ];
    }
}
