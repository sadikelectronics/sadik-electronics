<?php

namespace App\Filament\Resources\Reviews;

use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\Reviews\Pages\ManageReviews;
use App\Models\Review;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ReviewResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = Review::class;

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Product Manage';

    protected static ?string $navigationLabel = 'Review';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'customer_name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            ToggleButtons::make('rating')
                ->label('Select Your Product Rating')
                ->options([
                    1 => '1 ★',
                    2 => '2 ★',
                    3 => '3 ★',
                    4 => '4 ★',
                    5 => '5 ★',
                ])
                ->default(5)
                ->inline()
                ->required(),

            Select::make('product_id')
                ->label('Search Product')
                ->placeholder('Search product')
                ->relationship('product', 'name')
                ->searchable()
                ->required(),

            TextInput::make('customer_name')
                ->label('User Name')
                ->placeholder('Enter name')
                ->required()
                ->maxLength(255),

            Textarea::make('comment')
                ->label('Your review')
                ->placeholder('Enter Review')
                ->rows(4)
                ->required(),

            CuratorPicker::make('images')
                ->label('Review photos (optional)')
                ->multiple(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->heading('Reviews')
            ->columns([
                TextColumn::make('product.name')
                    ->label('Product Name')
                    ->wrap()
                    ->limit(40)
                    ->searchable(),

                TextColumn::make('comment')
                    ->label('Comment')
                    ->wrap()
                    ->limit(200),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M, Y')
                    ->sortable(),

                TextColumn::make('rating')
                    ->label('Rating')
                    ->sortable(),

                TextColumn::make('customer_name')
                    ->label('Customer Name')
                    ->searchable(),

                SelectColumn::make('status')
                    ->label('Status')
                    ->options([
                        'approved' => 'Approved',
                        'pending' => 'Pending',
                        'rejected' => 'Rejected',
                    ])
                    ->selectablePlaceholder(false),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordUrl(null)
            ->recordAction(null)
            ->recordActions([
                EditAction::make()->modalHeading('Edit Review'),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageReviews::route('/'),
        ];
    }
}
