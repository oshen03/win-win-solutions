<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\HR;
use App\Filament\Resources\StaffProfileResource\Pages;
use App\Filament\Resources\StaffProfileResource\RelationManagers;
use App\Models\CommissionPayoutSplit;
use App\Models\ProjectReservation;
use App\Models\StaffProfile;
use App\Models\User;
use App\Services\PayrollService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class StaffProfileResource extends Resource
{
    protected static ?string $model = StaffProfile::class;

    protected static ?string $cluster = HR::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Staff Directory';

    protected static ?int $navigationSort = 1;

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
                                            ->options(StaffProfile::TITLES)
                                            ->default('Mr')
                                            ->required(),
                                        Forms\Components\TextInput::make('full_name')->required(),
                                        Forms\Components\TextInput::make('name_with_initials'),
                                        Forms\Components\TextInput::make('nic_number')
                                            ->label('NIC Number')
                                            ->required()
                                            ->unique(ignoreRecord: true),
                                        Forms\Components\DatePicker::make('date_of_birth'),
                                        Forms\Components\Select::make('gender')
                                            ->options(StaffProfile::GENDERS)
                                            ->default('Male')
                                            ->required(),
                                        Forms\Components\TextInput::make('marital_status'),
                                        Forms\Components\FileUpload::make('photo_path')
                                            ->label('Staff Photo')
                                            ->image()
                                            ->disk('public')
                                            ->directory('hr/photos'),
                                        Forms\Components\TextInput::make('phone_primary')->tel()->required(),
                                        Forms\Components\TextInput::make('phone_whatsapp')->tel(),
                                        Forms\Components\TextInput::make('personal_email')->email(),
                                        Forms\Components\Textarea::make('permanent_address')->required()->rows(2)->columnSpan(2),
                                        Forms\Components\Textarea::make('current_address')->rows(2),
                                        Forms\Components\TextInput::make('emergency_contact_name'),
                                        Forms\Components\TextInput::make('emergency_contact_relationship'),
                                        Forms\Components\TextInput::make('emergency_contact_phone')->tel(),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('2. Employment & Role')
                            ->icon('heroicon-o-briefcase')
                            ->schema([
                                Forms\Components\Section::make('Assignment & ERP Login Link')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\Select::make('branch_id')->relationship('branch', 'name')->searchable()->preload(),
                                        Forms\Components\Select::make('department')->options(StaffProfile::DEPARTMENTS)->required(),
                                        Forms\Components\TextInput::make('designation')->required(),
                                        Forms\Components\Select::make('employment_type')->options(StaffProfile::EMPLOYMENT_TYPES)->default('Permanent')->required(),
                                        Forms\Components\Select::make('reporting_manager_id')
                                            ->label('Reporting Manager')
                                            ->relationship('reportingManager', 'full_name')
                                            ->searchable()
                                            ->preload(),
                                        Forms\Components\Select::make('user_id')
                                            ->label('Linked ERP Login User (Optional)')
                                            ->relationship('user', 'email')
                                            ->searchable()
                                            ->preload(),
                                        Forms\Components\DatePicker::make('joined_date')->default(now())->required(),
                                        Forms\Components\DatePicker::make('confirmation_date'),
                                        Forms\Components\DatePicker::make('resigned_date'),
                                        Forms\Components\Select::make('status')->options(StaffProfile::STATUSES)->default('Active')->required(),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('3. Compensation & Banking')
                            ->icon('heroicon-o-banknotes')
                            ->schema([
                                Forms\Components\Section::make('Salary Structure & Sri Lanka EPF / ETF')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('basic_salary')->numeric()->prefix('Rs.')->default(0)->required(),
                                        Forms\Components\TextInput::make('fuel_allowance')->numeric()->prefix('Rs.')->default(0),
                                        Forms\Components\TextInput::make('travelling_allowance')->numeric()->prefix('Rs.')->default(0),
                                        Forms\Components\TextInput::make('phone_allowance')->numeric()->prefix('Rs.')->default(0),
                                        Forms\Components\TextInput::make('other_allowance')->numeric()->prefix('Rs.')->default(0),
                                        Forms\Components\Toggle::make('is_epf_etf_eligible')->label('EPF (8%/12%) & ETF (3%) Eligible')->default(true),
                                        Forms\Components\TextInput::make('epf_number')->label('EPF Member No'),
                                        Forms\Components\TextInput::make('etf_number')->label('ETF Member No'),
                                    ]),
                                Forms\Components\Section::make('Salary Remittance Bank Account')
                                    ->columns(4)
                                    ->schema([
                                        Forms\Components\TextInput::make('bank_name'),
                                        Forms\Components\TextInput::make('bank_branch'),
                                        Forms\Components\TextInput::make('bank_account_name'),
                                        Forms\Components\TextInput::make('bank_account_no'),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('4. KYC & HR Documents')
                            ->icon('heroicon-o-shield-check')
                            ->schema([
                                Forms\Components\Section::make('Staff Onboarding Files')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\FileUpload::make('nic_copy_path')->disk('public')->directory('hr/docs'),
                                        Forms\Components\FileUpload::make('appointment_letter_path')->disk('public')->directory('hr/docs'),
                                        Forms\Components\FileUpload::make('gn_certificate_path')->disk('public')->directory('hr/docs'),
                                        Forms\Components\FileUpload::make('police_clearance_path')->disk('public')->directory('hr/docs'),
                                        Forms\Components\FileUpload::make('cv_qualifications_path')->disk('public')->directory('hr/docs'),
                                        Forms\Components\Textarea::make('notes')->rows(3),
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
                        Infolists\Components\TextEntry::make('employee_code')->badge()->color('primary'),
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
                Tables\Columns\TextColumn::make('employee_code')->searchable()->weight('bold')->sortable(),
                Tables\Columns\TextColumn::make('full_name')
                    ->searchable()
                    ->description(fn (StaffProfile $r): string => "{$r->designation} • {$r->nic_number}"),
                Tables\Columns\TextColumn::make('department')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => StaffProfile::DEPARTMENTS[$state] ?? $state),
                Tables\Columns\TextColumn::make('branch.name')->placeholder('Head Office'),
                Tables\Columns\TextColumn::make('basic_salary')->money('LKR')->sortable(),
                Tables\Columns\IconColumn::make('user_id')->label('ERP Login')->boolean(),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->defaultSort('id', 'asc')
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('create_erp_login')
                    ->label('Create / Link ERP Login')
                    ->icon('heroicon-o-shield-check')
                    ->color('info')
                    ->visible(fn (StaffProfile $record): bool => $record->user_id === null)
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
                            ->minLength(6),
                        Forms\Components\Select::make('role')
                            ->label('Assign ERP Role')
                            ->options(fn (): array => Role::query()->pluck('name', 'name')->all())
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
