<?php

namespace App\Filament\Pages;

use App\Filament\Clusters\Configurations;
use App\Filament\Support\TabValidationBadge;
use App\Models\SystemSetting;
use App\Services\SystemSettingsService;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Validation\ValidationException;

class SystemSettingsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $cluster = Configurations::class;

    protected static ?string $slug = 'system-settings';

    protected static ?string $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static ?string $navigationLabel = 'System Settings';

    protected static ?string $title = 'System Settings & Business Parameters';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.system-settings-page';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user ? $user->hasAnyRole(['Super Admin', 'Director']) : false;
    }

    public function mount(SystemSettingsService $settings): void
    {
        $all = SystemSetting::all()->mapWithKeys(fn (SystemSetting $s) => [$s->key => $s->getTypedValue()])->all();
        $all['salary_advance_warning_pct'] ??= 50.0;

        $this->form->fill($all);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Configuration Engine')
                    ->tabs([
                        // TAB 1: Sri Lanka Taxes & Statutory Fees
                        Forms\Components\Tabs\Tab::make('1. Taxes & Statutory')
                            ->icon('heroicon-o-receipt-percent')
                            ->badge(TabValidationBadge::forTab())
                            ->badgeColor('danger')
                            ->schema([
                                Forms\Components\Section::make('Sri Lanka Tax & Statutory Fee Parameters')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('vat_rate_pct')
                                            ->label('VAT Rate (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->required(),
                                        Forms\Components\TextInput::make('sscl_rate_pct')
                                            ->label('SSCL Rate (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->required(),
                                        Forms\Components\TextInput::make('local_authority_tax_pct')
                                            ->label('Local Authority Tax (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->required(),
                                        Forms\Components\TextInput::make('stamp_duty_tier1_limit')
                                            ->label('Stamp Duty Tier 1 Limit (LKR)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->required(),
                                        Forms\Components\TextInput::make('stamp_duty_tier1_pct')
                                            ->label('Stamp Duty Tier 1 Rate (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->required(),
                                        Forms\Components\TextInput::make('stamp_duty_tier2_pct')
                                            ->label('Stamp Duty Tier 2 Balance Rate (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->required(),
                                        Forms\Components\TextInput::make('receipt_stamp_threshold')
                                            ->label('Receipt Stamp Threshold (LKR)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->required(),
                                        Forms\Components\TextInput::make('receipt_stamp_fee')
                                            ->label('Receipt Stamp Fee (LKR)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->required(),
                                        Forms\Components\TextInput::make('default_legal_fee_pct')
                                            ->label('Default Legal Fee (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->required(),
                                        Forms\Components\TextInput::make('default_introducer_commission_pct')
                                            ->label('Default Introducer Commission (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->required(),
                                    ]),
                            ]),

                        // TAB 2: Brokerage & Commission Splits
                        Forms\Components\Tabs\Tab::make('2. Brokerage & Splits')
                            ->icon('heroicon-o-banknotes')
                            ->badge(TabValidationBadge::forTab())
                            ->badgeColor('danger')
                            ->schema([
                                Forms\Components\Section::make('Brokerage Fee Defaults')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('default_brokerage_fee_pct')
                                            ->label('Default Brokerage Fee (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->required(),
                                        Forms\Components\TextInput::make('min_brokerage_fee_lkr')
                                            ->label('Minimum Brokerage Fee (LKR)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->required(),
                                        Forms\Components\TextInput::make('rental_brokerage_months')
                                            ->label('Rental Brokerage (Months)')
                                            ->numeric()
                                            ->suffix('Months')
                                            ->required(),
                                    ]),
                                Forms\Components\Section::make('Commission Split Ratios (Must Sum to 100%)')
                                    ->columns(4)
                                    ->schema([
                                        Forms\Components\TextInput::make('commission_split_company_pct')
                                            ->label('Company Split (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->required(),
                                        Forms\Components\TextInput::make('commission_split_listing_officer_pct')
                                            ->label('Listing Officer (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->required(),
                                        Forms\Components\TextInput::make('commission_split_closing_officer_pct')
                                            ->label('Closing Officer (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->required(),
                                        Forms\Components\TextInput::make('commission_split_introducer_pct')
                                            ->label('Introducer (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->required(),
                                    ]),
                            ]),

                        // TAB 3: Land Sales & Easy Payment Defaults
                        Forms\Components\Tabs\Tab::make('3. Sales & Easy Payment')
                            ->icon('heroicon-o-calculator')
                            ->badge(TabValidationBadge::forTab())
                            ->badgeColor('danger')
                            ->schema([
                                Forms\Components\Section::make('Reservation & EP Loan Defaults')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('default_down_payment_pct')
                                            ->label('Default Down Payment (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->required(),
                                        Forms\Components\TextInput::make('default_non_refundable_deposit')
                                            ->label('Non-Refundable Deposit (LKR)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->required(),
                                        Forms\Components\TextInput::make('reservation_validity_days')
                                            ->label('Reservation Validity (Days)')
                                            ->numeric()
                                            ->integer()
                                            ->suffix('Days')
                                            ->required(),
                                        Forms\Components\TextInput::make('ep_default_annual_interest_pct')
                                            ->label('EP Annual Interest (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->required(),
                                        Forms\Components\TextInput::make('ep_grace_period_days')
                                            ->label('EP Grace Period (Days)')
                                            ->numeric()
                                            ->integer()
                                            ->suffix('Days')
                                            ->required(),
                                        Forms\Components\TextInput::make('ep_delay_interest_monthly_pct')
                                            ->label('EP Delay Interest Monthly (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->required(),
                                    ]),

                                Forms\Components\Section::make('EP Portfolio Distribution Schedules (Each Must Sum to 100%)')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\Repeater::make('ep_dp_distribution_json')
                                            ->label('Down Payment Tiers')
                                            ->columns(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('dp_pct')
                                                    ->label('Down Payment %')
                                                    ->numeric()
                                                    ->suffix('%')
                                                    ->required(),
                                                Forms\Components\TextInput::make('sales_pct')
                                                    ->label('Share of EP Sales %')
                                                    ->numeric()
                                                    ->suffix('%')
                                                    ->required(),
                                            ]),
                                        Forms\Components\Repeater::make('ep_tenure_distribution_json')
                                            ->label('Tenure Distribution')
                                            ->columns(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('months')
                                                    ->label('Tenure (Months)')
                                                    ->numeric()
                                                    ->integer()
                                                    ->required(),
                                                Forms\Components\TextInput::make('pct')
                                                    ->label('Portfolio Share %')
                                                    ->numeric()
                                                    ->suffix('%')
                                                    ->required(),
                                            ]),
                                    ]),
                            ]),

                        // TAB 4: Company Identity, Banks & Prefixes
                        Forms\Components\Tabs\Tab::make('4. Company & Prefixes')
                            ->icon('heroicon-o-building-office')
                            ->badge(TabValidationBadge::forTab())
                            ->badgeColor('danger')
                            ->schema([
                                Forms\Components\Section::make('Corporate Identity')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('company_legal_name')
                                            ->label('Legal Name')
                                            ->required(),
                                        Forms\Components\TextInput::make('company_reg_no')
                                            ->label('Registration No')
                                            ->required(),
                                        Forms\Components\TextInput::make('company_email')
                                            ->label('Official Email')
                                            ->email()
                                            ->required(),
                                        Forms\Components\TextInput::make('company_hotline')
                                            ->label('Hotline')
                                            ->required(),
                                        Forms\Components\TextInput::make('company_whatsapp')
                                            ->label('WhatsApp Number')
                                            ->required(),
                                        Forms\Components\TextInput::make('company_address')
                                            ->label('Head Office Address')
                                            ->required(),
                                    ]),

                                Forms\Components\Section::make('Document Numbering Prefixes')
                                    ->columns(6)
                                    ->schema([
                                        Forms\Components\TextInput::make('prefix_customer')->label('Customer')->required(),
                                        Forms\Components\TextInput::make('prefix_reservation')->label('Reservation')->required(),
                                        Forms\Components\TextInput::make('prefix_receipt')->label('Receipt')->required(),
                                        Forms\Components\TextInput::make('prefix_invoice')->label('Invoice')->required(),
                                        Forms\Components\TextInput::make('prefix_quotation')->label('Quotation')->required(),
                                        Forms\Components\TextInput::make('prefix_project')->label('Project')->required(),
                                    ]),

                                Forms\Components\Section::make('Official Collection Bank Accounts')
                                    ->schema([
                                        Forms\Components\Repeater::make('company_bank_accounts_json')
                                            ->label('Bank Accounts')
                                            ->columns(4)
                                            ->schema([
                                                Forms\Components\TextInput::make('bank_name')->label('Bank Name')->required(),
                                                Forms\Components\TextInput::make('branch')->label('Branch')->required(),
                                                Forms\Components\TextInput::make('account_name')->label('Account Name')->required(),
                                                Forms\Components\TextInput::make('account_number')->label('Account Number')->required(),
                                            ]),
                                    ]),
                            ]),

                        // TAB 5: Website CMS
                        Forms\Components\Tabs\Tab::make('5. Website CMS')
                            ->icon('heroicon-o-globe-alt')
                            ->badge(TabValidationBadge::forTab())
                            ->badgeColor('danger')
                            ->schema([
                                Forms\Components\Section::make('SEO & Public Portal Copy')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('site_meta_title')
                                            ->label('Site Meta Title')
                                            ->required()
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('site_meta_description')
                                            ->label('Site Meta Description')
                                            ->rows(2)
                                            ->required()
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('hero_headline')
                                            ->label('Hero Headline')
                                            ->required(),
                                        Forms\Components\TextInput::make('hero_subheadline')
                                            ->label('Hero Subheadline')
                                            ->required(),
                                        Forms\Components\TextInput::make('office_hours')
                                            ->label('Office Hours')
                                            ->required(),
                                    ]),

                                    Forms\Components\Section::make('Public Services Catalog (/api/v1/services)')
                                    ->schema([
                                        Forms\Components\Repeater::make('services_catalog_json')
                                            ->label('Service Pillars')
                                            ->columns(3)
                                            ->schema([
                                                Forms\Components\TextInput::make('id')->numeric()->integer()->required(),
                                                Forms\Components\TextInput::make('number')->required(),
                                                Forms\Components\TextInput::make('slug')->required(),
                                                Forms\Components\TextInput::make('title')->required(),
                                                Forms\Components\TextInput::make('icon')->required(),
                                                Forms\Components\Textarea::make('shortDescription')->label('Short Description')->rows(2)->required(),
                                                Forms\Components\TagsInput::make('highlights')->columnSpanFull(),
                                            ]),
                                    ]),
                            ]),

                        // TAB 6: SMS Gateway & Automated Alerts
                        Forms\Components\Tabs\Tab::make('6. SMS & Notifications')
                            ->icon('heroicon-o-envelope-open')
                            ->badge(TabValidationBadge::forTab())
                            ->badgeColor('danger')
                            ->schema([
                                Forms\Components\Section::make('Sri Lanka SMS Gateway Configuration')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\Select::make('sms_driver')
                                            ->label('SMS Driver')
                                            ->options([
                                                'log' => 'Log / Sandbox Simulator',
                                                'notify_lk' => 'Notify.lk',
                                                'text_lk' => 'Text.lk',
                                                'dialog_esms' => 'Dialog eSMS',
                                                'generic_http' => 'Generic HTTP Webhook',
                                            ])
                                            ->default('log')
                                            ->required(),
                                        Forms\Components\TextInput::make('sms_sender_id')
                                            ->label('Sender Mask ID')
                                            ->default('WinWinSol'),
                                        Forms\Components\TextInput::make('sms_user_id')
                                            ->label('Gateway User ID'),
                                        Forms\Components\TextInput::make('sms_api_endpoint')
                                            ->label('API Endpoint URL')
                                            ->columnSpan(2),
                                        Forms\Components\TextInput::make('sms_api_key')
                                            ->label('API Key / Secret Token')
                                            ->password()
                                            ->revealable(),
                                    ]),
                                Forms\Components\Section::make('Automation Event Toggles')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\Toggle::make('notify_on_receipt_posted')->label('Receipt Posted'),
                                        Forms\Components\Toggle::make('notify_on_cheque_status')->label('Cheque Cleared / Bounced'),
                                        Forms\Components\Toggle::make('notify_on_web_inquiry')->label('Web Inquiries & Seller Leads'),
                                        Forms\Components\Toggle::make('notify_on_ep_reminder')->label('EP Instalment Reminders'),
                                        Forms\Components\Toggle::make('notify_on_milestone_invoice')->label('Milestone Invoices'),
                                    ]),
                                    Forms\Components\Section::make('Editable SMS Templates')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\Textarea::make('sms_template_receipt_posted')->rows(2),
                                        Forms\Components\Textarea::make('sms_template_cheque_bounced')->rows(2),
                                        Forms\Components\Textarea::make('sms_template_ep_reminder')->rows(2),
                                        Forms\Components\Textarea::make('sms_template_milestone_invoice')->rows(2),
                                    ]),
                            ]),

                        // TAB 7: HR, Leave & Sri Lanka EPF/ETF
                        Forms\Components\Tabs\Tab::make('7. HR & Payroll (EPF/ETF)')
                            ->icon('heroicon-o-users')
                            ->badge(TabValidationBadge::forTab())
                            ->badgeColor('danger')
                            ->schema([
                                Forms\Components\Section::make('Sri Lanka Statutory EPF / ETF Rates')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('epf_employee_pct')->label('Employee EPF (%)')->numeric()->suffix('%')->required(),
                                        Forms\Components\TextInput::make('epf_employer_pct')->label('Employer EPF (%)')->numeric()->suffix('%')->required(),
                                        Forms\Components\TextInput::make('etf_employer_pct')->label('Employer ETF (%)')->numeric()->suffix('%')->required(),
                                    ]),
                                Forms\Components\Section::make('Leave Entitlements & Payroll Basis')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('default_annual_leave_days')->label('Annual Leave Days')->numeric()->integer()->required(),
                                        Forms\Components\TextInput::make('default_casual_leave_days')->label('Casual Leave Days')->numeric()->integer()->required(),
                                        Forms\Components\TextInput::make('default_medical_leave_days')->label('Medical Leave Days')->numeric()->integer()->required(),
                                        Forms\Components\TextInput::make('payroll_working_days_per_month')->label('Working Days / Month')->numeric()->integer()->required(),
                                        Forms\Components\TextInput::make('prefix_staff')->label('Employee Code Prefix')->required(),
                                        Forms\Components\TextInput::make('prefix_payroll')->label('Payroll Code Prefix')->required(),
                                        Forms\Components\TextInput::make('salary_advance_warning_pct')
                                            ->label('Salary Advance Warning Threshold (%)')
                                            ->numeric()
                                            ->minValue(1)
                                            ->maxValue(100)
                                            ->suffix('%')
                                            ->default(50)
                                            ->helperText('Shows a non-blocking warning when a requested salary advance exceeds this % of basic salary.'),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function save(SystemSettingsService $settings): void
    {
        $state = $this->form->getState();

        // Inline validation 1: Commission Splits must sum to 100%
        $splitSum = round(
            (float) ($state['commission_split_company_pct'] ?? 0)
            + (float) ($state['commission_split_listing_officer_pct'] ?? 0)
            + (float) ($state['commission_split_closing_officer_pct'] ?? 0)
            + (float) ($state['commission_split_introducer_pct'] ?? 0),
            2
        );

        if (abs($splitSum - 100.0) > 0.01) {
            throw ValidationException::withMessages([
                'data.commission_split_company_pct' => "Commission splits must sum to exactly 100% (currently {$splitSum}%).",
            ]);
        }

        // Inline validation 2: EP Down Payment distribution must sum to 100%
        $dpDist = $state['ep_dp_distribution_json'] ?? [];
        $dpSum = round(collect($dpDist)->sum(fn ($row) => (float) ($row['sales_pct'] ?? 0)), 2);
        if (! empty($dpDist) && abs($dpSum - 100.0) > 0.01) {
            throw ValidationException::withMessages([
                'data.ep_dp_distribution_json' => "EP Down Payment distribution must sum to 100% (currently {$dpSum}%).",
            ]);
        }

        // Inline validation 3: EP Tenure distribution must sum to 100%
        $tenureDist = $state['ep_tenure_distribution_json'] ?? [];
        $tenureSum = round(collect($tenureDist)->sum(fn ($row) => (float) ($row['pct'] ?? 0)), 2);
        if (! empty($tenureDist) && abs($tenureSum - 100.0) > 0.01) {
            throw ValidationException::withMessages([
                'data.ep_tenure_distribution_json' => "EP Tenure distribution must sum to 100% (currently {$tenureSum}%).",
            ]);
        }

        foreach ($state as $key => $value) {
            $settings->set($key, $value);
        }

        Notification::make()
            ->title('System Settings Saved')
            ->body('All rates, splits, bank accounts, and CMS settings have been updated and cache refreshed.')
            ->success()
            ->send();
    }
}
