<?php

namespace App\Filament\Pages;

use App\Actions\FieldIntake\SubmitLandFeasibilityIntakeAction;
use App\Models\Branch;
use App\Models\District;
use App\Models\LocalAuthority;
use App\Support\RoleAccess;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class FieldLandFeasibilityIntakePage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationGroup = 'Projects';

    protected static ?string $slug = 'land-leads';

    protected static ?string $navigationIcon = 'heroicon-o-squares-plus';

    protected static ?string $navigationLabel = 'Land Leads';

    protected static ?string $title = 'New Land Lead';

    protected static ?int $navigationSort = 2;

    protected static string $view = 'filament.pages.field-intake-form';

    public static function canAccess(): bool
    {
        return RoleAccess::hasAny(auth()->user(), RoleAccess::PROJECTS);
    }

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'branch' => 'Kegalle',
            'extent_acres' => 0,
            'extent_roods' => 0,
            'extent_perches' => 0,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Proposed Land & Site Conditions')
                    ->columns(1)
                    ->schema([
                        Forms\Components\TextInput::make('name')->label('Proposed Land / Estate Name')->required(),
                        Forms\Components\Select::make('branch')
                            ->options(fn (): array => Branch::where('is_active', true)->pluck('name', 'name')->all() ?: ['Kegalle' => 'Kegalle'])
                            ->required(),
                        Forms\Components\Select::make('district_id')
                            ->label('District')
                            ->options(fn (): array => District::query()->pluck('name', 'id')->all())
                            ->searchable()
                            ->required(),
                        Forms\Components\Select::make('local_authority_id')
                            ->label('Local Authority')
                            ->options(fn (): array => LocalAuthority::query()->pluck('name', 'id')->all())
                            ->searchable(),
                        Forms\Components\TextInput::make('location')->label('Village / Road Location')->required(),
                        Forms\Components\TextInput::make('road_width_ft')->label('Access Road Width (Ft)')->numeric(),
                        Forms\Components\TextInput::make('utility_proximity_notes')->label('3-Phase Power & Water Main Proximity'),
                        Forms\Components\Textarea::make('flood_slope_risk_notes')->label('Flood / Slope / Terrain Risk Notes')->rows(2),
                    ]),
                Forms\Components\Section::make('Extent, Contacts & Asking Price')
                    ->columns(1)
                    ->schema([
                        Forms\Components\TextInput::make('extent_acres')->numeric()->default(0)->required(),
                        Forms\Components\TextInput::make('extent_roods')->numeric()->default(0)->required(),
                        Forms\Components\TextInput::make('extent_perches')->numeric()->default(0)->required(),
                        Forms\Components\TextInput::make('asking_purchase_price')->label('Owner Asking Total Price (LKR)')->numeric()->prefix('Rs.')->required(),
                        Forms\Components\TextInput::make('landowner_name')->label('Landowner Name')->required(),
                        Forms\Components\TextInput::make('landowner_phone')->label('Landowner Phone'),
                        Forms\Components\TextInput::make('introducer_name')->label('Introducer Name'),
                        Forms\Components\TextInput::make('introducer_phone')->label('Introducer Phone'),
                        Forms\Components\FileUpload::make('plan_copy_path')->label('Survey Plan / Site Photos')->disk('public')->directory('field-intake/land-plans'),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $project = app(SubmitLandFeasibilityIntakeAction::class)->execute($this->form->getState(), auth()->user());
        Notification::make()
            ->title("Feasibility Draft Created: {$project->code}")
            ->body('21-Section Cost Template & Sri Lanka Stamp Duty initialized for Director review.')
            ->success()
            ->send();
        $this->mount();
    }
}
