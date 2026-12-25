<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BrokerageLeadResource\Pages;
use App\Models\BrokerageLead;
use App\Models\Customer;
use App\Rules\ValidSriLankanId;
use App\Support\SriLankanIdentity;
use App\Support\SriLankanPhone;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class BrokerageLeadResource extends Resource
{
    protected static ?string $model = BrokerageLead::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Other Services';

    protected static ?string $navigationLabel = 'Brokerage Leads';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'customer_name';

    /**
     * @return list<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['customer_name', 'customer_phone', 'customer_email', 'preferred_district', 'property.title'];
    }

    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->with(['property']);
    }

    public static function getGlobalSearchResultTitle(Model $record): string
    {
        /** @var BrokerageLead $record */
        return (string) $record->customer_name;
    }

    /**
     * @return array<string, string>
     */
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var BrokerageLead $record */
        return array_filter([
            'Phone' => $record->customer_phone,
            'Stage' => $record->stage,
            'Property' => $record->property?->title,
            'District' => $record->preferred_district,
        ]);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Client / Buyer Lead Details')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('customer_name')
                            ->label('Client Full Name')
                            ->required()
                            ->placeholder('e.g., Dr. Samantha Wickramasinghe'),
                        Forms\Components\TextInput::make('customer_phone')
                            ->label('Phone Number')
                            ->tel()
                            ->required()
                            ->placeholder('077 123 4567'),
                        Forms\Components\TextInput::make('customer_email')
                            ->label('Email Address')
                            ->email(),

                        Forms\Components\Select::make('property_id')
                            ->label('Interested Property Listing')
                            ->relationship('property', 'title')
                            ->searchable()
                            ->preload()
                            ->columnSpan(2),
                        Forms\Components\Select::make('assigned_to_user_id')
                            ->label('Assigned Sales Executive')
                            ->relationship('assignedTo', 'name')
                            ->searchable()
                            ->preload(),

                        Forms\Components\TextInput::make('budget_min')
                            ->label('Min Budget (Rs.)')
                            ->numeric()
                            ->prefix('Rs.'),
                        Forms\Components\TextInput::make('budget_max')
                            ->label('Max Budget (Rs.)')
                            ->numeric()
                            ->prefix('Rs.'),
                        Forms\Components\Select::make('stage')
                            ->label('Lead Pipeline Stage')
                            ->options([
                                'New' => 'New Lead',
                                'Inspection Scheduled' => 'Inspection Scheduled',
                                'Negotiation' => 'Under Negotiation',
                                'Closed - Deal Won' => 'Closed - Deal Won',
                                'Lost' => 'Lost / Disqualified',
                            ])
                            ->default('New')
                            ->required(),

                        Forms\Components\Select::make('preferred_district')
                            ->label('Preferred District')
                            ->options([
                                'Kegalle' => 'Kegalle',
                                'Kandy' => 'Kandy',
                                'Kurunegala' => 'Kurunegala',
                                'Colombo' => 'Colombo',
                            ]),
                        Forms\Components\Select::make('preferred_property_type')
                            ->label('Preferred Property Type')
                            ->options([
                                'Bare Land' => 'Bare Land',
                                'Residential House' => 'Residential House',
                                'Commercial Property' => 'Commercial Property',
                                'Agricultural / Plantation Land' => 'Agricultural / Plantation Land',
                            ]),
                        Forms\Components\DatePicker::make('inquiry_date')
                            ->label('Inquiry Date')
                            ->default(now()),

                        Forms\Components\Textarea::make('notes')
                            ->label('Requirements & Client Notes')
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Client looking for commercial land with frontage for warehouse / resort development...'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Client Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (BrokerageLead $record): ?string => $record->customer_email ?: null),
                Tables\Columns\TextColumn::make('customer_phone')
                    ->label('Phone')
                    ->searchable()
                    ->copyable()
                    ->description(fn (BrokerageLead $record) => SriLankanPhone::quickActionLinksHtml($record->customer_phone)),
                Tables\Columns\TextColumn::make('property.title')
                    ->label('Property Interested')
                    ->searchable()
                    ->limit(35)
                    ->default('General Buyer Inquiry'),
                Tables\Columns\TextColumn::make('budget_max')
                    ->label('Budget Max')
                    ->money('LKR')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('stage')
                    ->label('Stage')
                    ->colors([
                        'secondary' => 'New',
                        'warning' => 'Inspection Scheduled',
                        'info' => 'Negotiation',
                        'success' => 'Closed - Deal Won',
                        'danger' => 'Lost',
                    ]),
                Tables\Columns\TextColumn::make('assignedTo.name')
                    ->label('Assigned Agent')
                    ->default('Unassigned')
                    ->sortable(),
                Tables\Columns\TextColumn::make('inquiry_date')
                    ->label('Inquiry Date')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('customer.customer_code')
                    ->label('CRM Customer')
                    ->badge()
                    ->color('info')
                    ->default('Not Converted')
                    ->copyable(fn (BrokerageLead $record): bool => filled($record->customer?->customer_code))
                    ->toggleable(),
            ])
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->filters([
                Tables\Filters\SelectFilter::make('stage'),
                Tables\Filters\SelectFilter::make('assigned_to_user_id')
                    ->label('Assigned Agent')
                    ->relationship('assignedTo', 'name'),
            ])
            ->emptyStateHeading('No buyer leads yet')
            ->emptyStateDescription('Website inquiries and walk-in buyer leads appear here. Convert qualified leads to Customers and schedule site visits.')
            ->actions([
                Tables\Actions\Action::make('convert_to_customer')
                    ->label('Convert to Customer')
                    ->icon('heroicon-o-user-plus')
                    ->color('success')
                    ->visible(fn (BrokerageLead $record): bool => $record->customer_id === null)
                    ->form(fn (BrokerageLead $record): array => static::getConvertToCustomerForm($record))
                    ->action(fn (BrokerageLead $record, array $data) => static::convertLeadToCustomer($record, $data)),
                Tables\Actions\Action::make('start_new_sale')
                    ->label('New Sale')
                    ->icon('heroicon-o-plus-circle')
                    ->color('primary')
                    ->visible(fn (BrokerageLead $record): bool => $record->customer_id !== null && ProjectReservationResource::canCreate())
                    ->url(fn (BrokerageLead $record): string => ProjectReservationResource::getUrl('create', ['customer_id' => $record->customer_id])),
                Tables\Actions\Action::make('schedule_visit')
                    ->label('Site Visit')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->visible(fn (BrokerageLead $record): bool => ! in_array($record->stage, ['Closed - Deal Won', 'Lost'], true) && BrokerageInspectionResource::canCreate())
                    ->url(fn (BrokerageLead $record): string => BrokerageInspectionResource::getUrl('create', array_filter([
                        'lead_id' => $record->id,
                        'property_id' => $record->property_id,
                    ]))),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * Build the modal form used when converting a brokerage lead into a CRM customer.
     */
    public static function getConvertToCustomerForm(BrokerageLead $record): array
    {
        return [
            Forms\Components\TextInput::make('full_name')
                ->label('Full Name')
                ->required()
                ->default($record->customer_name)
                ->maxLength(255),
            Forms\Components\TextInput::make('nic_or_passport')
                ->label('NIC / Passport Number')
                ->placeholder('200012345678 or 851234567V')
                ->required()
                ->rule(new ValidSriLankanId(ValidSriLankanId::MODE_NIC_OR_PASSPORT))
                ->dehydrateStateUsing(fn (?string $state): ?string => SriLankanIdentity::normalizeId($state))
                ->maxLength(40),
            Forms\Components\TextInput::make('phone_primary')
                ->label('Primary Phone')
                ->required()
                ->default($record->customer_phone)
                ->maxLength(40),
            Forms\Components\TextInput::make('email')
                ->label('Email')
                ->email()
                ->default($record->customer_email)
                ->maxLength(255),
            Forms\Components\Textarea::make('permanent_address')
                ->label('Permanent Address')
                ->rows(2)
                ->required()
                ->default('Address pending KYC update'),
        ];
    }

    /**
     * Create or match an existing CRM Customer and link it to the given brokerage lead.
     */
    public static function convertLeadToCustomer(BrokerageLead $record, array $data): Customer
    {
        $customer = Customer::query()
            ->where('nic_or_passport', $data['nic_or_passport'])
            ->orWhere('phone_primary', $data['phone_primary'])
            ->first();

        if (! $customer) {
            $customer = Customer::create([
                'full_name' => $data['full_name'],
                'nic_or_passport' => $data['nic_or_passport'],
                'phone_primary' => $data['phone_primary'],
                'email' => $data['email'] ?? null,
                'permanent_address' => $data['permanent_address'],
                'lead_source' => 'Website',
                'status' => 'Prospect',
                'assigned_officer_id' => $record->assigned_to_user_id,
            ]);
        }

        $record->customer_id = $customer->id;
        if ($record->stage === 'New') {
            $record->stage = 'Inspection Scheduled';
        }
        $record->save();

        Notification::make()
            ->title('Lead converted to CRM Customer')
            ->body("Linked to {$customer->customer_code} ({$customer->full_name}).")
            ->success()
            ->send();

        return $customer;
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBrokerageLeads::route('/'),
            'create' => Pages\CreateBrokerageLead::route('/create'),
            'edit' => Pages\EditBrokerageLead::route('/{record}/edit'),
        ];
    }
}
