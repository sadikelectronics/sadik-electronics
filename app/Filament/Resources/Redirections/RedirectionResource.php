<?php

namespace App\Filament\Resources\Redirections;

use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\Redirections\Pages\ManageRedirections;
use App\Models\Redirection;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class RedirectionResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = Redirection::class;

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowUturnRight;

    protected static string|UnitEnum|null $navigationGroup = 'Setting';

    protected static ?string $navigationLabel = 'Redirection';

    protected static ?string $pluralModelLabel = 'Redirections';

    protected static ?string $modelLabel = 'Redirection';

    public const TYPES = [
        301 => '301 Permanent Move',
        302 => '302 Temporary Move',
        307 => '307 Temporary Redirect',
    ];

    public const STATUSES = [
        'active' => 'Active',
        'deactivate' => 'Deactivate',
    ];

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('source_url')
                ->label('Source URL')
                ->placeholder('Source URL')
                ->required()
                ->maxLength(500)
                ->unique(ignoreRecord: true)
                ->helperText('Full old URL or just the path, e.g. /product/old-slug'),

            TextInput::make('destination_url')
                ->label('Destination URL')
                ->placeholder('Destination URL')
                ->required()
                ->different('source_url'),

            Select::make('type')
                ->label('Redirection type')
                ->placeholder('Select redirection type')
                ->options(self::TYPES)
                ->default(301)
                ->required()
                ->native(false),

            Select::make('status')
                ->label('Status')
                ->placeholder('Select Status')
                ->options(self::STATUSES)
                ->default('active')
                ->required()
                ->native(false),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->heading('Redirection List')
            ->defaultSort('updated_at', 'desc')
            ->paginated([20, 50, 100])
            ->defaultPaginationPageOption(20)
            ->columns([
                TextColumn::make('source_url')->label('From')->wrap()->searchable(),
                TextColumn::make('destination_url')->label('To')->wrap()->searchable(),
                TextColumn::make('type')->label('Type'),
                TextColumn::make('status')
                    ->label('Active')
                    ->formatStateUsing(fn (string $state) => self::STATUSES[$state] ?? $state),
                TextColumn::make('updated_at')->label('Updated At')->dateTime('d/m/Y h:i A'),
            ])
            ->filters([
                Filter::make('to')
                    ->schema([TextInput::make('to')->label('Redirection To')->placeholder('Redirection To')])
                    ->query(fn (Builder $query, array $data) => $query->when(
                        $data['to'] ?? null,
                        fn ($q, $v) => $q->where('destination_url', 'like', "%{$v}%")
                    )),

                Filter::make('from')
                    ->schema([TextInput::make('from')->label('Redirection From')->placeholder('Redirection From')])
                    ->query(fn (Builder $query, array $data) => $query->when(
                        $data['from'] ?? null,
                        fn ($q, $v) => $q->where('source_url', 'like', "%{$v}%")
                    )),
                SelectFilter::make('type')
                    ->label('Response Code')
                    ->placeholder('Select redirection type')
                    ->options(self::TYPES),

                SelectFilter::make('status')
                    ->label('Status')
                    ->placeholder('Select Status')
                    ->options(self::STATUSES),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(4)
            ->recordActions([
                EditAction::make()
                    ->label('')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('success')
                    ->tooltip('View / Edit')
                    ->modalHeading('Redirection Form')
                    ->modalSubmitActionLabel('Submit')
                    ->modalCancelActionLabel('Close'),
                DeleteAction::make()->label('')->tooltip('Delete'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageRedirections::route('/'),
        ];
    }
}
