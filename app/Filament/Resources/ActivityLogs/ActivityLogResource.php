<?php

namespace App\Filament\Resources\ActivityLogs;

use App\Filament\Concerns\SuperAdminOnly;
use App\Filament\Resources\ActivityLogs\Pages\ManageActivityLogs;
use App\Models\ActivityLog;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ActivityLogResource extends Resource
{
    use SuperAdminOnly; // only super admins can open it

    protected static ?string $model = ActivityLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $modelLabel = 'activity';

    protected static ?string $pluralModelLabel = 'Activity Log';

    protected static ?string $navigationLabel = 'Activity Log';

    // The log is read-only: nobody can add, edit or delete rows.
    public static function canCreate(): bool
    {
        return false;
    }
    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }
    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('created_at')
                ->label('When')
                ->dateTime('d M Y, h:i A', 'Asia/Dhaka'),
            TextEntry::make('user.name')->label('Staff')->placeholder('System'),
            TextEntry::make('action')->badge(),
            TextEntry::make('subject_type')
                ->label('Item')
                ->formatStateUsing(fn(string $state) => class_basename($state)),
            TextEntry::make('subject_label')->label('Name')->placeholder('-'),
            TextEntry::make('ip_address')->label('IP address')->placeholder('-'),
            TextEntry::make('changes')
                ->label('What changed')
                ->columnSpanFull()
                ->html()
                ->state(fn(ActivityLog $record) => collect($record->changes ?? [])
                    ->map(fn($c, $field) => '<b>' . e($field) . '</b>: '
                        . e($c['old'] ?? 'None') . ' &rarr; ' . e($c['new'] ?? 'None'))
                    ->implode('<br>'))
                ->placeholder('-'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('When')
                    ->dateTime('d M Y, h:i A', 'Asia/Dhaka')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Staff')
                    ->placeholder('System')
                    ->searchable(),
                TextColumn::make('action')
                    ->badge()
                    ->color(fn(string $state) => match ($state) {
                        'created' => 'success',
                        'deleted' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('subject_type')
                    ->label('Item')
                    ->formatStateUsing(fn(string $state) => class_basename($state)),
                TextColumn::make('subject_label')
                    ->label('Name')
                    ->searchable(),
                TextColumn::make('ip_address')
                    ->label('IP')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('user_id')
                    ->label('Staff')
                    ->relationship('user', 'name'),
                SelectFilter::make('action')
                    ->options(['created' => 'Created', 'updated' => 'Updated', 'deleted' => 'Deleted']),
                SelectFilter::make('subject_type')
                    ->label('Item')
                    ->options(fn() => ActivityLog::query()->distinct()->pluck('subject_type')
                        ->mapWithKeys(fn($t) => [$t => class_basename($t)])->all()),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageActivityLogs::route('/'),
        ];
    }
}
