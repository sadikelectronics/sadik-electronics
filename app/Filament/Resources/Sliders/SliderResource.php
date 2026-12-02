<?php

namespace App\Filament\Resources\Sliders;

use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\Sliders\Pages\ManageSliders;
use App\Models\Slider;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Awcodes\Curator\Components\Tables\CuratorColumn;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class SliderResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = Slider::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Web Manage';

    protected static ?string $navigationLabel = 'Slider Manage';

    protected static ?string $modelLabel = 'Slider';

    protected static ?string $pluralModelLabel = 'Sliders';

    protected static ?int $navigationSort = 2;

    public const STATUSES = ['active' => 'Active', 'inactive' => 'Inactive'];

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Slider Name')->placeholder('Slider Name')->required()->maxLength(255),
            TextInput::make('short_title')->label('Slider Short Title')->placeholder('Slider Short Title')->maxLength(255),
            Textarea::make('description')->label('Slider Description')->placeholder('Slider Description')->rows(2),
            TextInput::make('url')->label('Slider Url')->placeholder('/offers/11-11-mega-sale or https://…')->maxLength(500),
            Select::make('status')->label('Status')->placeholder('Select')->options(self::STATUSES)->default('active')->required()->native(false),
            TextInput::make('priority')->label('Priority')->numeric()->default(0)->required()->helperText('Lower number shows first.'),
            CuratorPicker::make('image_id')->label('Slider Image')->required(),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->heading('Slider Items')
            ->defaultSort('priority')
            ->paginated([20, 50])
            ->columns([
                CuratorColumn::make('image')->label('Image')->size(90),
                TextColumn::make('name')->label('Name')->wrap()->searchable(),
                TextColumn::make('url')->label('Url')->limit(40),
                TextColumn::make('priority')->label('Priority'),
                TextColumn::make('status')->label('Status')->formatStateUsing(fn (string $state) => self::STATUSES[$state] ?? $state),
            ])
            ->recordActions([
                EditAction::make()->label('')->color('success')->tooltip('Edit')->modalHeading('Slider Form'),
                DeleteAction::make()->label('')->tooltip('Delete'),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSliders::route('/')];
    }
}
