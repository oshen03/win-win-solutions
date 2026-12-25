<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Filament\Resources\CustomerResource\RelationManagers;
use App\Filament\Support\IdentityFieldAutofill;
use App\Models\Customer;
use App\Rules\ValidSriLankanId;
use App\Support\SriLankanIdentity;
use App\Support\SriLankanPhone;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    protected static ?string $slug = 'customers';

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Sell';

    protected static ?string $navigationLabel = 'Customers';

    protected static ?string $modelLabel = 'Customer';

    protected static ?string $pluralModelLabel = 'Customers';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'full_name';

    /**
     * @return list<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['customer_code', 'full_name', 'nic_or_passport', 'phone_primary', 'phone_secondary', 'email'];
    }

    public static function getGlobalSearchResultTitle(Model $record): string
    {
        /** @var Customer $record */
        return "{$record->full_name} ({$record->customer_code})";
    }

    /**
     * @return array<string, string>
     */
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var Customer $record */
        return array_filter([
            'NIC' => $record->nic_or_passport,
            'Phone' => $record->phone_primary,
            'Status' => str_replace('_', ' ', (string) $record->status),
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
                Forms\Components\Section::make('Essential Customer Details')
                    ->description('Only the core details are needed to register a customer and start a sale.')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Select::make('title')
                            ->label('Title')
                            ->options(Customer::TITLES)
                            ->placeholder('Select title')
                            ->required(),
                        Forms\Components\TextInput::make('full_name')
                            ->label('Full Name')
                            ->placeholder('e.g. Oshen Sathsara Hettiwana')
                            ->required()
                            ->columnSpan(2)
                            ->extraAlpineAttributes(IdentityFieldAutofill::nameWithInitialsAlpine())
                            ->live(onBlur: true)
                            ->afterStateUpdated(IdentityFieldAutofill::nameWithInitials()),
                        Forms\Components\TextInput::make('name_with_initials')
                            ->label('Name with Initials')
                            ->placeholder('e.g. O. S. Hettiwana')
                            ->helperText('Auto-filled from the full name (last name = surname).'),
                        Forms\Components\Select::make('id_type')
                            ->label('ID Type')
                            ->options([
                                'nic' => 'Sri Lankan NIC',
                                'passport' => 'Passport',
                            ])
                            ->default('nic')
                            ->dehydrated(false)
                            ->live()
                            ->afterStateHydrated(function (Forms\Components\Select $component, ?Customer $record): void {
                                $component->state(SriLankanIdentity::detectIdType($record?->nic_or_passport));
                            }),
                        Forms\Components\TextInput::make('nic_or_passport')
                            ->label(fn (Get $get): string => $get('id_type') === 'passport' ? 'Passport Number' : 'NIC / Passport No')
                            ->placeholder(fn (Get $get): string => $get('id_type') === 'passport' ? 'e.g. N1234567' : '200012345678 or 851234567V')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->rule(fn (Get $get): ValidSriLankanId => new ValidSriLankanId(
                                $get('id_type') === 'passport' ? ValidSriLankanId::MODE_PASSPORT : ValidSriLankanId::MODE_NIC
                            ))
                            ->dehydrateStateUsing(fn (?string $state): ?string => SriLankanIdentity::normalizeId($state))
                            ->extraAlpineAttributes(IdentityFieldAutofill::nicAutofillAlpine(idTypePath: 'data.id_type'))
                            ->live(onBlur: true)
                            ->afterStateUpdated(IdentityFieldAutofill::fromNic(idTypeField: 'id_type'))
                            ->helperText(fn (?string $state, Get $get): ?string => IdentityFieldAutofill::nicHelperText($state, $get('id_type'))),
                        Forms\Components\DatePicker::make('date_of_birth')
                            ->label('Date of Birth')
                            ->maxDate(fn () => now())
                            ->beforeOrEqual('today')
                            ->validationMessages([
                                'before_or_equal' => 'Date of birth cannot be in the future.',
                            ]),
                        Forms\Components\Select::make('gender')
                            ->label('Gender')
                            ->options(Customer::GENDERS)
                            ->placeholder('Select gender'),
                        Forms\Components\TextInput::make('phone_primary')
                            ->label('Primary Phone')
                            ->placeholder('077 123 4567')
                            ->tel()
                            ->required(),
                        Forms\Components\TextInput::make('email')
                            ->label('Email Address')
                            ->placeholder('customer@example.com')
                            ->email(),
                        Forms\Components\Textarea::make('permanent_address')
                            ->label('Permanent Address')
                            ->placeholder('No. 42, Highlevel Road, Maharagama')
                            ->required()
                            ->rows(2)
                            ->columnSpan(2),
                        Forms\Components\TextInput::make('customer_code')
                            ->label('Customer Code')
                            ->default(fn () => Customer::generateNextCode())
                            ->required()
                            ->unique(ignoreRecord: true),
                    ]),

                Forms\Components\Section::make('More Details (Employment, Co-Buyer, KYC & Notes)')
                    ->description('Optional profile, joint buyer, KYC documents, and CRM classification.')
                    ->collapsed()
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('tin_number')
                                    ->label('TIN Number'),
                                Forms\Components\TextInput::make('phone_secondary')
                                    ->label('Secondary Phone')
                                    ->placeholder('071 234 5678')
                                    ->tel(),
                                Forms\Components\TextInput::make('phone_whatsapp')
                                    ->label('WhatsApp Number')
                                    ->placeholder('077 123 4567')
                                    ->tel(),
                                Forms\Components\Select::make('district_id')
                                    ->label('District')
                                    ->relationship('district', 'name')
                                    ->searchable()
                                    ->preload(),
                                Forms\Components\TextInput::make('city')
                                    ->label('City / Town'),
                                Forms\Components\Textarea::make('correspondence_address')
                                    ->label('Correspondence Address')
                                    ->rows(2)
                                    ->columnSpan(2),
                            ]),

                        Forms\Components\Fieldset::make('Employment & Joint Buyer')
                            ->columns(3)
                            ->schema([
                                Forms\Components\TextInput::make('occupation')
                                    ->label('Occupation / Profession'),
                                Forms\Components\TextInput::make('employer_name')
                                    ->label('Employer / Business Name'),
                                Forms\Components\TextInput::make('monthly_income')
                                    ->label('Monthly Income (LKR)')
                                    ->numeric()
                                    ->prefix('Rs.'),
                                Forms\Components\TextInput::make('co_buyer_name')
                                    ->label('Co-Buyer / Nominee Name')
                                    ->placeholder('e.g. K. A. Perera'),
                                Forms\Components\TextInput::make('co_buyer_nic')
                                    ->label('Co-Buyer NIC / Passport')
                                    ->placeholder('200012345678 or 851234567V')
                                    ->rule(new ValidSriLankanId(ValidSriLankanId::MODE_NIC_OR_PASSPORT))
                                    ->dehydrateStateUsing(fn (?string $state): ?string => SriLankanIdentity::normalizeId($state)),
                                Forms\Components\TextInput::make('co_buyer_phone')
                                    ->label('Co-Buyer Phone')
                                    ->placeholder('077 123 4567')
                                    ->tel(),
                                Forms\Components\Select::make('co_buyer_relationship')
                                    ->label('Co-Buyer Relationship')
                                    ->options(fn (?Customer $record, ?string $state): array => IdentityFieldAutofill::optionsWithLegacy(
                                        Customer::CO_BUYER_RELATIONSHIPS,
                                        $state ?? $record?->co_buyer_relationship,
                                    ))
                                    ->placeholder('Select relationship')
                                    ->searchable(),
                            ]),

                        Forms\Components\Fieldset::make('KYC Verification Vault')
                            ->columns(3)
                            ->schema([
                                Forms\Components\FileUpload::make('nic_front_path')
                                    ->label('NIC / Passport Front')
                                    ->disk('public')
                                    ->directory('customers/kyc')
                                    ->image()
                                    ->imagePreviewHeight('150')
                                    ->openable()
                                    ->downloadable(),
                                Forms\Components\FileUpload::make('nic_back_path')
                                    ->label('NIC Back')
                                    ->disk('public')
                                    ->directory('customers/kyc')
                                    ->image()
                                    ->imagePreviewHeight('150')
                                    ->openable()
                                    ->downloadable(),
                                Forms\Components\FileUpload::make('billing_proof_path')
                                    ->label('Address / Billing Proof')
                                    ->disk('public')
                                    ->directory('customers/kyc')
                                    ->acceptedFileTypes(['application/pdf', 'image/*'])
                                    ->openable()
                                    ->downloadable(),
                            ]),

                        Forms\Components\Fieldset::make('CRM & Notes')
                            ->columns(4)
                            ->schema([
                                Forms\Components\Select::make('customer_type')
                                    ->label('Customer Type')
                                    ->options(Customer::CUSTOMER_TYPES)
                                    ->default('Individual')
                                    ->required(),
                                Forms\Components\Select::make('lead_source')
                                    ->label('Lead Source')
                                    ->options(Customer::LEAD_SOURCES)
                                    ->default('Walk_In')
                                    ->required(),
                                Forms\Components\Select::make('status')
                                    ->label('Customer Status')
                                    ->options(Customer::STATUSES)
                                    ->default('Prospect')
                                    ->required(),
                                Forms\Components\Select::make('assigned_officer_id')
                                    ->label('Assigned Officer')
                                    ->relationship('assignedOfficer', 'name')
                                    ->searchable()
                                    ->preload(),
                                Forms\Components\Textarea::make('notes')
                                    ->label('Notes')
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Customer 360° Overview')
                    ->columns(5)
                    ->schema([
                        Infolists\Components\TextEntry::make('customer_code')
                            ->label('Customer Code')
                            ->badge()
                            ->color('primary')
                            ->copyable(),
                        Infolists\Components\TextEntry::make('total_purchases_summary')
                            ->label('Total Purchases')
                            ->state(function (Customer $record): string {
                                $count = $record->reservations()->whereNotIn('status', ['Cancelled', 'Resold'])->count();
                                $sum = (float) $record->reservations()->whereNotIn('status', ['Cancelled', 'Resold'])->sum('net_selling_price');

                                return "{$count} Lot(s) • Rs. " . number_format($sum, 2);
                            })
                            ->weight('bold'),
                        Infolists\Components\TextEntry::make('total_paid_summary')
                            ->label('Total Paid')
                            ->state(function (Customer $record): string {
                                $paid = $record->reservations()
                                    ->whereNotIn('status', ['Cancelled', 'Resold'])
                                    ->get()
                                    ->sum(fn ($r) => $r->total_paid_effective);

                                return 'Rs. ' . number_format((float) $paid, 2);
                            })
                            ->weight('bold')
                            ->color('success'),
                        Infolists\Components\TextEntry::make('outstanding_summary')
                            ->label('Outstanding Balance')
                            ->state(function (Customer $record): string {
                                $bal = $record->reservations()
                                    ->whereNotIn('status', ['Cancelled', 'Resold'])
                                    ->get()
                                    ->sum(fn ($r) => $r->balance_remaining);

                                return 'Rs. ' . number_format((float) $bal, 2);
                            })
                            ->weight('bold')
                            ->color('warning'),
                        Infolists\Components\TextEntry::make('kyc_status')
                            ->label('KYC Status')
                            ->badge()
                            ->state(fn (Customer $record): string => $record->has_kyc_documents ? 'Verified' : 'Pending KYC')
                            ->color(fn (Customer $record): string => $record->has_kyc_documents ? 'success' : 'warning'),
                    ]),

                Infolists\Components\Section::make('Customer Profile & Contact')
                    ->columns(4)
                    ->schema([
                        Infolists\Components\TextEntry::make('full_name')->label('Full Name')->weight('bold'),
                        Infolists\Components\TextEntry::make('nic_or_passport')->label('NIC / Passport')->copyable(),
                        Infolists\Components\TextEntry::make('phone_primary')->label('Primary Phone')->copyable(),
                        Infolists\Components\TextEntry::make('email')->label('Email')->placeholder('—'),
                        Infolists\Components\TextEntry::make('permanent_address')->label('Address')->columnSpan(2),
                        Infolists\Components\TextEntry::make('district.name')->label('District')->placeholder('—'),
                        Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->formatStateUsing(fn (?string $state): string => Customer::STATUSES[$state] ?? (string) $state),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer_code')
                    ->label('Code')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary')
                    ->copyable(),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Customer Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nic_or_passport')
                    ->label('NIC / Passport')
                    ->searchable()
                    ->copyable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('phone_primary')
                    ->label('Primary Phone')
                    ->searchable()
                    ->copyable()
                    ->description(fn (Customer $record) => SriLankanPhone::quickActionLinksHtml($record->phone_primary, $record->phone_whatsapp)),
                Tables\Columns\TextColumn::make('district.name')
                    ->label('District')
                    ->sortable()
                    ->placeholder('—'),
                Tables\Columns\BadgeColumn::make('customer_type')
                    ->label('Type')
                    ->formatStateUsing(fn (?string $state): string => Customer::CUSTOMER_TYPES[$state] ?? (string) $state),
                Tables\Columns\IconColumn::make('has_kyc_documents')
                    ->label('KYC')
                    ->boolean(),
                Tables\Columns\TextColumn::make('reservations_count')
                    ->counts('reservations')
                    ->label('Purchases'),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'info' => 'Prospect',
                        'success' => fn ($state) => in_array($state, ['Active_Buyer', 'Completed']),
                        'danger' => 'Blacklisted',
                    ]),
            ])
            ->defaultSort('id', 'desc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->recordUrl(fn (Customer $record): string => static::getUrl('view', ['record' => $record]))
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(Customer::STATUSES),
                Tables\Filters\SelectFilter::make('customer_type')->options(Customer::CUSTOMER_TYPES),
                Tables\Filters\SelectFilter::make('district_id')->label('District')->relationship('district', 'name'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('portal_access')
                    ->label('Portal Access')
                    ->icon('heroicon-o-shield-check')
                    ->color('info')
                    ->form(fn (Customer $record): array => [
                        Forms\Components\Toggle::make('portal_enabled')
                            ->label('Enable Customer Portal Access')
                            ->default((bool) $record->portal_enabled),
                        Forms\Components\TextInput::make('portal_password')
                            ->label('New / Temporary Password')
                            ->password()
                            ->revealable()
                            ->minLength(6)
                            ->helperText('Leave blank to keep existing password.'),
                    ])
                    ->action(function (Customer $record, array $data): void {
                        $updates = ['portal_enabled' => (bool) ($data['portal_enabled'] ?? false)];
                        if (! empty($data['portal_password'])) {
                            $updates['portal_password'] = Hash::make((string) $data['portal_password']);
                        }
                        $record->update($updates);
                        Notification::make()
                            ->title('Customer Portal Access Updated')
                            ->body($updates['portal_enabled'] ? "Portal login active for {$record->customer_code}." : "Portal disabled for {$record->customer_code}.")
                            ->success()
                            ->send();
                    }),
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
            RelationManagers\ReservationsRelationManager::class,
            RelationManagers\ReceiptsRelationManager::class,
            RelationManagers\DeedTransfersRelationManager::class,
            RelationManagers\LettersRelationManager::class,
            RelationManagers\LeadsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'view' => Pages\ViewCustomer::route('/{record}'),
            'edit' => Pages\EditCustomer::route('/{record}/edit'),
        ];
    }
}
