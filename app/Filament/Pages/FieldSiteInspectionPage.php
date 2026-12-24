<?php

namespace App\Filament\Pages;

use App\Actions\FieldIntake\SubmitFieldInspectionAction;
use App\Filament\Clusters\FieldIntake;
use App\Models\BrokerageLead;
use App\Models\BrokerageProperty;
use App\Models\Customer;
use App\Models\ProjectLot;
use App\Support\RoleAccess;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class FieldSiteInspectionPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $cluster = FieldIntake::class;

    protected static ?string $slug = 'site-inspection';

    protected static ?string $navigationIcon = 'heroicon-o-eye';

    protected static ?string $navigationLabel = 'Site Visit Check-In';

    protected static ?string $title = 'Site Visit Check-In';

    protected static ?int $navigationSort = 2;

    protected static string $view = 'filament.pages.field-intake-form';

    public static function canAccess(): bool
    {
        return RoleAccess::hasAny(auth()->user(), RoleAccess::combine(RoleAccess::SALES, RoleAccess::PROJECTS));
    }

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'inspection_date' => now()->format('Y-m-d\TH:i'),
            'interest_temperature' => 'Warm',
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Lead / Customer & Target Asset')
                    ->columns(1)
                    ->schema([
                        Forms\Components\Select::make('lead_id')
                            ->label('Existing Lead (Optional)')
                            ->options(fn (): array => BrokerageLead::query()->pluck('customer_name', 'id')->all())
                            ->searchable(),
                        Forms\Components\Select::make('customer_id')
                            ->label('Or CRM Customer (Optional)')
                            ->options(fn (): array => Customer::query()->pluck('full_name', 'id')->all())
                            ->searchable(),
                        Forms\Components\TextInput::make('quick_lead_name')->label('Or Quick-Create Buyer Name'),
                        Forms\Components\TextInput::make('quick_lead_phone')->label('Quick-Create Buyer Phone'),
                        Forms\Components\Select::make('property_id')
                            ->label('Brokerage Property')
                            ->options(fn (): array => BrokerageProperty::query()->pluck('title', 'id')->all())
                            ->searchable(),
                        Forms\Components\Select::make('lot_id')
                            ->label('Or Project Lot')
                            ->options(fn (): array => ProjectLot::with('project')->get()->mapWithKeys(fn ($l) => [$l->id => ($l->project?->code ?? 'PRJ') . " — {$l->lot_number}"])->all())
                            ->searchable(),
                    ]),
                Forms\Components\Section::make('Inspection Feedback & GPS')
                    ->columns(1)
                    ->schema([
                        Forms\Components\DateTimePicker::make('inspection_date')->required(),
                        Forms\Components\TextInput::make('latitude')->numeric(),
                        Forms\Components\TextInput::make('longitude')->numeric(),
                        Forms\Components\Select::make('interest_temperature')
                            ->options(['Hot' => 'Hot (Ready to Negotiate)', 'Warm' => 'Warm (Interested)', 'Cold' => 'Cold (Just Browsing)'])
                            ->required(),
                        Forms\Components\TextInput::make('offered_price')->label('Buyer Offered Price (LKR)')->numeric()->prefix('Rs.'),
                        Forms\Components\Textarea::make('objections')->label('Key Objections / Notes')->rows(2),
                        Forms\Components\DatePicker::make('next_follow_up_date'),
                        Forms\Components\FileUpload::make('photo_path')->label('Site Check-In Photo')->image()->disk('public')->directory('field-intake/inspections'),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        app(SubmitFieldInspectionAction::class)->execute($this->form->getState(), auth()->user());
        Notification::make()->title('Site Visit Check-In Logged')->success()->send();
        $this->mount();
    }
}
