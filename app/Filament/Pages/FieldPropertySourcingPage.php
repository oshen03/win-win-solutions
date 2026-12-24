<?php

namespace App\Filament\Pages;

use App\Actions\FieldIntake\SubmitFieldPropertySourcingAction;
use App\Filament\Clusters\FieldIntake;
use App\Models\DeedType;
use App\Models\District;
use App\Services\LandExtentConverter;
use App\Services\SystemSettingsService;
use App\Support\RoleAccess;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class FieldPropertySourcingPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $cluster = FieldIntake::class;

    protected static ?string $slug = 'property-sourcing';

    protected static ?string $navigationIcon = 'heroicon-o-home-modern';

    protected static ?string $navigationLabel = 'Property Sourcing';

    protected static ?string $title = 'Property Sourcing';

    protected static ?int $navigationSort = 1;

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
            'property_type' => 'Bare Land',
            'deed_type' => 'Sinnakkara',
            'agreed_commission_pct' => app(SystemSettingsService::class)->getFloat('default_brokerage_fee_pct', 3.0),
            'extent_acres' => 0,
            'extent_roods' => 0,
            'extent_perches' => 0,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Seller & Mandate')
                    ->columns(1)
                    ->schema([
                        Forms\Components\TextInput::make('seller_name')->label('Seller Full Name')->required(),
                        Forms\Components\TextInput::make('seller_phone')->label('Seller Mobile')->tel()->required(),
                        Forms\Components\TextInput::make('seller_nic')->label('Seller NIC / Passport'),
                        Forms\Components\FileUpload::make('signed_mandate_path')
                            ->label('Signed Brokerage Mandate Photo/PDF')
                            ->disk('public')
                            ->directory('field-intake/mandates'),
                    ]),
                Forms\Components\Section::make('Property Location & GPS')
                    ->columns(1)
                    ->schema([
                        Forms\Components\TextInput::make('title')->label('Listing Title')->required(),
                        Forms\Components\Select::make('property_type')
                            ->options([
                                'Bare Land' => 'Bare Land',
                                'Residential House' => 'Residential House',
                                'Commercial Property' => 'Commercial Property',
                                'Agricultural / Plantation Land' => 'Agricultural / Plantation Land',
                                'Cabana / Leisure Land' => 'Cabana / Leisure Land',
                            ])
                            ->required(),
                        Forms\Components\Select::make('district')
                            ->options(fn (): array => District::query()->pluck('name', 'name')->all())
                            ->searchable()
                            ->required(),
                        Forms\Components\TextInput::make('city')->label('Town / City')->required(),
                        Forms\Components\TextInput::make('latitude')->numeric(),
                        Forms\Components\TextInput::make('longitude')->numeric(),
                    ]),
                Forms\Components\Section::make('Extent (A-R-P), Pricing & Documents')
                    ->columns(1)
                    ->schema([
                        Forms\Components\TextInput::make('extent_acres')->numeric()->default(0)->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => $set('total_extent_perches', LandExtentConverter::toPerches($get('extent_acres'), $get('extent_roods'), $get('extent_perches')))),
                        Forms\Components\TextInput::make('extent_roods')->numeric()->default(0)->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => $set('total_extent_perches', LandExtentConverter::toPerches($get('extent_acres'), $get('extent_roods'), $get('extent_perches')))),
                        Forms\Components\TextInput::make('extent_perches')->numeric()->default(0)->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => $set('total_extent_perches', LandExtentConverter::toPerches($get('extent_acres'), $get('extent_roods'), $get('extent_perches')))),
                        Forms\Components\TextInput::make('total_extent_perches')->label('Total Perches (Auto)')->numeric()->readOnly(),
                        Forms\Components\Select::make('deed_type')
                            ->options(fn (): array => DeedType::where('is_active', true)->pluck('name', 'name')->all() ?: ['Sinnakkara' => 'Sinnakkara'])
                            ->default('Sinnakkara'),
                        Forms\Components\TextInput::make('expected_net_price')->label('Seller Net Asking Price (LKR)')->numeric()->prefix('Rs.')->required(),
                        Forms\Components\TextInput::make('agreed_commission_pct')->label('Agreed Brokerage (%)')->numeric()->suffix('%')->required(),
                        Forms\Components\FileUpload::make('property_photos')->multiple()->image()->disk('public')->directory('field-intake/properties'),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $property = app(SubmitFieldPropertySourcingAction::class)->execute($this->form->getState(), auth()->user());
        Notification::make()
            ->title('Property Submitted for Review')
            ->body("Created '{$property->title}' in Pending_Review status.")
            ->success()
            ->send();
        $this->mount();
    }
}
