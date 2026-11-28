<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Filament\Resources\CustomerResource\RelationManagers;
use App\Models\Customer;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    protected static ?string $slug = 'customers';

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationGroup = 'Sales & Settlements';

    protected static ?string $navigationLabel = 'Customer Master (CRM)';

    protected static ?int $navigationSort = 0;

    protected static ?string $recordTitleAttribute = 'full_name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Customer CRM & KYC')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('1. Personal & Contact')
                            ->icon('heroicon-o-user')
                            ->schema([
                                Forms\Components\Section::make('Identity Details')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('customer_code')
                                            ->label('Customer Code')
                                            ->default(fn () => Customer::generateNextCode())
                                            ->required()
                                            ->unique(ignoreRecord: true),
                                        Forms\Components\Select::make('title')
                                            ->options(Customer::TITLES)
                                            ->default('Mr')
                                            ->required(),
                                        Forms\Components\TextInput::make('nic_or_passport')
                                            ->label('NIC / Passport No')
                                            ->required()
                                            ->unique(ignoreRecord: true),
                                        Forms\Components\TextInput::make('full_name')
                                            ->label('Full Name')
                                            ->required()
                                            ->columnSpan(2),
                                        Forms\Components\TextInput::make('name_with_initials')
                                            ->label('Name with Initials'),
                                        Forms\Components\TextInput::make('tin_number')
                                            ->label('TIN Number'),
                                        Forms\Components\DatePicker::make('date_of_birth')
                                            ->label('Date of Birth'),
                                    ]),

                                Forms\Components\Section::make('Contact & Address')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('phone_primary')
                                            ->label('Primary Phone')
                                            ->tel()
                                            ->required(),
                                        Forms\Components\TextInput::make('phone_secondary')
                                            ->label('Secondary Phone')
                                            ->tel(),
                                        Forms\Components\TextInput::make('phone_whatsapp')
                                            ->label('WhatsApp Number')
                                            ->tel(),
                                        Forms\Components\TextInput::make('email')
                                            ->label('Email Address')
                                            ->email(),
                                        Forms\Components\Select::make('district_id')
                                            ->label('District')
                                            ->relationship('district', 'name')
                                            ->searchable()
                                            ->preload(),
                                        Forms\Components\TextInput::make('city')
                                            ->label('City / Town'),
                                        Forms\Components\Textarea::make('permanent_address')
                                            ->label('Permanent Address')
                                            ->required()
                                            ->rows(2)
                                            ->columnSpan(2),
                                        Forms\Components\Textarea::make('correspondence_address')
                                            ->label('Correspondence Address')
                                            ->rows(2),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('2. Employment & Co-Buyer')
                            ->icon('heroicon-o-briefcase')
                            ->schema([
                                Forms\Components\Section::make('Financial & Employment Profile')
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
                                    ]),

                                Forms\Components\Section::make('Joint Buyer / Nominee')
                                    ->columns(4)
                                    ->schema([
                                        Forms\Components\TextInput::make('co_buyer_name')
                                            ->label('Co-Buyer / Nominee Name'),
                                        Forms\Components\TextInput::make('co_buyer_nic')
                                            ->label('Co-Buyer NIC'),
                                        Forms\Components\TextInput::make('co_buyer_phone')
                                            ->label('Co-Buyer Phone')
                                            ->tel(),
                                        Forms\Components\TextInput::make('co_buyer_relationship')
                                            ->label('Relationship'),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('3. KYC Documents')
                            ->icon('heroicon-o-shield-check')
                            ->schema([
                                Forms\Components\Section::make('KYC Verification Vault')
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
                            ]),

                        Forms\Components\Tabs\Tab::make('4. CRM & Notes')
                            ->icon('heroicon-o-chat-bubble-left-right')
                            ->schema([
                                Forms\Components\Section::make('CRM Classification')
                                    ->columns(4)
                                    ->schema([
                                        Forms\Components\Select::make('customer_type')
                                            ->options(Customer::CUSTOMER_TYPES)
                                            ->default('Individual')
                                            ->required(),
                                        Forms\Components\Select::make('lead_source')
                                            ->options(Customer::LEAD_SOURCES)
                                            ->default('Walk_In')
                                            ->required(),
                                        Forms\Components\Select::make('status')
                                            ->options(Customer::STATUSES)
                                            ->default('Prospect')
                                            ->required(),
                                        Forms\Components\Select::make('assigned_officer_id')
                                            ->label('Assigned Relationship Officer')
                                            ->relationship('assignedOfficer', 'name')
                                            ->searchable()
                                            ->preload(),
                                        Forms\Components\Textarea::make('notes')
                                            ->label('Customer Notes & History')
                                            ->rows(4)
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('360° Customer KPI Overview')
                    ->columns(4)
                    ->schema([
                        Infolists\Components\TextEntry::make('customer_code')
                            ->label('Customer Code')
                            ->badge()
                            ->color('primary'),
                        Infolists\Components\TextEntry::make('total_purchases_summary')
                            ->label('Total Purchases')
                            ->state(function (Customer $record): string {
                                $count = $record->reservations()->count();
                                $sum = (float) $record->reservations()->sum('net_selling_price');

                                return "{$count} Lot(s) • Rs. " . number_format($sum, 2);
                            })
                            ->weight('bold'),
                        Infolists\Components\TextEntry::make('active_loans_summary')
                            ->label('Active Loans')
                            ->state(function (Customer $record): string {
                                $loans = $record->easyPaymentSchedules()->where('status', 'Active')->get();
                                $outstanding = $loans->sum(fn ($s) => $s->outstanding_balance);

                                return "{$loans->count()} Active • Bal: Rs. " . number_format($outstanding, 2);
                            }),
                        Infolists\Components\TextEntry::make('kyc_status')
                            ->label('KYC Status')
                            ->badge()
                            ->state(fn (Customer $record): string => $record->has_kyc_documents ? 'Documents Uploaded' : 'Pending KYC')
                            ->color(fn (Customer $record): string => $record->has_kyc_documents ? 'success' : 'warning'),
                    ]),

                Infolists\Components\Section::make('Customer Profile & Contact')
                    ->columns(4)
                    ->schema([
                        Infolists\Components\TextEntry::make('full_name')->label('Full Name')->weight('bold'),
                        Infolists\Components\TextEntry::make('nic_or_passport')->label('NIC / Passport'),
                        Infolists\Components\TextEntry::make('phone_primary')->label('Primary Phone'),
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
                    ->color('primary'),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Customer Name')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Customer $record): string => $record->nic_or_passport . ' • ' . $record->phone_primary),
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
            RelationManagers\LeadsRelationManager::class,
            RelationManagers\ReservationsRelationManager::class,
            RelationManagers\LettersRelationManager::class,
            RelationManagers\DeedTransfersRelationManager::class,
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
