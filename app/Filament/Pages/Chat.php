<?php

namespace App\Filament\Pages;

use App\Models\ChatAssociate;
use App\Models\ChatNumber;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use App\Filament\Concerns\HasPagePermission;
use UnitEnum;

class Chat extends Page implements HasSchemas
{
    use HasPagePermission;
    use InteractsWithSchemas;

    protected static function permission(): array
    {
        return ['chat', 'view'];
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $title = 'Chat';

    protected static ?int $navigationSort = 3;

    protected static ?string $slug = 'chat';

    protected string $view = 'filament.pages.chat';

    public ?array $data = [];

    public function getMaxContentWidth(): Width|string|null
    {
        return Width::Full;
    }

    public function mount(): void
    {
        $this->fillForm();
    }

    protected function fillForm(): void
    {
        $this->form->fill([
            'associates' => ChatAssociate::orderBy('sort')->get()
                ->map(fn($a) => ['id' => $a->id, 'image_id' => $a->image_id, 'phone' => $a->phone, 'status' => $a->status])
                ->all(),
            'numbers' => ChatNumber::orderBy('sort')->get()
                ->map(fn($n) => ['id' => $n->id, 'phone' => $n->phone, 'status' => $n->status])
                ->all(),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        $status = Select::make('status')
            ->label('Status')
            ->options(['active' => 'Active', 'inactive' => 'Inactive'])
            ->default('active')
            ->required()
            ->native(false);

        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('chat')->tabs([
                    Tab::make('Associates')->schema([
                        Repeater::make('associates')
                            ->label('Discussion Associates')
                            ->addActionLabel('Add Associate')
                            ->reorderable()
                            ->columns(['default' => 1, 'md' => 3])
                            ->schema([
                                Hidden::make('id'),
                                CuratorPicker::make('image_id')->label('Image'),
                                TextInput::make('phone')
                                    ->label('Phone Number')
                                    ->tel()
                                    ->required()
                                    ->maxLength(30)
                                    ->helperText('Example: 01898885400'),
                                (clone $status),
                            ]),
                    ]),

                    Tab::make('Product Chat')->schema([
                        Repeater::make('numbers')
                            ->label('Product Chat')
                            ->addActionLabel('Add Number')
                            ->reorderable()
                            ->columns(['default' => 1, 'md' => 2])
                            ->schema([
                                Hidden::make('id'),
                                TextInput::make('phone')
                                    ->label('Phone Number')
                                    ->tel()
                                    ->required()
                                    ->maxLength(30)
                                    ->helperText('Example: +8801898885400'),
                                (clone $status),
                            ]),
                    ]),
                ])->persistTabInQueryString(),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')->label('Update')->action('save'),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        $this->persist(ChatAssociate::class, $state['associates'] ?? [], ['image_id']);
        $this->persist(ChatNumber::class, $state['numbers'] ?? [], []);

        $this->fillForm();

        Notification::make()->title('Chat settings updated')->success()->send();
    }

    /** Create, update and remove rows so the table matches the form. */
    private function persist(string $model, array $rows, array $extra): void
    {
        $keep = [];

        foreach (array_values($rows) as $i => $row) {
            $attrs = [
                'phone' => trim((string) ($row['phone'] ?? '')),
                'status' => $row['status'] ?? 'active',
                'sort' => $i,
            ];

            foreach ($extra as $key) {
                $attrs[$key] = $row[$key] ?? null;
            }

            $record = !empty($row['id']) ? $model::find($row['id']) : null;

            if ($record) {
                $record->update($attrs);
            } else {
                $record = $model::create($attrs);
            }

            $keep[] = $record->id;
        }

        $model::whereNotIn('id', $keep)->delete();
    }
}
