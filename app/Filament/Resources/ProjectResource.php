<?php

namespace App\Filament\Resources;

use App\Exports\ProjectFeasibilityExport;
use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use App\Models\ProjectCostCategory;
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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationGroup = 'Land Development ERP';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Project Management ERP')
                    ->tabs([
                        // TAB 1: General & Ownership
                        Forms\Components\Tabs\Tab::make('1. General & Ownership')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Section::make('Project Identification')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('name')
                                            ->label('Project Name')
                                            ->required()
                                            ->placeholder('e.g., FT Cabana Mailapitiya')
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                                                if (empty($get('code')) && !empty($state)) {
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
                                        Forms\Components\TextInput::make('location')
                                            ->label('Location / Town')
                                            ->placeholder('e.g., Hathbawa, Mailapitiya Kandy'),
                                        Forms\Components\DatePicker::make('date_of_purchase')
                                            ->label('Date of Purchase')
                                            ->default(now()),
                                        Forms\Components\DatePicker::make('selling_starts_on')
                                            ->label('Selling Starts On')
                                            ->default(now()->addMonths(3)),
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

                                Forms\Components\Section::make('Ownership & Source Details')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\Fieldset::make('Landowner Details')
                                            ->schema([
                                                Forms\Components\TextInput::make('landowner_name')
                                                    ->label('Owner Full Name')
                                                    ->placeholder('e.g., Mr Asitha Bandara Herath'),
                                                Forms\Components\TextInput::make('landowner_phone')
                                                    ->label('Contact Number')
                                                    ->tel()
                                                    ->placeholder('070 637 3040'),
                                                Forms\Components\TextInput::make('landowner_nic')
                                                    ->label('NIC / Registration No')
                                                    ->placeholder('e.g., 852410982V'),
                                                Forms\Components\Textarea::make('landowner_address')
                                                    ->label('Owner Address')
                                                    ->rows(2)
                                                    ->placeholder('e.g., Hathbawa, Mailapitiya Kandy'),
                                            ]),
                                        Forms\Components\Fieldset::make('Introducer / Source Details')
                                            ->schema([
                                                Forms\Components\TextInput::make('introducer_name')
                                                    ->label('Introducer Name')
                                                    ->placeholder('e.g., Tikiri Banda'),
                                                Forms\Components\TextInput::make('introducer_phone')
                                                    ->label('Contact Number')
                                                    ->tel()
                                                    ->placeholder('075 259 2199'),
                                                Forms\Components\TextInput::make('introducer_commission')
                                                    ->label('Agreed Commission (Rs.)')
                                                    ->numeric()
                                                    ->prefix('Rs.')
                                                    ->default(0),
                                                Forms\Components\Textarea::make('introducer_address')
                                                    ->label('Introducer Address')
                                                    ->rows(2)
                                                    ->placeholder('e.g., Gurudeniya, Kandy'),
                                            ]),
                                    ]),

                                Forms\Components\Section::make('Land Extent & Reservation System')
                                    ->description('Input Acres, Roods, and Perches. Total and saleable extents calculate automatically.')
                                    ->columns(4)
                                    ->schema([
                                        Forms\Components\TextInput::make('acs')
                                            ->label('Acres (Acs.)')
                                            ->numeric()
                                            ->default(0)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculateExtents($get, $set)),
                                        Forms\Components\TextInput::make('rds')
                                            ->label('Roods (Rds.)')
                                            ->numeric()
                                            ->default(0)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculateExtents($get, $set)),
                                        Forms\Components\TextInput::make('pcs')
                                            ->label('Perches (Pcs.)')
                                            ->numeric()
                                            ->default(0)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculateExtents($get, $set)),
                                        Forms\Components\TextInput::make('total_perches')
                                            ->label('Total Extent (Perches)')
                                            ->numeric()
                                            ->readOnly()
                                            ->suffix('Pcs')
                                            ->helperText('Formula: (Acs * 160) + (Rds * 40) + Pcs'),

                                        Forms\Components\TextInput::make('total_reservations_perches')
                                            ->label('Total Reservations (Pcs)')
                                            ->numeric()
                                            ->readOnly()
                                            ->suffix('Pcs'),
                                        Forms\Components\TextInput::make('saleable_perches')
                                            ->label('Saleable Extent (Pcs)')
                                            ->numeric()
                                            ->readOnly()
                                            ->suffix('Pcs')
                                            ->helperText('Total Perches - Reservations'),
                                        Forms\Components\TextInput::make('commercial_perches')
                                            ->label('Commercial Extent (Pcs)')
                                            ->numeric()
                                            ->default(0)
                                            ->suffix('Pcs'),
                                        Forms\Components\TextInput::make('residential_perches')
                                            ->label('Residential Extent (Pcs)')
                                            ->numeric()
                                            ->default(0)
                                            ->suffix('Pcs'),
                                    ]),

                                Forms\Components\Section::make('Reservations Schedule (Perches)')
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
                                            ->defaultItems(2)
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
                                                    ->placeholder('e.g., Coconut Trees, Jack Trees, Shed')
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

                        // TAB 2: Cost Estimation & BOQ
                        Forms\Components\Tabs\Tab::make('2. Cost Estimation & BOQ')
                            ->icon('heroicon-o-calculator')
                            ->schema([
                                Forms\Components\Section::make('Purchase Consideration & Land Base')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('total_purchase_price')
                                            ->label('Base Purchase Consideration (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->default(0)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (Get $get, Set $set, ?float $state) {
                                                $totPcs = (float) $get('total_perches');
                                                if ($totPcs > 0 && $state > 0) {
                                                    $set('negotiated_price_per_perch', round($state / $totPcs, 2));
                                                }
                                            }),
                                        Forms\Components\TextInput::make('negotiated_price_per_perch')
                                            ->label('Negotiated Price Per Perch (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->readOnly()
                                            ->helperText('Base Price / Total Perches'),
                                        Forms\Components\TextInput::make('cost_per_perch')
                                            ->label('Final Cost Per Perch (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->readOnly()
                                            ->helperText('Cumulative Total Cost / Saleable Perches'),
                                    ]),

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
                                                    ->placeholder('e.g., Earth Cutting, Boundary Stones')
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

                        // TAB 3: Development Milestones
                        Forms\Components\Tabs\Tab::make('3. Milestones & Timeline')
                            ->icon('heroicon-o-chart-bar')
                            ->schema([
                                Forms\Components\Section::make('Development Milestones Tracker')
                                    ->description('Percentage progress distribution across project months.')
                                    ->schema([
                                        Forms\Components\Repeater::make('developmentPlans')
                                            ->relationship('developmentPlans')
                                            ->columns(3)
                                            ->schema([
                                                Forms\Components\TextInput::make('item_title')
                                                    ->label('Milestone Work Item')
                                                    ->placeholder('e.g., Road Construction, Surveying')
                                                    ->required(),
                                                Forms\Components\Select::make('month_number')
                                                    ->label('Project Month')
                                                    ->options([
                                                        1 => 'Month 1',
                                                        2 => 'Month 2',
                                                        3 => 'Month 3',
                                                        4 => 'Month 4',
                                                        5 => 'Month 5',
                                                        6 => 'Month 6',
                                                        7 => 'Month 7',
                                                        8 => 'Month 8',
                                                        9 => 'Month 9',
                                                        10 => 'Month 10',
                                                        11 => 'Month 11',
                                                        12 => 'Month 12',
                                                    ])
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

                        // TAB 4: Sales Pricing & Lots
                        Forms\Components\Tabs\Tab::make('4. Sales & Lot Allocation')
                            ->icon('heroicon-o-squares-2x2')
                            ->schema([
                                Forms\Components\Section::make('Sales & Revenue Overview')
                                    ->columns(4)
                                    ->schema([
                                        Forms\Components\TextInput::make('total_projected_sales')
                                            ->label('Total Projected Sales (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->readOnly(),
                                        Forms\Components\TextInput::make('avg_selling_price_per_perch')
                                            ->label('Avg Selling Price / Perch')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->live(onBlur: true),
                                        Forms\Components\TextInput::make('projected_profit')
                                            ->label('Projected Net Profit (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->readOnly(),
                                        Forms\Components\TextInput::make('avg_profit_per_perch')
                                            ->label('Avg Profit / Perch')
                                            ->numeric()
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
                                                    ->placeholder('Lot 01')
                                                    ->required(),
                                                Forms\Components\TextInput::make('extent_pcs')
                                                    ->label('Extent (Pcs)')
                                                    ->numeric()
                                                    ->required()
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(function (Get $get, Set $set, ?float $state) {
                                                        $perchPrice = (float) $get('price_per_perch');
                                                        if ($state > 0 && $perchPrice > 0) {
                                                            $set('total_price', round($state * $perchPrice, 2));
                                                        }
                                                    }),
                                                Forms\Components\TextInput::make('price_per_perch')
                                                    ->label('Price / Perch (Rs.)')
                                                    ->numeric()
                                                    ->prefix('Rs.')
                                                    ->required()
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(function (Get $get, Set $set, ?float $state) {
                                                        $extent = (float) $get('extent_pcs');
                                                        if ($state > 0 && $extent > 0) {
                                                            $set('total_price', round($state * $extent, 2));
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

                        // TAB 5: Financial Feasibility
                        Forms\Components\Tabs\Tab::make('5. Feasibility & EP Amortization')
                            ->icon('heroicon-o-presentation-chart-line')
                            ->schema([
                                Forms\Components\Section::make('Return on Investment (ROI) Metrics')
                                    ->columns(4)
                                    ->schema([
                                        Forms\Components\TextInput::make('roi_on_cost')
                                            ->label('Overall ROI on Cost')
                                            ->numeric()
                                            ->suffix('%')
                                            ->readOnly(),
                                        Forms\Components\TextInput::make('roi_on_sales')
                                            ->label('Overall ROI on Sales')
                                            ->numeric()
                                            ->suffix('%')
                                            ->readOnly(),
                                        Forms\Components\TextInput::make('monthly_roi_on_cost')
                                            ->label('Monthly ROI on Cost')
                                            ->numeric()
                                            ->suffix('%')
                                            ->readOnly(),
                                        Forms\Components\TextInput::make('monthly_roi_on_sales')
                                            ->label('Monthly ROI on Sales')
                                            ->numeric()
                                            ->suffix('%')
                                            ->readOnly(),
                                    ]),

                                Forms\Components\Section::make('Sales Method Mix & Easy Payment Financing')
                                    ->description('Financial projections and 5-Year EP amortization schedule.')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\Placeholder::make('feasibility_notice')
                                            ->label('Automated Feasibility Engine')
                                            ->content('The system calculates Outright Sales, Bank Loan, and Easy Payment cash flows, principal recovery, and financing interest across Year 1 to 5 dynamically.')
                                            ->columnSpan(3),
                                    ]),
                            ]),

                        // TAB 6: Deeds & Survey Media
                        Forms\Components\Tabs\Tab::make('6. Deeds & Media')
                            ->icon('heroicon-o-folder-open')
                            ->schema([
                                Forms\Components\Section::make('Project Media & Legal Documents')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\SpatieMediaLibraryFileUpload::make('deeds')
                                            ->collection('deeds')
                                            ->label('Title Deeds & Legal Documents')
                                            ->multiple()
                                            ->acceptedFileTypes(['application/pdf', 'image/*']),
                                        Forms\Components\SpatieMediaLibraryFileUpload::make('survey_plans')
                                            ->collection('survey_plans')
                                            ->label('Blocking Out Plans & Boundary Surveys')
                                            ->multiple()
                                            ->acceptedFileTypes(['application/pdf', 'image/*']),
                                        Forms\Components\SpatieMediaLibraryFileUpload::make('photos')
                                            ->collection('photos')
                                            ->label('Site Photographs & Drone Shots')
                                            ->multiple()
                                            ->image(),
                                        Forms\Components\SpatieMediaLibraryFileUpload::make('lot_maps')
                                            ->collection('lot_maps')
                                            ->label('Subdivided Lot Layout Map')
                                            ->multiple()
                                            ->image(),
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
                    ->description(fn (Project $record) => $record->location . ' (' . $record->branch . ')'),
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

                    // Action: Export Excel Feasibility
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

                    // Action: Export Executive Summary PDF
                    Tables\Actions\Action::make('export_pdf')
                        ->label('Print Executive PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('danger')
                        ->action(function (Project $record) {
                            ProjectFinancialCalculator::calculateCumulativeAndPerPerch($record);
                            return ProjectPdfReportService::download($record);
                        }),

                    // Action: Recalculate Financials
                    Tables\Actions\Action::make('recalculate')
                        ->label('Recalculate Financials')
                        ->icon('heroicon-o-arrow-path')
                        ->color('info')
                        ->action(function (Project $record) {
                            ProjectFinancialCalculator::calculateCumulativeAndPerPerch($record);
                            Notification::make()
                                ->title('Project Financials Recalculated')
                                ->success()
                                ->send();
                        }),

                    // Action: Sign-off Workflow
                    Tables\Actions\Action::make('sign_off')
                        ->label('Advance Approval Stage')
                        ->icon('heroicon-o-check-badge')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(function (Project $record) {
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'view' => Pages\ViewProject::route('/{record}'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }

    /**
     * Helper to compute live extents in the form.
     */
    protected static function recalculateExtents(Get $get, Set $set): void
    {
        $acs = (float) $get('acs');
        $rds = (float) $get('rds');
        $pcs = (float) $get('pcs');
        $totPerches = LandExtentConverter::toPerches($acs, $rds, $pcs);
        $set('total_perches', $totPerches);

        // Sum reservations
        $reservations = $get('reservations') ?? [];
        $resSum = 0.0;
        foreach ($reservations as $res) {
            $resSum += (float) ($res['extent_pcs'] ?? 0);
        }
        $set('total_reservations_perches', $resSum);
        $set('saleable_perches', max(0, round($totPerches - $resSum, 4)));

        $purchasePrice = (float) $get('total_purchase_price');
        if ($totPerches > 0 && $purchasePrice > 0) {
            $set('negotiated_price_per_perch', round($purchasePrice / $totPerches, 2));
        }
    }
}
