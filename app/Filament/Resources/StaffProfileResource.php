<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\HR;
use App\Filament\Resources\StaffProfileResource\Pages;
use App\Filament\Resources\StaffProfileResource\RelationManagers;
use App\Filament\Support\IdentityFieldAutofill;
use App\Filament\Support\TabValidationBadge;
use App\Models\CommissionPayoutSplit;
use App\Models\ProjectReservation;
use App\Models\StaffProfile;
use App\Models\User;
use App\Rules\ValidSriLankanId;
use App\Services\PayrollService;
use App\Support\RoleAccess;
use App\Support\SriLankanIdentity;
use App\Support\SriLankanPhone;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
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
use Spatie\Permission\Models\Role;

class StaffProfileResource extends Resource
{
    protected static ?string $model = StaffProfile::class;

    protected static ?string $cluster = HR::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Staff Directory';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'full_name';

    /**
     * @return list<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return [
            'employee_code',
            'full_name',
            'name_with_initials',
            'nic_number',
            'phone_primary',
            'phone_whatsapp',
            'personal_email',
            'designation',
        ];
    }

    public static function getGlobalSearchResultTitle(Model $record): string
    {
        /** @var StaffProfile $record */
        return "{$record->full_name} ({$record->employee_code})";
    }

    /**
     * @return array<string, string>
     */
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var StaffProfile $record */
        return array_filter([
            'NIC' => $record->nic_number,
            'Phone' => $record->phone_primary,
            'Role' => $record->designation,
            'Status' => StaffProfile::STATUSES[$record->status] ?? $record->status,
        ]);
    }

    public static function getGlobalSearchResultUrl(Model $record): string
    {
        return static::getUrl('view', ['record' => $record]);
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['Super Admin', 'Director', 'Manager Accounts', 'Accounts Manager', 'Branch Manager']) ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Staff Record')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('1. Personal & Contact')
                            ->icon('heroicon-o-user')
                            ->badge(TabValidationBadge::forTab())
                            ->badgeColor('danger')
                            ->schema([
                                Forms\Components\Section::make('Identity & Emergency Contact')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('employee_code')
                                            ->label('Employee Code')
                                            ->placeholder('Auto-generated (EMP-0001)')
                                            ->disabledOn('create')
                                            ->dehydrated(fn (?string $state): bool => filled($state)),
                                        Forms\Components\Select::make('title')
                                            ->label('Title')
                                            ->options(StaffProfile::TITLES)
                                            ->placeholder('Select title')
                                            ->required(),
                                        Forms\Components\TextInput::make('full_name')
                                            ->label('Full Name')
                                            ->placeholder('e.g. Oshen Sathsara Hettiwana')
                                            ->required()
                                            ->extraAlpineAttributes(IdentityFieldAutofill::nameWithInitialsAlpine())
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(IdentityFieldAutofill::nameWithInitials()),
                                        Forms\Components\TextInput::make('name_with_initials')
                                            ->label('Name with Initials')
                                            ->placeholder('e.g. O. S. Hettiwana')
                                            ->helperText('Auto-filled from the full name (last name = surname).'),
                                        Forms\Components\TextInput::make('nic_number')
                                            ->label('NIC Number')
                                            ->placeholder('200012345678 or 851234567V')
                                            ->required()
                                            ->unique(ignoreRecord: true)
                                            ->rule(new ValidSriLankanId(ValidSriLankanId::MODE_NIC))
                                            ->dehydrateStateUsing(fn (?string $state): ?string => SriLankanIdentity::normalizeId($state))
                                            ->extraAlpineAttributes(IdentityFieldAutofill::nicAutofillAlpine())
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(IdentityFieldAutofill::fromNic())
                                            ->helperText(fn (?string $state): ?string => IdentityFieldAutofill::nicHelperText($state)),
                                        Forms\Components\DatePicker::make('date_of_birth')
                                            ->label('Date of Birth')
                                            ->maxDate(fn () => now()->subYears(18)->endOfDay())
                                            ->beforeOrEqual(fn (): string => now()->subYears(18)->toDateString())
                                            ->validationMessages([
                                                'before_or_equal' => 'Staff member must be at least 18 years old and date of birth cannot be in the future.',
                                            ]),
                                        Forms\Components\Select::make('gender')
                                            ->label('Gender')
                                            ->options(StaffProfile::GENDERS)
                                            ->default('Male')
                                            ->required(),
                                        Forms\Components\Select::make('marital_status')
                                            ->label('Marital Status')
                                            ->options(fn (?StaffProfile $record, ?string $state): array => IdentityFieldAutofill::optionsWithLegacy(
                                                StaffProfile::MARITAL_STATUSES,
                                                $state ?? $record?->marital_status,
                                            ))
                                            ->placeholder('Select marital status')
                                            ->searchable(),
                                        Forms\Components\FileUpload::make('photo_path')
                                            ->label('Staff Photo')
                                            ->image()
                                            ->disk('public')
                                            ->directory('hr/photos'),
                                        Forms\Components\TextInput::make('phone_primary')
                                            ->label('Primary Phone')
                                            ->placeholder('077 123 4567')
                                            ->tel()
                                            ->required(),
                                        Forms\Components\TextInput::make('phone_whatsapp')
                                            ->label('WhatsApp Number')
                                            ->placeholder('077 123 4567')
                                            ->tel(),
                                        Forms\Components\TextInput::make('personal_email')
                                            ->label('Personal Email')
                                            ->placeholder('name@example.com')
                                            ->email(),
                                        Forms\Components\Textarea::make('permanent_address')
                                            ->label('Permanent Address')
                                            ->placeholder('No. 42, Main Street, Kegalle')
                                            ->required()
                                            ->rows(2)
                                            ->columnSpan(2),
                                        Forms\Components\Textarea::make('current_address')
                                            ->label('Current Address')
                                            ->placeholder('Leave blank if same as permanent address')
                                            ->rows(2),
                                        Forms\Components\TextInput::make('emergency_contact_name')
                                            ->label('Emergency Contact Name')
                                            ->placeholder('e.g. K. A. Perera'),
                                        Forms\Components\Select::make('emergency_contact_relationship')
                                            ->label('Emergency Contact Relationship')
                                            ->options(fn (?StaffProfile $record, ?string $state): array => IdentityFieldAutofill::optionsWithLegacy(
                                                StaffProfile::EMERGENCY_RELATIONSHIPS,
                                                $state ?? $record?->emergency_contact_relationship,
                                            ))
                                            ->placeholder('Select relationship')
                                            ->searchable(),
                                        Forms\Components\TextInput::make('emergency_contact_phone')
                                            ->label('Emergency Contact Phone')
                                            ->placeholder('077 123 4567')
                                            ->tel(),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('2. Employment & Role')
                            ->icon('heroicon-o-briefcase')
                            ->badge(TabValidationBadge::forTab())
                            ->badgeColor('danger')
                            ->schema([
                                Forms\Components\Section::make('Assignment & ERP Login Link')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\Select::make('branch_id')
                                            ->label('Branch')
                                            ->relationship('branch', 'name')
                                            ->searchable()
                                            ->preload(),
                                        Forms\Components\Select::make('department')
                                            ->label('Department')
                                            ->options(StaffProfile::DEPARTMENTS)
                                            ->required(),
                                        Forms\Components\TextInput::make('designation')
                                            ->label('Designation')
                                            ->placeholder('e.g. Sales Executive')
                                            ->required(),
                                        Forms\Components\Select::make('employment_type')
                                            ->label('Employment Type')
                                            ->options(StaffProfile::EMPLOYMENT_TYPES)
                                            ->default('Permanent')
                                            ->required(),
                                        Forms\Components\Select::make('reporting_manager_id')
                                            ->label('Reporting Manager')
                                            ->relationship('reportingManager', 'full_name')
                                            ->searchable()
                                            ->preload(),
                                        Forms\Components\Select::make('user_id')
                                            ->label('Linked ERP Login User (Optional)')
                                            ->relationship(
                                                name: 'user',
                                                titleAttribute: 'email',
                                                modifyQueryUsing: function (Builder $query, ?StaffProfile $record): Builder {
                                                    $actor = auth()->user();

                                                    if (RoleAccess::isSuperAdmin($actor)) {
                                                        return $query;
                                                    }

                                                    $assignable = RoleAccess::assignableRolesFor($actor);

                                                    return $query->where(function (Builder $q) use ($assignable, $record): void {
                                                        $q->whereDoesntHave('roles', fn (Builder $rq) => $rq->whereNotIn('name', $assignable));

                                                        if ($record?->user_id) {
                                                            $q->orWhere('id', $record->user_id);
                                                        }
                                                    });
                                                },
                                            )
                                            ->disabled(function (?StaffProfile $record): bool {
                                                $actor = auth()->user();

                                                if (RoleAccess::isSuperAdmin($actor)) {
                                                    return false;
                                                }

                                                return $record !== null
                                                    && $record->user_id !== null
                                                    && ! RoleAccess::canManageUser($actor, $record->user);
                                            })
                                            ->searchable()
                                            ->preload(),
                                        Forms\Components\DatePicker::make('joined_date')
                                            ->label('Joined Date')
                                            ->default(now())
                                            ->required()
                                            ->live(),
                                        Forms\Components\DatePicker::make('confirmation_date')
                                            ->label('Confirmation Date')
                                            ->minDate(fn (Get $get) => $get('joined_date') ?: null)
                                            ->afterOrEqual('joined_date')
                                            ->validationMessages([
                                                'after_or_equal' => 'Confirmation date cannot be earlier than the joined date.',
                                            ]),
                                        Forms\Components\DatePicker::make('resigned_date')
                                            ->label('Resigned Date')
                                            ->minDate(fn (Get $get) => $get('joined_date') ?: null)
                                            ->afterOrEqual('joined_date')
                                            ->validationMessages([
                                                'after_or_equal' => 'Resigned date cannot be earlier than the joined date.',
                                            ]),
                                        Forms\Components\Select::make('status')
                                            ->label('Employment Status')
                                            ->options(StaffProfile::STATUSES)
                                            ->default('Active')
                                            ->required(),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('3. Compensation & Banking')
                            ->icon('heroicon-o-banknotes')
                            ->badge(TabValidationBadge::forTab())
                            ->badgeColor('danger')
                            ->schema([
                                Forms\Components\Section::make('Salary Structure & Sri Lanka EPF / ETF')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('basic_salary')->label('Basic Salary')->numeric()->prefix('Rs.')->default(0)->required(),
                                        Forms\Components\TextInput::make('fuel_allowance')->label('Fuel Allowance')->numeric()->prefix('Rs.')->default(0),
                                        Forms\Components\TextInput::make('travelling_allowance')->label('Travelling Allowance')->numeric()->prefix('Rs.')->default(0),
                                        Forms\Components\TextInput::make('phone_allowance')->label('Phone Allowance')->numeric()->prefix('Rs.')->default(0),
                                        Forms\Components\TextInput::make('other_allowance')->label('Other Allowance')->numeric()->prefix('Rs.')->default(0),
                                        Forms\Components\Toggle::make('is_epf_etf_eligible')->label('EPF (8%/12%) & ETF (3%) Eligible')->default(true),
                                        Forms\Components\TextInput::make('epf_number')->label('EPF Member No'),
                                        Forms\Components\TextInput::make('etf_number')->label('ETF Member No'),
                                    ]),
                                Forms\Components\Section::make('Salary Remittance Bank Account')
                                    ->columns(4)
                                    ->schema([
                                        Forms\Components\TextInput::make('bank_name')->label('Bank Name')->placeholder('e.g. Commercial Bank'),
                                        Forms\Components\TextInput::make('bank_branch')->label('Bank Branch')->placeholder('e.g. Kegalle'),
                                        Forms\Components\TextInput::make('bank_account_name')->label('Account Holder Name'),
                                        Forms\Components\TextInput::make('bank_account_no')->label('Bank Account Number'),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('4. KYC & HR Documents')
                            ->icon('heroicon-o-shield-check')
                            ->badge(TabValidationBadge::forTab())
                            ->badgeColor('danger')
                            ->schema([
                                Forms\Components\Section::make('Staff Onboarding Files')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\FileUpload::make('nic_copy_path')->label('NIC Copy')->disk('public')->directory('hr/docs'),
                                        Forms\Components\FileUpload::make('appointment_letter_path')->label('Appointment Letter')->disk('public')->directory('hr/docs'),
                                        Forms\Components\FileUpload::make('gn_certificate_path')->label('Grama Niladhari Certificate')->disk('public')->directory('hr/docs'),
                                        Forms\Components\FileUpload::make('police_clearance_path')->label('Police Clearance Report')->disk('public')->directory('hr/docs'),
                                        Forms\Components\FileUpload::make('cv_qualifications_path')->label('CV & Qualifications')->disk('public')->directory('hr/docs'),
                                        Forms\Components\Textarea::make('notes')->label('HR Notes')->rows(3),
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
                Infolists\Components\Section::make('360° Staff & Performance Summary')
                    ->columns(4)
                    ->schema([
                        Infolists\Components\TextEntry::make('employee_code')->label('Employee Code')->badge()->color('primary')->copyable(),
                        Infolists\Components\TextEntry::make('designation')
                            ->label('Department & Role')
                            ->state(fn (StaffProfile $r): string => ($r->designation) . ' (' . (StaffProfile::DEPARTMENTS[$r->department] ?? $r->department) . ')'),
                        Infolists\Components\TextEntry::make('leave_balances')
                            ->label('Remaining Leave (Ann / Cas / Med)')
                            ->state(function (StaffProfile $r): string {
                                $b = app(PayrollService::class)->getLeaveBalances($r, (int) now()->format('Y'));

                                return "{$b['Annual']['remaining']}d / {$b['Casual']['remaining']}d / {$b['Medical']['remaining']}d";
                            }),
                        Infolists\Components\TextEntry::make('month_sales')
                            ->label('This Month Target vs. Actual')
                            ->state(function (StaffProfile $r): string {
                                $month = now()->format('Y-m');
                                $target = (float) ($r->salesTargets()->where('target_month', $month)->value('target_sales_value') ?? 0);
                                $actual = $r->user_id
                                    ? (float) ProjectReservation::salesContracts()
                                        ->where('sales_officer_id', $r->user_id)
                                        ->whereIn('status', ['Confirmed', 'Settled'])
                                        ->whereYear('reservation_date', now()->year)
                                        ->whereMonth('reservation_date', now()->month)
                                        ->sum('net_selling_price')
                                    : 0.0;

                                return 'Rs. ' . number_format($actual, 0) . ' / Rs. ' . number_format($target, 0);
                            }),
                        Infolists\Components\TextEntry::make('commissions_total')
                            ->label('Approved/Paid Commissions')
                            ->state(function (StaffProfile $r): float {
                                return $r->user_id
                                    ? (float) CommissionPayoutSplit::where('user_id', $r->user_id)->whereIn('status', ['Approved', 'Paid'])->sum('payout_amount')
                                    : 0.0;
                            })
                            ->money('LKR'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('employee_code')
                    ->label('Code')
                    ->searchable()
                    ->weight('bold')
                    ->sortable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Full Name')
                    ->searchable()
                    ->description(fn (StaffProfile $r): string => (string) $r->designation),
                Tables\Columns\TextColumn::make('nic_number')
                    ->label('NIC Number')
                    ->searchable()
                    ->copyable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('phone_primary')
                    ->label('Primary Phone')
                    ->searchable()
                    ->copyable()
                    ->description(fn (StaffProfile $r) => SriLankanPhone::quickActionLinksHtml($r->phone_primary, $r->phone_whatsapp)),
                Tables\Columns\TextColumn::make('department')
                    ->label('Department')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => StaffProfile::DEPARTMENTS[$state] ?? $state),
                Tables\Columns\TextColumn::make('branch.name')
                    ->label('Branch')
                    ->placeholder('Head Office'),
                Tables\Columns\TextColumn::make('bank_account_no')
                    ->label('Bank Account No')
                    ->copyable()
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->visible(fn (): bool => auth()->user()?->hasAnyRole(['Super Admin', 'Director', 'Manager Accounts', 'Accounts Manager']) ?? false),
                Tables\Columns\TextColumn::make('basic_salary')
                    ->label('Basic Salary')
                    ->money('LKR')
                    ->sortable(),
                Tables\Columns\IconColumn::make('user_id')->label('ERP Login')->boolean(),
                Tables\Columns\TextColumn::make('status')->label('Status')->badge(),
            ])
            ->defaultSort('id', 'asc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('create_erp_login')
                    ->label('Create / Link ERP Login')
                    ->icon('heroicon-o-shield-check')
                    ->color('info')
                    ->visible(fn (StaffProfile $record): bool => $record->user_id === null
                        && RoleAccess::hasAny(auth()->user(), RoleAccess::ADMIN)
                        && RoleAccess::canManageStaffProfile(auth()->user(), $record))
                    ->authorize(fn (StaffProfile $record): bool => RoleAccess::hasAny(auth()->user(), RoleAccess::ADMIN)
                        && RoleAccess::canManageStaffProfile(auth()->user(), $record))
                    ->form(fn (StaffProfile $record): array => [
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->default($record->personal_email ?: strtolower($record->employee_code) . '@winwinsolutions.lk')
                            ->unique('users', 'email'),
                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->revealable()
                            ->required()
                            ->minLength(8),
                        Forms\Components\Select::make('role')
                            ->label('Assign ERP Role')
                            ->options(fn (): array => Role::query()
                                ->whereIn('name', RoleAccess::assignableRolesFor(auth()->user()))
                                ->pluck('name', 'name')
                                ->all())
                            ->default('Project Officer')
                            ->required(),
                    ])
                    ->action(function (StaffProfile $record, array $data): void {
                        static::provisionErpLogin($record, $data);
                        Notification::make()
                            ->title("ERP Login Created for {$record->full_name}")
                            ->success()
                            ->send();
                    }),
            ]);
    }

    /**
     * Create a Laravel User account, assign Spatie role, and link it to the StaffProfile.
     *
     * @param  array<string, mixed>  $data
     */
    public static function provisionErpLogin(StaffProfile $record, array $data): User
    {
        $actor = auth()->user();

        if ($actor instanceof User) {
            if (! RoleAccess::hasAny($actor, RoleAccess::ADMIN) || ! RoleAccess::canManageStaffProfile($actor, $record)) {
                throw new AuthorizationException('You are not authorized to provision an ERP login for this staff profile.');
            }

            $requestedRole = (string) ($data['role'] ?? '');
            if ($requestedRole === '' || ! RoleAccess::canAssignRoles($actor, [$requestedRole])) {
                throw new AuthorizationException('You can only assign roles strictly lower than your own rank.');
            }
        }

        $user = User::create([
            'name' => $record->full_name,
            'email' => $data['email'],
            'phone' => $record->phone_primary,
            'designation' => $record->designation,
            'branch' => $record->branch?->name ?? 'Head Office',
            'is_active' => true,
            'password' => Hash::make((string) $data['password']),
        ]);

        if (! empty($data['role'])) {
            $user->assignRole($data['role']);
        }

        $record->update(['user_id' => $user->id]);

        if ($actor instanceof User) {
            activity('auth')
                ->causedBy($actor)
                ->performedOn($user)
                ->event('erp_login_provisioned')
                ->withProperties([
                    'staff_profile_id' => $record->id,
                    'role' => $data['role'] ?? null,
                    'ip' => request()?->ip(),
                ])
                ->log("Provisioned ERP login {$user->email} for staff {$record->full_name}");
        }

        return $user;
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\LeavesRelationManager::class,
            RelationManagers\SalaryAdvancesRelationManager::class,
            RelationManagers\PayrollItemsRelationManager::class,
            RelationManagers\SalesTargetsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStaffProfiles::route('/'),
            'create' => Pages\CreateStaffProfile::route('/create'),
            'view' => Pages\ViewStaffProfile::route('/{record}'),
            'edit' => Pages\EditStaffProfile::route('/{record}/edit'),
        ];
    }
}
