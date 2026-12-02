<?php

namespace App\Filament\Resources\Questions;

use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\Questions\Pages\ManageQuestions;
use App\Models\Question;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class QuestionResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = Question::class;

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Product Manage';

    protected static ?string $navigationLabel = 'Question';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'question';

    /** Number of questions still waiting for an answer. */
    public static function getNavigationBadge(): ?string
    {
        $count = Question::where(fn ($q) => $q->whereNull('answer')->orWhere('answer', ''))->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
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

            Textarea::make('question')
                ->label('Your question')
                ->placeholder('Enter Question')
                ->rows(3)
                ->required()
                ->maxLength(1000),

            Textarea::make('answer')
                ->label('Your answer')
                ->placeholder('Enter Answer')
                ->rows(5),

            Toggle::make('is_published')
                ->label('Show on website')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->heading('Questions')
            ->columns([
                TextColumn::make('product.name')
                    ->label('Product Name')
                    ->wrap()
                    ->limit(40)
                    ->searchable(),

                TextColumn::make('customer_name')
                    ->label('Customer Name')
                    ->searchable(),

                TextColumn::make('question')
                    ->label('Question')
                    ->wrap()
                    ->limit(200)
                    ->searchable(),

                TextColumn::make('answer')
                    ->label('Answer')
                    ->wrap()
                    ->limit(200)
                    ->placeholder('-'),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M, Y')
                    ->sortable(),

                ToggleColumn::make('is_published')
                    ->label('Status'),
            ])
            ->filters([
                Filter::make('unanswered')
                    ->label('Unanswered only')
                    ->toggle()
                    ->query(fn (Builder $query) => $query->where(
                        fn ($q) => $q->whereNull('answer')->orWhere('answer', '')
                    )),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordUrl(null)
            ->recordAction(null)
            ->recordActions([
                EditAction::make()->modalHeading('Edit Question'),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageQuestions::route('/'),
        ];
    }
}
