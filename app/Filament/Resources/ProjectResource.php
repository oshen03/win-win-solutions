<?php

namespace App\Filament\Resources;

use App\Exports\ProjectFeasibilityExport;
use App\Filament\Resources\ProjectResource\Pages;
use App\Models\LandOwner;
use App\Models\Project;
use App\Services\LandExtentConverter;
use App\Services\ProjectFinancialCalculator;
use App\Services\ProjectPdfReportService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationGroup = 'Land Development ERP';

    protected static ?string $navigationLabel = 'Lands & Projects';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Project Management ERP')
                    ->tabs([
                        // TAB 1: Basic & Location Info
                        Forms\Components\Tabs\Tab::make('1. Basic & Location Info')
                            ->icon('heroicon-o-map-pin')
                            ->schema([
                                Forms\Components\Section::make('Project Identification & Dates')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('name')
                                            ->label('Project Name')
                                            ->required()
                                            ->placeholder('e.g., Heritage - 1 / FT Cabana Mailapitiya')
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state): void {
                                                if (empty($get('code')) && ! empty($state)) {
                                                    $clean = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $state), 0, 6));
                                                    $set('code', 'PRJ-' . $clean . '-' . rand(100, 999));
                                                }
                                            }),
                                        Forms\Components\TextInput::make('code')
                                            ->label('Project Code')
                                            ->required()
                                            ->unique(ignoreRecord: true)
                                            ->placeholder('e.g., PRJ-CAB-001'),
                                        Forms\Components\Select::make('branch')
                                            ->label('Branch')
                                            ->options([
                                                'Kandy' => 'Kandy Branch',
                                                'Kegalle' => 'Kegalle Branch',
                                                'Colombo' => 'Head Office / Colombo',
                                                'Kurunegala' => 'Kurunegala Branch',
                                                'Gampaha' => 'Gampaha Branch',
                                            ])
                                            ->default('Kandy')
                                            ->required(),
                                        Forms\Components\TextInput::make('property_name_as_per_deed')
                                            ->label('Property Name (As Per Deed)')
                                            ->placeholder('e.g., Hathbawa Watta / Kotiyakumbura Estate')
                                            ->columnSpan(2),
                                        Forms\Components\TextInput::make('location')
                                            ->label('Town / Display Location')
                                            ->placeholder('e.g., Hathbawa, Mailapitiya Kandy'),
                                        Forms\Components\Select::make('district')
                                            ->label('District')
                                            ->options([
                                                'Kegalle' => 'Kegalle',
                                                'Kandy' => 'Kandy',
                                                'Kurunegala' => 'Kurunegala',
                                                'Colombo' => 'Colombo',
                                                'Gampaha' => 'Gampaha',
                                                'Matale' => 'Matale',
                                                'Kalutara' => 'Kalutara',
                                            ])
                                            ->searchable(),
                                        Forms\Components\Select::make('local_authority')
                                            ->label('Provincial / Local Authority')
                                            ->options([
                                                'Kegalle Pradeshiya Sabha' => 'Kegalle Pradeshiya Sabha',
                                                'Kegalle Urban Council' => 'Kegalle Urban Council',
                                                'Mawanella Pradeshiya Sabha' => 'Mawanella Pradeshiya Sabha',
                                                'Kandy Municipal Council' => 'Kandy Municipal Council',
                                                'Pathahewaheta Pradeshiya Sabha' => 'Pathahewaheta Pradeshiya Sabha',
                                                'Kurunegala Municipal Council' => 'Kurunegala Municipal Council',
                                                'Kaduwela Municipal Council' => 'Kaduwela Municipal Council',
                                            ])
                                            ->searchable(),
                                        Forms\Components\DatePicker::make('date_of_purchase')
                                            ->label('Date of Purchase')
                                            ->default(now()),
                                        Forms\Components\DatePicker::make('selling_starts_on')
                                            ->label('Selling Starts On')
                                            ->default(now()->addMonths(3)),
                                        Forms\Components\Textarea::make('street_address')
                                            ->label('Street Address & Access Directions')
                                            ->rows(2)
                                            ->columnSpan(2),
                                        Forms\Components\Textarea::make('land_remarks')
                                            ->label('Land Remarks')
                                            ->rows(2),
                                        Forms\Components\Textarea::make('environment_data')
                                            ->label('Environment / Terrain & Utility Data')
                                            ->rows(2)
                                            ->columnSpan(2),
                                    ]),

                                Forms\Components\Section::make('Introducer / Source Management')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\Select::make('introducer_id')
                                            ->label('Land Introducer')
                                            ->relationship('introducer', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->createOptionForm([
                                                Forms\Components\TextInput::make('name')
                                                    ->label('Introducer Full Name')
                                                    ->required(),
                                                Forms\Components\TextInput::make('phone')
                                                    ->label('Phone Number')
                                                    ->tel(),
                                                Forms\Components\TextInput::make('nic')
                                                    ->label('NIC Number'),
                                                Forms\Components\TextInput::make('commission_rate')
                                                    ->label('Commission Rate (%)')
                                                    ->numeric()
                                                    ->suffix('%')
                                                    ->default(1.00),
                                                Forms\Components\Textarea::make('address')
                                                    ->label('Address')
                                                    ->rows(2),
                                                Forms\Components\Textarea::make('notes')
                                                    ->label('Notes')
                                                    ->rows(2),
                                            ])
                                            ->live()
                                            ->afterStateUpdated(function (Set $set, $state): void {
                                                if ($state && $introducer = \App\Models\LandIntroducer::find($state)) {
                                                    $set('introducer_name', $introducer->name);
                                                    $set('introducer_phone', $introducer->phone);
                                                    $set('introducer_address', $introducer->address);
                                                }
                                            }),
                                        Forms\Components\DatePicker::make('introduced_date')
                                            ->label('Introduced Date')
                                            ->default(now()),
                                        Forms\Components\TextInput::make('introducer_commission')
                                            ->label('Agreed Introducer Commission (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->default(0),
                                        Forms\Components\TextInput::make('introducer_name')
                                            ->label('Introducer Name (Snapshot)')
                                            ->placeholder('e.g., Tikiri Banda'),
                                        Forms\Components\TextInput::make('introducer_phone')
                                            ->label('Introducer Phone')
                                            ->tel(),
                                        Forms\Components\TextInput::make('introducer_address')
                                            ->label('Introducer Address'),
                                    ]),

                                Forms\Components\Section::make('Project Timeline (Months)')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('project_period_months')
                                            ->label('Total Project Period (Months)')
                                            ->numeric()
                                            ->default(9)
                                            ->required(),
                                        Forms\Components\TextInput::make('development_period_months')
                                            ->label('Development Period (Months)')
                                            ->numeric()
                                            ->default(3)
                                            ->required(),
                                        Forms\Components\TextInput::make('selling_period_months')
                                            ->label('Selling Period (Months)')
                                            ->numeric()
                                            ->default(6)
                                            ->required(),
                                    ]),
                            ]),

                        // TAB 2: Land Owners
                        Forms\Components\Tabs\Tab::make('2. Land Owners')
                            ->icon('heroicon-o-users')
                            ->schema([
                                Forms\Components\Section::make('Registered Land Owners (Multi-Owner Registry)')
                                    ->description('Add one or more legal owners with NIC, contact details, address, and ownership share percentage.')
                                    ->schema([
                                        Forms\Components\Repeater::make('projectLandOwners')
                                            ->relationship('projectLandOwners')
                                            ->columns(5)
                                            ->schema([
                                                Forms\Components\Select::make('land_owner_id')
                                                    ->label('Existing Owner (Optional)')
                                                    ->options(fn () => LandOwner::query()->orderBy('name')->pluck('name', 'id'))
                                                    ->searchable()
                                                    ->live()
                                                    ->afterStateUpdated(function (Set $set, $state): void {
                                                        if ($state && $owner = LandOwner::find($state)) {
                                                            $set('name', $owner->name);
                                                            $set('nic', $owner->nic);
                                                            $set('phone', $owner->phone);
                                                            $set('address', $owner->address);
                                                        }
                                                    })
                                                    ->columnSpan(2),
                                                Forms\Components\TextInput::make('name')
                                                    ->label('Owner Name')
                                                    ->required()
                                                    ->placeholder('e.g., Mr Asitha Bandara Herath')
                                                    ->columnSpan(2),
                                                Forms\Components\TextInput::make('ownership_share_pct')
                                                    ->label('Share %')
                                                    ->numeric()
                                                    ->suffix('%')
                                                    ->default(100),
                                                Forms\Components\TextInput::make('nic')
                                                    ->label('NIC / Reg No')
                                                    ->placeholder('841520981V'),
                                                Forms\Components\TextInput::make('phone')
                                                    ->label('Phone')
                                                    ->tel()
                                                    ->placeholder('070 637 3040'),
                                                Forms\Components\Textarea::make('address')
                                                    ->label('Address')
                                                    ->rows(1)
                                                    ->columnSpan(3),
                                            ])
                                            ->mutateRelationshipDataBeforeFillUsing(function (array $data): array {
                                                if (! empty($data['land_owner_id']) && $owner = LandOwner::find($data['land_owner_id'])) {
                                                    $data['name'] = $owner->name;
                                                    $data['nic'] = $owner->nic;
                                                    $data['phone'] = $owner->phone;
                                                    $data['address'] = $owner->address;
                                                }

                                                return $data;
                                            })
                                            ->mutateRelationshipDataBeforeCreateUsing(fn (array $data): array => self::resolveLandOwnerPivotData($data))
                                            ->mutateRelationshipDataBeforeSaveUsing(fn (array $data): array => self::resolveLandOwnerPivotData($data))
                                            ->defaultItems(0)
                                            ->addActionLabel('Add Land Owner'),
                                    ]),

                                Forms\Components\Section::make('Primary Landowner Snapshot (Deed Reference)')
                                    ->collapsed()
                                    ->columns(4)
                                    ->schema([
                                        Forms\Components\TextInput::make('landowner_name')
                                            ->label('Primary Owner Name'),
                                        Forms\Components\TextInput::make('landowner_phone')
                                            ->label('Primary Phone')
                                            ->tel(),
                                        Forms\Components\TextInput::make('landowner_nic')
                                            ->label('Primary NIC'),
                                        Forms\Components\TextInput::make('landowner_address')
                                            ->label('Primary Address'),
                                    ]),

                                Forms\Components\Section::make('Land Reservations Schedule (Roads, Drains & Open Spaces)')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\Repeater::make('reservations')
                                            ->relationship('reservations')
                                            ->columns(3)
                                            ->schema([
                                                Forms\Components\Select::make('reservation_type')
                                                    ->label('Reservation Type')
                                                    ->options([
                                                        'Road' => 'Road Reservation',
                                                        'Drain' => 'Drain Reservation',
                                                        'Open Space' => 'Open Space Reservation',
                                                        'Public Purpose' => 'Public Purpose Reservation',
                                                        'Canal' => 'Canal Reservation',
                                                        'High Tension Line' => 'High Tension Line Reservation',
                                                        'Other' => 'Other Reservation',
                                                    ])
                                                    ->required(),
                                                Forms\Components\TextInput::make('extent_pcs')
                                                    ->label('Extent (Pcs)')
                                                    ->numeric()
                                                    ->required()
                                                    ->live(onBlur: true)
                                                    ->suffix('Pcs'),
                                                Forms\Components\TextInput::make('remarks')
                                                    ->label('Remarks / Council Specs')
                                                    ->placeholder('e.g., 20ft road reserve'),
                                            ])
                                            ->defaultItems(0)
                                            ->live()
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculateExtents($get, $set)),
                                    ]),

                                Forms\Components\Section::make('Inventory of Valuable Assets & Trees')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\Repeater::make('valuableItems')
                                            ->relationship('valuableItems')
                                            ->columns(4)
                                            ->schema([
                                                Forms\Components\TextInput::make('item_name')
                                                    ->label('Item / Tree Description')
                                                    ->required(),
                                                Forms\Components\TextInput::make('quantity')
                                                    ->label('Quantity')
                                                    ->numeric()
                                                    ->default(1)
                                                    ->required(),
                                                Forms\Components\TextInput::make('estimated_value')
                                                    ->label('Estimated Value (Rs.)')
                                                    ->numeric()
                                                    ->prefix('Rs.')
                                                    ->default(0),
                                                Forms\Components\TextInput::make('salvage_valuation')
                                                    ->label('Salvage Valuation (Rs.)')
                                                    ->numeric()
                                                    ->prefix('Rs.')
                                                    ->default(0),
                                            ])
                                            ->defaultItems(0),
                                    ]),
                            ]),

                        // TAB 3: Extents & Pricing
                        Forms\Components\Tabs\Tab::make('3. Extents & Pricing')
                            ->icon('heroicon-o-calculator')
                            ->schema([
                                Forms\Components\Section::make('Survey Extent (Acres / Roods / Perches)')
                                    ->description('Input Acres, Roods, and Perches. Total perches and decimal acres recalculate live via LandExtentConverter.')
                                    ->columns(5)
                                    ->schema([
                                        Forms\Components\TextInput::make('extent_acres')
                                            ->label('Acres')
                                            ->numeric()
                                            ->integer()
                                            ->default(0)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculateExtents($get, $set)),
                                        Forms\Components\TextInput::make('extent_roods')
                                            ->label('Roods')
                                            ->numeric()
                                            ->integer()
                                            ->default(0)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculateExtents($get, $set)),
                                        Forms\Components\TextInput::make('extent_perches')
                                            ->label('Perches')
                                            ->numeric()
                                            ->default(0)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculateExtents($get, $set)),
                                        Forms\Components\TextInput::make('total_perches')
                                            ->label('Total Perches')
                                            ->numeric()
                                            ->default(0)
                                            ->readOnly()
                                            ->suffix('Pcs')
                                            ->helperText('(Acs * 160) + (Rds * 40) + Pcs'),
                                        Forms\Components\TextInput::make('total_acres')
                                            ->label('Total Acres')
                                            ->numeric()
                                            ->default(0)
                                            ->readOnly()
                                            ->suffix('Acs'),

                                        Forms\Components\Hidden::make('acs')->default(0),
                                        Forms\Components\Hidden::make('rds')->default(0),
                                        Forms\Components\Hidden::make('pcs')->default(0),

                                        Forms\Components\TextInput::make('total_reservations_perches')
                                            ->label('Reserved Area (Pcs)')
                                            ->numeric()
                                            ->default(0)
                                            ->readOnly()
                                            ->suffix('Pcs'),
                                        Forms\Components\TextInput::make('saleable_perches')
                                            ->label('Saleable Area (Pcs)')
                                            ->numeric()
                                            ->default(0)
                                            ->readOnly()
                                            ->suffix('Pcs'),
                                        Forms\Components\TextInput::make('commercial_perches')
                                            ->label('Commercial (Pcs)')
                                            ->numeric()
                                            ->default(0)
                                            ->suffix('Pcs'),
                                        Forms\Components\TextInput::make('residential_perches')
                                            ->label('Residential (Pcs)')
                                            ->numeric()
                                            ->default(0)
                                            ->suffix('Pcs'),
                                    ]),

                                Forms\Components\Section::make('Acquisition Pricing')
                                    ->columns(4)
                                    ->schema([
                                        Forms\Components\TextInput::make('perch_cost_price')
                                            ->label('Perch Cost Price (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->default(0)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (Get $get, Set $set, $state): void {
                                                $totPcs = (float) $get('total_perches');
                                                $rate = (float) ($state ?? 0);
                                                $set('negotiated_price_per_perch', $rate);
                                                if ($totPcs > 0 && $rate > 0) {
                                                    $total = round($totPcs * $rate, 2);
                                                    $set('total_land_price', $total);
                                                    $set('total_purchase_price', $total);
                                                }
                                            }),
                                        Forms\Components\TextInput::make('total_land_price')
                                            ->label('Total Land Purchase Price (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->default(0)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (Get $get, Set $set, $state): void {
                                                $totPcs = (float) $get('total_perches');
                                                $total = (float) ($state ?? 0);
                                                $set('total_purchase_price', $total);
                                                if ($totPcs > 0 && $total > 0) {
                                                    $perPc = round($total / $totPcs, 2);
                                                    $set('perch_cost_price', $perPc);
                                                    $set('negotiated_price_per_perch', $perPc);
                                                }
                                            }),
                                        Forms\Components\TextInput::make('cost_per_perch')
                                            ->label('All-in Cost Per Perch (Rs.)')
                                            ->numeric()
                                            ->default(0)
                                            ->prefix('Rs.')
                                            ->readOnly(),
                                        Forms\Components\TextInput::make('total_estimated_cost')
                                            ->label('Total Estimated Cost (Rs.)')
                                            ->numeric()
                                            ->default(0)
                                            ->prefix('Rs.')
                                            ->readOnly(),
                                        Forms\Components\Hidden::make('total_purchase_price'),
                                        Forms\Components\Hidden::make('negotiated_price_per_perch'),
                                    ]),
                            ]),

                        // TAB 4: Document Vault
                        Forms\Components\Tabs\Tab::make('4. Document Vault')
                            ->icon('heroicon-o-folder-open')
                            ->schema([
                                Forms\Components\Section::make('Survey Plan & Title Deed Metadata')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('plan_number')
                                            ->label('Survey Plan Number')
                                            ->placeholder('e.g., Plan No 4512 / 2026'),
                                        Forms\Components\TextInput::make('drawn_by')
                                            ->label('Survey Plan Drawn By')
                                            ->placeholder('Licensed Surveyor Name'),
                                        Forms\Components\DatePicker::make('drawn_date')
                                            ->label('Survey Plan Drawn Date'),
                                        Forms\Components\TextInput::make('deed_number')
                                            ->label('Deed Number')
                                            ->placeholder('e.g., Deed No 1842'),
                                        Forms\Components\TextInput::make('attest_by')
                                            ->label('Attested By (Notary / Lawyer)')
                                            ->placeholder('Attorney-at-Law & Notary Public'),
                                        Forms\Components\DatePicker::make('attest_date')
                                            ->label('Attested Date'),
                                    ]),

                                Forms\Components\Section::make('Plan & Deed Document Uploads')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\FileUpload::make('plan_copy_path')
                                            ->label('Survey Plan Copy (PDF / Image)')
                                            ->disk('public')
                                            ->directory('projects/plans')
                                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                                            ->openable()
                                            ->downloadable(),
                                        Forms\Components\FileUpload::make('deed_copy_path')
                                            ->label('Title Deed Copy (PDF / Image)')
                                            ->disk('public')
                                            ->directory('projects/deeds')
                                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                                            ->openable()
                                            ->downloadable(),
                                    ]),
                            ]),

                        // TAB 5: Cost Estimation & BOQ
                        Forms\Components\Tabs\Tab::make('5. Cost BOQ')
                            ->icon('heroicon-o-banknotes')
                            ->schema([
                                Forms\Components\Section::make('Multi-Category Cost BOQ Ledger')
                                    ->description('Enter budgeted and actual costs. Cumulative costs and cost-per-perch auto-calculate upon save.')
                                    ->schema([
                                        Forms\Components\Repeater::make('costItems')
                                            ->relationship('costItems')
                                            ->columns(6)
                                            ->schema([
                                                Forms\Components\Select::make('category_id')
                                                    ->label('Cost Category')
                                                    ->relationship('category', 'name')
                                                    ->searchable()
                                                    ->preload()
                                                    ->required()
                                                    ->columnSpan(2),
                                                Forms\Components\TextInput::make('item_name')
                                                    ->label('Item Description')
                                                    ->required()
                                                    ->columnSpan(2),
                                                Forms\Components\TextInput::make('budgeted_amount')
                                                    ->label('Budgeted Cost (Rs.)')
                                                    ->numeric()
                                                    ->prefix('Rs.')
                                                    ->required()
                                                    ->default(0),
                                                Forms\Components\TextInput::make('actual_amount')
                                                    ->label('Actual Incurred (Rs.)')
                                                    ->numeric()
                                                    ->prefix('Rs.')
                                                    ->default(0),
                                            ])
                                            ->defaultItems(0)
                                            ->orderColumn('sort_order'),
                                    ]),
                            ]),

                        // TAB 6: Milestones & Approval
                        Forms\Components\Tabs\Tab::make('6. Milestones & Approval')
                            ->icon('heroicon-o-chart-bar')
                            ->schema([
                                Forms\Components\Section::make('Development Milestones Tracker')
                                    ->schema([
                                        Forms\Components\Repeater::make('developmentPlans')
                                            ->relationship('developmentPlans')
                                            ->columns(3)
                                            ->schema([
                                                Forms\Components\TextInput::make('item_title')
                                                    ->label('Milestone Work Item')
                                                    ->required(),
                                                Forms\Components\Select::make('month_number')
                                                    ->label('Project Month')
                                                    ->options(collect(range(1, 12))->mapWithKeys(fn ($m) => [$m => "Month {$m}"])->all())
                                                    ->default(1)
                                                    ->required(),
                                                Forms\Components\TextInput::make('percentage')
                                                    ->label('Completion %')
                                                    ->numeric()
                                                    ->suffix('%')
                                                    ->minValue(0)
                                                    ->maxValue(100)
                                                    ->default(100)
                                                    ->required(),
                                            ])
                                            ->defaultItems(0),
                                    ]),

                                Forms\Components\Section::make('Multi-Tier Sign-Off & Approval Status')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\Select::make('approval_stage')
                                            ->label('Current Approval Stage')
                                            ->options([
                                                'Draft' => 'Draft (Preparing)',
                                                'Assistant Manager' => 'Assistant Manager Verified',
                                                'Manager Accounts' => 'Accounts Audit Passed',
                                                'Branch Manager' => 'Branch Manager Approved',
                                                'Director Approved' => 'Director Final Approval',
                                            ])
                                            ->default('Draft')
                                            ->required(),
                                        Forms\Components\Select::make('status')
                                            ->label('Project Operational Status')
                                            ->options([
                                                'Draft' => 'Draft',
                                                'Pending Approval' => 'Pending Approval',
                                                'Approved' => 'Approved',
                                                'In Development' => 'In Development',
                                                'Selling' => 'Selling',
                                                'Completed' => 'Completed',
                                                'Archived' => 'Archived',
                                            ])
                                            ->default('Draft')
                                            ->required(),
                                    ]),
                            ]),

                        // TAB 7: Sales Pricing & Lots
                        Forms\Components\Tabs\Tab::make('7. Sales & Lots')
                            ->icon('heroicon-o-squares-2x2')
                            ->schema([
                                Forms\Components\Section::make('Sales & Revenue Overview')
                                    ->columns(4)
                                    ->schema([
                                        Forms\Components\TextInput::make('total_projected_sales')
                                            ->label('Total Projected Sales (Rs.)')
                                            ->numeric()
                                            ->default(0)
                                            ->prefix('Rs.')
                                            ->readOnly(),
                                        Forms\Components\TextInput::make('avg_selling_price_per_perch')
                                            ->label('Avg Selling Price / Perch')
                                            ->numeric()
                                            ->default(0)
                                            ->prefix('Rs.')
                                            ->live(onBlur: true),
                                        Forms\Components\TextInput::make('projected_profit')
                                            ->label('Projected Net Profit (Rs.)')
                                            ->numeric()
                                            ->default(0)
                                            ->prefix('Rs.')
                                            ->readOnly(),
                                        Forms\Components\TextInput::make('avg_profit_per_perch')
                                            ->label('Avg Profit / Perch')
                                            ->numeric()
                                            ->default(0)
                                            ->prefix('Rs.')
                                            ->readOnly(),
                                    ]),

                                Forms\Components\Section::make('Subdivided Lots / Blocks Inventory')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\Repeater::make('lots')
                                            ->relationship('lots')
                                            ->columns(6)
                                            ->schema([
                                                Forms\Components\TextInput::make('lot_number')
                                                    ->label('Lot / Block #')
                                                    ->required(),
                                                Forms\Components\TextInput::make('extent_pcs')
                                                    ->label('Extent (Pcs)')
                                                    ->numeric()
                                                    ->required()
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(function (Get $get, Set $set, $state): void {
                                                        $perchPrice = (float) $get('price_per_perch');
                                                        $extent = (float) ($state ?? 0);
                                                        if ($extent > 0 && $perchPrice > 0) {
                                                            $set('total_price', round($extent * $perchPrice, 2));
                                                        }
                                                    }),
                                                Forms\Components\TextInput::make('price_per_perch')
                                                    ->label('Price / Perch (Rs.)')
                                                    ->numeric()
                                                    ->prefix('Rs.')
                                                    ->required()
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(function (Get $get, Set $set, $state): void {
                                                        $extent = (float) $get('extent_pcs');
                                                        $rate = (float) ($state ?? 0);
                                                        if ($rate > 0 && $extent > 0) {
                                                            $set('total_price', round($rate * $extent, 2));
                                                        }
                                                    }),
                                                Forms\Components\TextInput::make('total_price')
                                                    ->label('Total Price (Rs.)')
                                                    ->numeric()
                                                    ->prefix('Rs.')
                                                    ->required(),
                                                Forms\Components\Select::make('status')
                                                    ->label('Status')
                                                    ->options([
                                                        'Available' => 'Available',
                                                        'Reserved' => 'Reserved',
                                                        'Sold' => 'Sold',
                                                    ])
                                                    ->default('Available')
                                                    ->required(),
                                                Forms\Components\Select::make('sales_method')
                                                    ->label('Method')
                                                    ->options([
                                                        'Outright' => 'Outright',
                                                        'Bank Loan' => 'Bank Loan',
                                                        'Easy Payment' => 'Easy Payment',
                                                    ])
                                                    ->nullable(),
                                            ])
                                            ->defaultItems(0),
                                    ]),
                            ]),

                        // TAB 8: Financial Feasibility
                        Forms\Components\Tabs\Tab::make('8. Feasibility & ROI')
                            ->icon('heroicon-o-presentation-chart-line')
                            ->schema([
                                Forms\Components\Section::make('Return on Investment (ROI) Metrics')
                                    ->columns(4)
                                    ->schema([
                                        Forms\Components\TextInput::make('roi_on_cost')
                                            ->label('Overall ROI on Cost')
                                            ->numeric()
                                            ->default(0)
                                            ->suffix('%')
                                            ->readOnly(),
                                        Forms\Components\TextInput::make('roi_on_sales')
                                            ->label('Overall ROI on Sales')
                                            ->numeric()
                                            ->default(0)
                                            ->suffix('%')
                                            ->readOnly(),
                                        Forms\Components\TextInput::make('monthly_roi_on_cost')
                                            ->label('Monthly ROI on Cost')
                                            ->numeric()
                                            ->default(0)
                                            ->suffix('%')
                                            ->readOnly(),
                                        Forms\Components\TextInput::make('monthly_roi_on_sales')
                                            ->label('Monthly ROI on Sales')
                                            ->numeric()
                                            ->default(0)
                                            ->suffix('%')
                                            ->readOnly(),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Code')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary'),
                Tables\Columns\TextColumn::make('name')
                    ->label('Project Name')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Project $record) => ($record->location ?: $record->district) . ' (' . $record->branch . ')'),
                Tables\Columns\TextColumn::make('total_perches')
                    ->label('Total (Pcs)')
                    ->numeric(2)
                    ->suffix(' Pcs')
                    ->sortable(),
                Tables\Columns\TextColumn::make('saleable_perches')
                    ->label('Saleable (Pcs)')
                    ->numeric(2)
                    ->suffix(' Pcs')
                    ->color('success')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_estimated_cost')
                    ->label('Estimated Cost')
                    ->money('LKR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_projected_sales')
                    ->label('Projected Sales')
                    ->money('LKR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('projected_profit')
                    ->label('Net Profit')
                    ->money('LKR')
                    ->weight('bold')
                    ->color('success')
                    ->sortable(),
                Tables\Columns\TextColumn::make('roi_on_cost')
                    ->label('ROI on Cost')
                    ->formatStateUsing(fn ($state) => number_format((float) $state, 2) . '%')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('approval_stage')
                    ->label('Stage')
                    ->colors([
                        'secondary' => 'Draft',
                        'warning' => 'Assistant Manager',
                        'info' => 'Manager Accounts',
                        'primary' => 'Branch Manager',
                        'success' => 'Director Approved',
                    ]),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'secondary' => 'Draft',
                        'warning' => 'Pending Approval',
                        'success' => fn ($state) => in_array($state, ['Approved', 'Selling', 'Completed']),
                        'primary' => 'In Development',
                    ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('branch')
                    ->options([
                        'Kandy' => 'Kandy Branch',
                        'Kegalle' => 'Kegalle Branch',
                        'Colombo' => 'Head Office / Colombo',
                        'Kurunegala' => 'Kurunegala Branch',
                    ]),
                Tables\Filters\SelectFilter::make('approval_stage')
                    ->options([
                        'Draft' => 'Draft',
                        'Assistant Manager' => 'Assistant Manager',
                        'Manager Accounts' => 'Manager Accounts',
                        'Branch Manager' => 'Branch Manager',
                        'Director Approved' => 'Director Approved',
                    ]),
                Tables\Filters\SelectFilter::make('status'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('feasibility')
                        ->label('5-Tab Feasibility & Variance')
                        ->icon('heroicon-o-chart-bar')
                        ->color('primary')
                        ->url(fn (Project $record): string => static::getUrl('feasibility', ['record' => $record])),
                    Tables\Actions\Action::make('load_cost_template')
                        ->label('Load 21-Section Cost Template')
                        ->icon('heroicon-o-calculator')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(function (Project $record): void {
                            ProjectFinancialCalculator::loadCostTemplateForProject($record);
                            Notification::make()
                                ->title('21-Section Cost Template Loaded')
                                ->success()
                                ->send();
                        }),

                    Tables\Actions\Action::make('export_excel')
                        ->label('Export Feasibility Excel')
                        ->icon('heroicon-o-table-cells')
                        ->color('success')
                        ->action(function (Project $record) {
                            ProjectFinancialCalculator::calculateCumulativeAndPerPerch($record);
                            $export = new ProjectFeasibilityExport($record);
                            $filePath = $export->exportToTempFile();
                            $fileName = 'WinWin_Feasibility_' . str_replace(' ', '_', $record->code) . '.xlsx';

                            return response()->download($filePath, $fileName);
                        }),

                    Tables\Actions\Action::make('export_pdf')
                        ->label('Print Executive PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('danger')
                        ->action(function (Project $record) {
                            ProjectFinancialCalculator::calculateCumulativeAndPerPerch($record);

                            return ProjectPdfReportService::download($record);
                        }),

                    Tables\Actions\Action::make('recalculate')
                        ->label('Recalculate Financials')
                        ->icon('heroicon-o-arrow-path')
                        ->color('info')
                        ->action(function (Project $record): void {
                            ProjectFinancialCalculator::calculateCumulativeAndPerPerch($record);
                            Notification::make()
                                ->title('Project Financials Recalculated')
                                ->success()
                                ->send();
                        }),

                    Tables\Actions\Action::make('sign_off')
                        ->label('Advance Approval Stage')
                        ->icon('heroicon-o-check-badge')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(function (Project $record): void {
                            $user = auth()->user();
                            $userId = $user?->id;
                            $now = now();

                            if ($record->approval_stage === 'Draft') {
                                $record->approval_stage = 'Assistant Manager';
                                $record->assistant_manager_approved_at = $now;
                                $record->assistant_manager_user_id = $userId;
                                $record->status = 'Pending Approval';
                            } elseif ($record->approval_stage === 'Assistant Manager') {
                                $record->approval_stage = 'Manager Accounts';
                                $record->accounts_manager_approved_at = $now;
                                $record->accounts_manager_user_id = $userId;
                            } elseif ($record->approval_stage === 'Manager Accounts') {
                                $record->approval_stage = 'Branch Manager';
                                $record->branch_manager_approved_at = $now;
                                $record->branch_manager_user_id = $userId;
                            } elseif ($record->approval_stage === 'Branch Manager') {
                                $record->approval_stage = 'Director Approved';
                                $record->director_approved_at = $now;
                                $record->director_approved_by = $userId;
                                $record->status = 'Approved';
                            }

                            $record->save();

                            Notification::make()
                                ->title('Approval Stage Updated')
                                ->body('Project is now at: ' . $record->approval_stage)
                                ->success()
                                ->send();
                        }),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\RelationManagers\ApprovalsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'view' => Pages\ViewProject::route('/{record}'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
            'feasibility' => Pages\ProjectFeasibilityPage::route('/{record}/feasibility'),
        ];
    }

    /**
     * Resolve or create a LandOwner record from Repeater row fields and return pivot columns.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected static function resolveLandOwnerPivotData(array $data): array
    {
        $owner = null;
        if (! empty($data['land_owner_id'])) {
            $owner = LandOwner::find($data['land_owner_id']);
        }

        $attributes = [
            'name' => $data['name'] ?? ($owner?->name ?? 'Land Owner'),
            'nic' => $data['nic'] ?? $owner?->nic,
            'phone' => $data['phone'] ?? $owner?->phone,
            'address' => $data['address'] ?? $owner?->address,
        ];

        if ($owner) {
            $owner->update($attributes);
        } elseif (! empty($attributes['nic'])) {
            $owner = LandOwner::updateOrCreate(['nic' => $attributes['nic']], $attributes);
        } else {
            $owner = LandOwner::create($attributes);
        }

        return [
            'land_owner_id' => $owner->id,
            'ownership_share_pct' => (float) ($data['ownership_share_pct'] ?? 100),
        ];
    }

    /**
     * Helper to compute live extents in the form via LandExtentConverter.
     */
    protected static function recalculateExtents(Get $get, Set $set): void
    {
        $acs = (float) $get('extent_acres');
        $rds = (float) $get('extent_roods');
        $pcs = (float) $get('extent_perches');

        $set('acs', $acs);
        $set('rds', $rds);
        $set('pcs', $pcs);

        $totPerches = LandExtentConverter::toPerches($acs, $rds, $pcs);
        $set('total_perches', $totPerches);
        $set('total_acres', LandExtentConverter::toAcres($totPerches));

        $reservations = $get('reservations') ?? [];
        $resSum = 0.0;
        foreach ($reservations as $res) {
            $resSum += (float) ($res['extent_pcs'] ?? 0);
        }
        $set('total_reservations_perches', $resSum);
        $set('saleable_perches', max(0, round($totPerches - $resSum, 4)));

        $purchasePrice = (float) ($get('total_land_price') ?: $get('total_purchase_price'));
        if ($totPerches > 0 && $purchasePrice > 0) {
            $perPc = round($purchasePrice / $totPerches, 2);
            $set('perch_cost_price', $perPc);
            $set('negotiated_price_per_perch', $perPc);
        }
    }
}
