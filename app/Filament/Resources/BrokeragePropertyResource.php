<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BrokeragePropertyResource\Pages;
use App\Filament\Support\TabValidationBadge;
use App\Models\BrokerageProperty;
use App\Services\LandExtentConverter;
use App\Services\SystemSettingsService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BrokeragePropertyResource extends Resource
{
    protected static ?string $model = BrokerageProperty::class;

    protected static ?string $navigationIcon = 'heroicon-o-home-modern';

    protected static ?string $navigationGroup = 'Other Services';

    protected static ?string $navigationLabel = 'Brokerage Properties';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    /**
     * @return list<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['title', 'city', 'district', 'property_type', 'survey_plan_number', 'address'];
    }

    public static function getGlobalSearchResultTitle(Model $record): string
    {
        /** @var BrokerageProperty $record */
        return (string) $record->title;
    }

    /**
     * @return array<string, string>
     */
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var BrokerageProperty $record */
        return array_filter([
            'Location' => trim("{$record->city}, {$record->district}", ', '),
            'Type' => $record->property_type,
            'Price' => $record->asking_price ? 'Rs. ' . number_format((float) $record->asking_price, 0) : null,
            'Status' => $record->status,
        ]);
    }

    public static function getGlobalSearchResultUrl(Model $record): string
    {
        return static::getUrl('view', ['record' => $record]);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Property Listing')
                    ->tabs([
                        // TAB 1: Overview & Location
                        Forms\Components\Tabs\Tab::make('1. Overview & Location')
                            ->icon('heroicon-o-map-pin')
                            ->badge(TabValidationBadge::forTab())
                            ->badgeColor('danger')
                            ->schema([
                                Forms\Components\Section::make('General Information')
                                    ->description('Internal brokerage ERP record. Creating a Brokerage Property does NOT automatically create a public Artwork & Property Ad.')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('title')
                                            ->label('Listing Title')
                                            ->placeholder('e.g., Scenic 80 Perch Commercial Plot facing Kandy-Colombo Main Road')
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state) . '-' . rand(100, 999)))
                                            ->columnSpan(2),
                                        Forms\Components\TextInput::make('slug')
                                            ->label('URL Slug')
                                            ->required()
                                            ->unique(ignoreRecord: true),
                                        Forms\Components\Select::make('property_type')
                                            ->label('Property Type')
                                            ->options([
                                                'Bare Land' => 'Bare Land',
                                                'Residential House' => 'Residential House',
                                                'Commercial Property' => 'Commercial Property',
                                                'Agricultural / Plantation Land' => 'Agricultural / Plantation Land',
                                                'Cabana / Leisure Land' => 'Cabana / Leisure Land',
                                            ])
                                            ->default('Bare Land')
                                            ->required(),
                                        Forms\Components\Select::make('province')
                                            ->label('Province')
                                            ->options([
                                                'Sabaragamuwa' => 'Sabaragamuwa Province',
                                                'Central' => 'Central Province',
                                                'Western' => 'Western Province',
                                                'North Western' => 'North Western Province',
                                            ])
                                            ->default('Sabaragamuwa')
                                            ->required(),
                                        Forms\Components\Select::make('district')
                                            ->label('District')
                                            ->options([
                                                'Kegalle' => 'Kegalle',
                                                'Kandy' => 'Kandy',
                                                'Kurunegala' => 'Kurunegala',
                                                'Matale' => 'Matale',
                                                'Colombo' => 'Colombo',
                                                'Gampaha' => 'Gampaha',
                                            ])
                                            ->default('Kegalle')
                                            ->required(),
                                        Forms\Components\TextInput::make('city')
                                            ->label('City / Town')
                                            ->placeholder('e.g., Kegalle Town, Mawanella, Hettimulla')
                                            ->required(),
                                        Forms\Components\Textarea::make('address')
                                            ->label('Exact Address / Land Directions')
                                            ->rows(2)
                                            ->columnSpan(2),
                                        Forms\Components\TextInput::make('google_maps_pin')
                                            ->label('Google Maps URL / Location Pin')
                                            ->placeholder('https://maps.app.goo.gl/...'),
                                    ]),
                            ]),

                        // TAB 2: Land Extent & Pricing
                        Forms\Components\Tabs\Tab::make('2. Extent & Pricing')
                            ->icon('heroicon-o-currency-dollar')
                            ->badge(TabValidationBadge::forTab())
                            ->badgeColor('danger')
                            ->schema([
                                Forms\Components\Section::make('Land Extent Measurements')
                                    ->columns(4)
                                    ->schema([
                                        Forms\Components\TextInput::make('extent_acres')
                                            ->label('Acres (Acs.)')
                                            ->numeric()
                                            ->default(0)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculateExtent($get, $set)),
                                        Forms\Components\TextInput::make('extent_roods')
                                            ->label('Roods (Rds.)')
                                            ->numeric()
                                            ->default(0)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculateExtent($get, $set)),
                                        Forms\Components\TextInput::make('extent_perches')
                                            ->label('Perches (Pcs.)')
                                            ->numeric()
                                            ->default(0)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculateExtent($get, $set)),
                                        Forms\Components\TextInput::make('total_extent_perches')
                                            ->label('Total Perches')
                                            ->numeric()
                                            ->suffix('Pcs')
                                            ->readOnly()
                                            ->helperText('(Acs * 160) + (Rds * 40) + Pcs'),
                                    ]),

                                Forms\Components\Section::make('Selling Price & Valuation')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\Select::make('price_type')
                                            ->label('Pricing Structure')
                                            ->options([
                                                'Total Price' => 'Total Price Fixed',
                                                'Per Perch' => 'Price Per Perch Basis',
                                            ])
                                            ->default('Total Price')
                                            ->required()
                                            ->live(),
                                        Forms\Components\TextInput::make('asking_price')
                                            ->label('Asking Selling Price (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (Get $get, Set $set, ?float $state) {
                                                $tot = (float) $get('total_extent_perches');
                                                if ($tot > 0 && $state > 0 && $get('price_type') === 'Total Price') {
                                                    $set('price_per_perch', round($state / $tot, 2));
                                                }
                                            }),
                                        Forms\Components\TextInput::make('price_per_perch')
                                            ->label('Price Per Perch (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (Get $get, Set $set, ?float $state) {
                                                $tot = (float) $get('total_extent_perches');
                                                if ($tot > 0 && $state > 0 && $get('price_type') === 'Per Perch') {
                                                    $set('asking_price', round($state * $tot, 2));
                                                }
                                            }),
                                    ]),
                            ]),

                        // TAB 3: Legal & Survey Deeds
                        Forms\Components\Tabs\Tab::make('3. Deeds & Survey')
                            ->icon('heroicon-o-shield-check')
                            ->badge(TabValidationBadge::forTab())
                            ->badgeColor('danger')
                            ->schema([
                                Forms\Components\Section::make('Deed & Title Verification')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\Select::make('deed_type')
                                            ->label('Deed Title Classification')
                                            ->options([
                                                'Sinnakkara' => 'Sinnakkara (Freehold Clear Deed)',
                                                'Bim Saviya Class 1' => 'Bim Saviya Class 1 (Title Certificate)',
                                                'Bim Saviya Class 2' => 'Bim Saviya Class 2',
                                                'Special Grant' => 'Special Grant / Swarnabhoomi',
                                                'Other' => 'Other Title',
                                            ])
                                            ->default('Sinnakkara')
                                            ->required(),
                                        Forms\Components\TextInput::make('survey_plan_number')
                                            ->label('Survey Plan Number')
                                            ->placeholder('e.g., Plan No 4218 / 2024'),
                                        Forms\Components\DatePicker::make('survey_date')
                                            ->label('Survey Plan Date'),
                                        Forms\Components\TextInput::make('surveyor_name')
                                            ->label('Licensed Surveyor Name')
                                            ->placeholder('e.g., K.M. Bandara (Lic. Surveyor)'),
                                    ]),
                            ]),

                        // TAB 4: Marketing Media
                        Forms\Components\Tabs\Tab::make('4. Media & Marketing')
                            ->icon('heroicon-o-photo')
                            ->badge(TabValidationBadge::forTab())
                            ->badgeColor('danger')
                            ->schema([
                                Forms\Components\Section::make('Public Description & Features')
                                    ->schema([
                                        Forms\Components\Textarea::make('description')
                                            ->label('Property Highlights & Marketing Copy')
                                            ->rows(4)
                                            ->placeholder('Describe proximity to towns, water/electricity access, scenery, suitable developments...'),
                                        Forms\Components\TagsInput::make('features')
                                            ->label('Property Features & Tags')
                                            ->placeholder('Add feature: Main Road Facing, Water Line, Electricity 3-Phase, Carpet Road, Mountain View')
                                            ->suggestions([
                                                'Main Road Facing',
                                                '3-Phase Electricity',
                                                'Pipe-borne Water',
                                                'Well Water',
                                                'Clear Sinnakkara Deed',
                                                'Carpet Road Access',
                                                'Mountain View',
                                                'Commercial Approved',
                                                'Boundary Wall / Parapet',
                                            ]),
                                        Forms\Components\TextInput::make('video_url')
                                            ->label('YouTube / Video Walkthrough URL')
                                            ->placeholder('https://www.youtube.com/watch?v=...'),
                                        Forms\Components\Toggle::make('is_featured')
                                            ->label('Feature on Win Win Solutions Homepage')
                                            ->default(false),
                                    ]),

                                Forms\Components\Section::make('Photo & Plan Gallery')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\SpatieMediaLibraryFileUpload::make('property_photos')
                                            ->collection('property_photos')
                                            ->label('Property Photos')
                                            ->multiple()
                                            ->image(),
                                        Forms\Components\SpatieMediaLibraryFileUpload::make('survey_plans')
                                            ->collection('survey_plans')
                                            ->label('Survey Plans & Diagrams')
                                            ->multiple(),
                                    ]),
                            ]),

                        // TAB 5: Confidential Owner & Agreement
                        Forms\Components\Tabs\Tab::make('5. Confidential Owner Record')
                            ->icon('heroicon-o-lock-closed')
                            ->badge(TabValidationBadge::forTab())
                            ->badgeColor('danger')
                            ->schema([
                                Forms\Components\Section::make('Confidential Seller Details & Brokering Agreement')
                                    ->description('This section is strictly restricted to Directors and Branch Managers.')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('seller_name')
                                            ->label('Seller / Owner Full Name')
                                            ->placeholder('Confidential Seller Name'),
                                        Forms\Components\TextInput::make('seller_phone')
                                            ->label('Seller Contact No')
                                            ->tel()
                                            ->placeholder('071 XXXXXXX'),
                                        Forms\Components\TextInput::make('seller_nic')
                                            ->label('Seller NIC'),
                                        Forms\Components\Textarea::make('seller_address')
                                            ->label('Seller Residential Address')
                                            ->columnSpan(2),
                                        Forms\Components\Select::make('assigned_agent_id')
                                            ->label('Assigned Brokering Agent')
                                            ->relationship('assignedAgent', 'name')
                                            ->searchable()
                                            ->preload(),
                                        Forms\Components\TextInput::make('expected_net_price')
                                            ->label('Seller Expected Net Price (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->helperText('Owner minimum take-home amount'),
                                        Forms\Components\TextInput::make('agreed_commission_pct')
                                            ->label('WinWin Agreed Commission %')
                                            ->numeric()
                                            ->suffix('%')
                                            ->default(fn (): float => app(SystemSettingsService::class)->getFloat('default_brokerage_fee_pct', 3.0))
                                            ->helperText('Defaults from System Settings -> Brokerage & Commissions'),
                                        Forms\Components\TextInput::make('agreed_commission_fixed')
                                            ->label('Fixed Commission Agreement (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->default(0),
                                        Forms\Components\Select::make('status')
                                            ->label('Listing Operational Status')
                                            ->options([
                                                'Draft' => 'Draft',
                                                'Published' => 'Published (Active)',
                                                'Inspection Scheduled' => 'Inspection Scheduled',
                                                'Under Negotiation' => 'Under Negotiation',
                                                'Deed Signed' => 'Deed Transfer Signed',
                                                'Sold' => 'Sold / Closed',
                                                'Withdrawn' => 'Withdrawn',
                                            ])
                                            ->default('Draft')
                                            ->required(),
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
                Tables\Columns\SpatieMediaLibraryImageColumn::make('property_photos')
                    ->collection('property_photos')
                    ->label('Photo')
                    ->circular()
                    ->defaultImageUrl('/images/logo.png'),
                Tables\Columns\TextColumn::make('title')
                    ->label('Listing')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (BrokerageProperty $record) => $record->city . ', ' . $record->district . ' (' . $record->property_type . ')'),
                Tables\Columns\TextColumn::make('total_extent_perches')
                    ->label('Extent')
                    ->numeric(2)
                    ->suffix(' Pcs')
                    ->sortable(),
                Tables\Columns\TextColumn::make('asking_price')
                    ->label('Asking Price')
                    ->money('LKR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('price_per_perch')
                    ->label('Price / Pc')
                    ->money('LKR')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('deed_type')
                    ->label('Deed')
                    ->colors([
                        'success' => fn ($state) => in_array($state, ['Sinnakkara', 'Bim Saviya Class 1']),
                        'warning' => 'Bim Saviya Class 2',
                        'secondary' => 'Special Grant',
                    ]),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'secondary' => 'Draft',
                        'success' => 'Published',
                        'warning' => fn ($state) => in_array($state, ['Inspection Scheduled', 'Under Negotiation']),
                        'primary' => fn ($state) => in_array($state, ['Deed Signed', 'Sold']),
                    ]),
                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean(),
            ])
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->filters([
                Tables\Filters\SelectFilter::make('property_type'),
                Tables\Filters\SelectFilter::make('district')
                    ->options([
                        'Kegalle' => 'Kegalle',
                        'Kandy' => 'Kandy',
                        'Kurunegala' => 'Kurunegala',
                        'Colombo' => 'Colombo',
                    ]),
                Tables\Filters\SelectFilter::make('status'),
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Featured Only'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListBrokerageProperties::route('/'),
            'create' => Pages\CreateBrokerageProperty::route('/create'),
            'view' => Pages\ViewBrokerageProperty::route('/{record}'),
            'edit' => Pages\EditBrokerageProperty::route('/{record}/edit'),
        ];
    }

    protected static function recalculateExtent(Get $get, Set $set): void
    {
        $acs = (float) $get('extent_acres');
        $rds = (float) $get('extent_roods');
        $pcs = (float) $get('extent_perches');
        $tot = LandExtentConverter::toPerches($acs, $rds, $pcs);
        $set('total_extent_perches', $tot);

        $asking = (float) $get('asking_price');
        $perPc = (float) $get('price_per_perch');
        if ($tot > 0) {
            if ($asking > 0 && empty($perPc)) {
                $set('price_per_perch', round($asking / $tot, 2));
            } elseif ($perPc > 0 && empty($asking)) {
                $set('asking_price', round($perPc * $tot, 2));
            }
        }
    }
}
