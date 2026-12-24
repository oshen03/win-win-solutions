<?php

namespace App\Filament\Resources\ProjectReservationResource\Pages;

use App\Filament\Resources\PaymentReceiptResource;
use App\Filament\Resources\ProjectReservationResource;
use App\Models\Customer;
use App\Models\PaymentReceipt;
use App\Models\ProjectLot;
use App\Models\ProjectReservation;
use App\Services\CashierService;
use App\Services\EasyPaymentCalculator;
use App\Services\SystemSettingsService;
use Filament\Forms;
use Filament\Forms\Components\Wizard\Step;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\CreateRecord\Concerns\HasWizard;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;

class CreateProjectReservation extends CreateRecord
{
    use HasWizard;

    protected static string $resource = ProjectReservationResource::class;

    protected static ?string $title = 'New Sale';

    /** @var array<string, mixed>|null */
    protected ?array $pendingAdvanceData = null;

    public function mount(): void
    {
        parent::mount();

        $prefill = [];

        if ($customerId = request()->integer('customer_id')) {
            if (Customer::whereKey($customerId)->exists()) {
                $prefill['customer_id'] = $customerId;
            }
        }

        if ($projectId = request()->integer('project_id')) {
            $prefill['project_id'] = $projectId;
        }

        if ($lotId = request()->integer('lot_id')) {
            $lot = ProjectLot::whereKey($lotId)->where('status', 'Available')->first();
            if ($lot) {
                $prefill['project_id'] = $lot->project_id;
                $prefill['lot_id'] = $lot->id;
                $prefill['land_extent'] = (float) ($lot->lot_extent ?: $lot->extent_pcs);
                $prefill['perch_price'] = (float) ($lot->perch_price ?: $lot->price_per_perch);
            }
        }

        if (! empty($prefill)) {
            $this->form->fill(array_merge($this->data ?? [], $prefill));
        }
    }

    /**
     * @return array<int, Step>
     */
    protected function getSteps(): array
    {
        $settings = app(SystemSettingsService::class);
        $validityDays = max(1, $settings->getInt('reservation_validity_days', 14));
        $bankAccounts = collect($settings->getArray('company_bank_accounts_json', []))
            ->mapWithKeys(function (array $row): array {
                $label = trim(($row['bank_name'] ?? 'Bank') . ' - ' . ($row['account_number'] ?? ''));

                return [$label => $label];
            })
            ->all();

        return [
            // STEP 1: Customer
            Step::make('Customer')
                ->description('Pick an existing customer or quick-add a new buyer')
                ->icon('heroicon-o-user')
                ->schema([
                    Forms\Components\Select::make('customer_id')
                        ->label('Customer')
                        ->relationship('customer', 'full_name')
                        ->getOptionLabelFromRecordUsing(fn (Customer $record): string => "{$record->customer_code} — {$record->full_name} ({$record->nic_or_passport} • {$record->phone_primary})")
                        ->searchable(['customer_code', 'full_name', 'nic_or_passport', 'phone_primary'])
                        ->preload()
                        ->required()
                        ->live()
                        ->placeholder('Search by name, NIC, phone, or customer code...')
                        ->createOptionModalHeading('Quick-Add Customer')
                        ->createOptionForm([
                            Forms\Components\Select::make('title')
                                ->label('Title')
                                ->options(Customer::TITLES)
                                ->default('Mr')
                                ->required(),
                            Forms\Components\TextInput::make('full_name')
                                ->label('Full Name')
                                ->required()
                                ->maxLength(255),
                            Forms\Components\TextInput::make('nic_or_passport')
                                ->label('NIC / Passport')
                                ->required()
                                ->unique('customers', 'nic_or_passport')
                                ->maxLength(40),
                            Forms\Components\TextInput::make('phone_primary')
                                ->label('Phone')
                                ->tel()
                                ->required()
                                ->maxLength(30),
                            Forms\Components\Textarea::make('permanent_address')
                                ->label('Address')
                                ->required()
                                ->rows(2),
                        ])
                        ->columnSpanFull(),

                    Forms\Components\Placeholder::make('customer_preview')
                        ->label('Selected Buyer Summary')
                        ->visible(fn (Get $get): bool => filled($get('customer_id')))
                        ->content(function (Get $get): HtmlString {
                            $customer = Customer::find($get('customer_id'));
                            if (! $customer) {
                                return new HtmlString('');
                            }

                            $name = e($customer->full_name);
                            $code = e((string) $customer->customer_code);
                            $nic = e((string) $customer->nic_or_passport);
                            $phone = e((string) $customer->phone_primary);
                            $address = e((string) $customer->permanent_address);

                            return new HtmlString(
                                "<div class='rounded-lg border border-gray-200 dark:border-white/10 bg-gray-50 dark:bg-white/5 p-3 text-sm'>"
                                . "<div class='font-semibold text-gray-900 dark:text-white'>{$name} <span class='text-xs text-primary-600 font-medium'>({$code})</span></div>"
                                . "<div class='mt-1 text-xs text-gray-600 dark:text-gray-300'>NIC: {$nic} &nbsp;•&nbsp; Phone: {$phone}</div>"
                                . "<div class='mt-0.5 text-xs text-gray-500 dark:text-gray-400'>{$address}</div>"
                                . '</div>'
                            );
                        }),
                ]),

            // STEP 2: Project & Lot
            Step::make('Project & Lot')
                ->description('Choose the project and an available lot')
                ->icon('heroicon-o-squares-2x2')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('project_id')
                        ->label('Project')
                        ->relationship('project', 'name')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function (Get $get, Set $set, $state): void {
                            $currentLotId = $get('lot_id');
                            if ($currentLotId) {
                                $lotProjectId = ProjectLot::where('id', $currentLotId)->value('project_id');
                                if ((int) $lotProjectId !== (int) $state) {
                                    $set('lot_id', null);
                                }
                            }
                            if ($state && empty($get('reservation_code'))) {
                                $set('reservation_code', ProjectReservation::generateNextCode((int) $state));
                            }
                        }),

                    Forms\Components\Select::make('lot_id')
                        ->label('Available Lot')
                        ->options(function (Get $get): array {
                            $projectId = $get('project_id');
                            if (! $projectId) {
                                return [];
                            }

                            return ProjectLot::query()
                                ->where('project_id', $projectId)
                                ->where('status', 'Available')
                                ->orderBy('lot_number')
                                ->get()
                                ->mapWithKeys(fn (ProjectLot $lot): array => [
                                    $lot->id => sprintf(
                                        '%s • %.2f Pcs • Rs. %s/Pc (Total Rs. %s)',
                                        $lot->lot_number,
                                        (float) ($lot->lot_extent ?: $lot->extent_pcs),
                                        number_format((float) ($lot->perch_price ?: $lot->price_per_perch), 0),
                                        number_format((float) ($lot->total_price ?: ((float) ($lot->lot_extent ?: $lot->extent_pcs) * (float) ($lot->perch_price ?: $lot->price_per_perch))), 0)
                                    ),
                                ])
                                ->all();
                        })
                        ->searchable()
                        ->required()
                        ->live()
                        ->helperText('Only Available lots are shown.')
                        ->afterStateUpdated(function (Get $get, Set $set, $state): void {
                            if (! $state || ! ($lot = ProjectLot::find($state))) {
                                return;
                            }
                            $set('land_extent', (float) ($lot->lot_extent ?: $lot->extent_pcs));
                            $set('perch_price', (float) ($lot->perch_price ?: $lot->price_per_perch));
                            ProjectReservationResource::recalculatePricing($get, $set);
                        }),

                    Forms\Components\TextInput::make('reservation_code')
                        ->label('Sale Reference Code')
                        ->default(fn () => ProjectReservation::generateNextCode())
                        ->required()
                        ->unique('project_reservations', 'reservation_code'),

                    Forms\Components\Select::make('sales_division')
                        ->label('Branch / Division')
                        ->options([
                            'Kegalle' => 'Kegalle Division',
                            'Kandy' => 'Kandy Division',
                            'Kurunegala' => 'Kurunegala Division',
                            'Colombo' => 'Colombo Head Office',
                            'Digital' => 'Online / Digital Desk',
                        ])
                        ->default(fn (): string => auth()->user()?->branch ?: 'Kegalle'),

                    Forms\Components\Select::make('sales_officer_id')
                        ->label('Sales Officer')
                        ->relationship('salesOfficer', 'name')
                        ->default(fn () => auth()->id())
                        ->searchable()
                        ->preload()
                        ->columnSpanFull(),
                ]),

            // STEP 3: Price & Payment Plan
            Step::make('Price & Plan')
                ->description('Confirm pricing, taxes, discount, and payment plan')
                ->icon('heroicon-o-calculator')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('land_extent')
                        ->label('Lot Extent (Perches)')
                        ->numeric()
                        ->suffix('Pcs')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set) => ProjectReservationResource::recalculatePricing($get, $set)),

                    Forms\Components\TextInput::make('perch_price')
                        ->label('Price per Perch (Rs.)')
                        ->numeric()
                        ->prefix('Rs.')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set) => ProjectReservationResource::recalculatePricing($get, $set)),

                    Forms\Components\TextInput::make('gross_selling_price')
                        ->label('Gross Price (Rs.)')
                        ->numeric()
                        ->prefix('Rs.')
                        ->readOnly(),

                    Forms\Components\TextInput::make('la_tax_pct')
                        ->label('LA Tax (%)')
                        ->numeric()
                        ->suffix('%')
                        ->default(fn (): float => $settings->getFloat('local_authority_tax_pct', 1.0))
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set) => ProjectReservationResource::recalculatePricing($get, $set)),

                    Forms\Components\TextInput::make('vat_pct')
                        ->label('VAT (%)')
                        ->numeric()
                        ->suffix('%')
                        ->default(fn (): float => $settings->getFloat('vat_rate_pct', 18.0))
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set) => ProjectReservationResource::recalculatePricing($get, $set)),

                    Forms\Components\TextInput::make('other_tax')
                        ->label('Other Tax / Stamp (Rs.)')
                        ->numeric()
                        ->prefix('Rs.')
                        ->default(0)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set) => ProjectReservationResource::recalculatePricing($get, $set)),

                    Forms\Components\TextInput::make('discount_amount')
                        ->label('Discount (Rs.)')
                        ->numeric()
                        ->prefix('Rs.')
                        ->default(0)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set) => ProjectReservationResource::recalculatePricing($get, $set)),

                    Forms\Components\TextInput::make('discount_reason')
                        ->label('Discount Reason')
                        ->placeholder('e.g., Outright cash discount')
                        ->visible(fn (Get $get): bool => (float) ($get('discount_amount') ?? 0) > 0),

                    Forms\Components\TextInput::make('net_selling_price')
                        ->label('Net Selling Price (Rs.)')
                        ->numeric()
                        ->prefix('Rs.')
                        ->readOnly(),

                    Forms\Components\Placeholder::make('discount_approval_notice')
                        ->hiddenLabel()
                        ->visible(fn (Get $get): bool => (float) ($get('discount_amount') ?? 0) > 0)
                        ->columnSpanFull()
                        ->content(new HtmlString(
                            "<div class='rounded-lg border border-warning-300 bg-warning-50 dark:border-warning-500/40 dark:bg-warning-950/40 px-3 py-2 text-xs font-medium text-warning-800 dark:text-warning-200'>"
                            . 'Needs Director or Branch Manager approval before this sale can be confirmed or settled.'
                            . '</div>'
                        )),

                    Forms\Components\Select::make('purchase_mode')
                        ->label('Payment Plan')
                        ->options(ProjectReservation::PURCHASE_MODES)
                        ->default('Outright')
                        ->required()
                        ->live()
                        ->afterStateUpdated(function (Get $get, Set $set, $state): void {
                            if ($state === 'Outright' && (float) $get('down_payment_pct') === 30.0) {
                                $set('down_payment_pct', 100);
                            } elseif ($state === 'Easy_Payment' && (float) $get('down_payment_pct') === 100.0) {
                                $set('down_payment_pct', 30);
                            }
                            ProjectReservationResource::recalculatePricing($get, $set);
                        }),

                    Forms\Components\TextInput::make('down_payment_pct')
                        ->label('Down Payment (%)')
                        ->numeric()
                        ->suffix('%')
                        ->default(fn (): float => $settings->getFloat('default_down_payment_pct', 30.0))
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set) => ProjectReservationResource::recalculatePricing($get, $set)),

                    Forms\Components\TextInput::make('minimum_down_payment')
                        ->label('Minimum Down Payment (Rs.)')
                        ->numeric()
                        ->prefix('Rs.')
                        ->readOnly(),

                    Forms\Components\TextInput::make('non_refundable_deposit')
                        ->label('Standard Advance Fee (Rs.)')
                        ->numeric()
                        ->prefix('Rs.')
                        ->default(fn (): float => $settings->getFloat('default_non_refundable_deposit', 25000.0)),

                    Forms\Components\DatePicker::make('reservation_date')
                        ->label('Booking Date')
                        ->default(now())
                        ->required(),

                    Forms\Components\DatePicker::make('down_payment_due_date')
                        ->label("Hold Expiry ({$validityDays}-Day Validity)")
                        ->default(now()->addDays($validityDays))
                        ->required(),

                    Forms\Components\DatePicker::make('full_payment_due_date')
                        ->label('Settlement Target Date')
                        ->default(now()->addDays(30)),

                    Forms\Components\Placeholder::make('ep_instalment_preview')
                        ->label('Easy Payment Schedule Preview (60 Months)')
                        ->visible(fn (Get $get): bool => $get('purchase_mode') === 'Easy_Payment' && (float) ($get('net_selling_price') ?? 0) > 0)
                        ->columnSpanFull()
                        ->content(function (Get $get): HtmlString {
                            $net = (float) ($get('net_selling_price') ?? 0);
                            $dpPct = (float) ($get('down_payment_pct') ?? 30);
                            $preview = EasyPaymentCalculator::amortize($net, $dpPct, 60);

                            return new HtmlString(
                                "<div class='grid grid-cols-2 sm:grid-cols-4 gap-3 rounded-lg border border-info-300 bg-info-50/70 dark:border-info-500/30 dark:bg-info-950/30 p-3 text-xs'>"
                                . "<div><div class='text-gray-500 dark:text-gray-400'>Loan Principal</div><div class='font-bold text-gray-900 dark:text-white'>Rs. " . number_format($preview['principal_amount'], 2) . '</div></div>'
                                . "<div><div class='text-gray-500 dark:text-gray-400'>Interest ({$preview['interest_rate_pct']}% p.a.)</div><div class='font-bold text-gray-900 dark:text-white'>Rs. " . number_format($preview['total_interest'], 2) . '</div></div>'
                                . "<div><div class='text-gray-500 dark:text-gray-400'>Total Repayable</div><div class='font-bold text-gray-900 dark:text-white'>Rs. " . number_format($preview['total_rentals'], 2) . '</div></div>'
                                . "<div><div class='text-gray-500 dark:text-gray-400'>Est. Monthly Rental</div><div class='font-bold text-primary-600 dark:text-primary-400'>Rs. " . number_format($preview['monthly_rental'], 2) . '/mo</div></div>'
                                . '</div>'
                            );
                        }),

                    Forms\Components\Textarea::make('remarks')
                        ->label('Special Conditions / Notes')
                        ->rows(2)
                        ->columnSpanFull(),
                ]),

            // STEP 4: Advance Payment (Optional)
            Step::make('Advance')
                ->description('Take an advance receipt now or save with a 14-day hold')
                ->icon('heroicon-o-banknotes')
                ->columns(2)
                ->schema([
                    Forms\Components\Placeholder::make('zero_advance_info')
                        ->hiddenLabel()
                        ->columnSpanFull()
                        ->content(new HtmlString(
                            "<div class='rounded-lg border border-gray-200 dark:border-white/10 bg-gray-50 dark:bg-white/5 p-3 text-xs text-gray-700 dark:text-gray-300'>"
                            . "You can save this booking with <strong>zero advance paid</strong> (status: <strong>Booked - Pending Advance</strong>, valid for {$validityDays} days). "
                            . 'When the first payment is recorded through <strong>Take Payment</strong>, the sale automatically moves to <strong>Advance Paid</strong>.'
                            . '</div>'
                        )),

                    Forms\Components\Toggle::make('take_advance_now')
                        ->label('Take advance payment right now (issues official auto-numbered receipt)')
                        ->default(false)
                        ->live()
                        ->visible(fn (): bool => PaymentReceiptResource::canCreate())
                        ->afterStateUpdated(function (Get $get, Set $set, bool $state): void {
                            if ($state && empty($get('advance_amount'))) {
                                $defaultAdvance = (float) ($get('non_refundable_deposit') ?: $get('minimum_down_payment') ?: 0);
                                if ($defaultAdvance > 0) {
                                    $set('advance_amount', $defaultAdvance);
                                }
                            }
                        })
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('advance_amount')
                        ->label('Advance Amount Received (Rs.)')
                        ->numeric()
                        ->prefix('Rs.')
                        ->minValue(1)
                        ->visible(fn (Get $get): bool => (bool) $get('take_advance_now'))
                        ->required(fn (Get $get): bool => (bool) $get('take_advance_now')),

                    Forms\Components\Select::make('advance_payment_method')
                        ->label('Payment Method')
                        ->options(PaymentReceipt::PAYMENT_METHODS)
                        ->default('Cash')
                        ->live()
                        ->visible(fn (Get $get): bool => (bool) $get('take_advance_now'))
                        ->required(fn (Get $get): bool => (bool) $get('take_advance_now')),

                    Forms\Components\Select::make('advance_bank_account_label')
                        ->label('Company Bank Account')
                        ->options($bankAccounts)
                        ->searchable()
                        ->visible(fn (Get $get): bool => (bool) $get('take_advance_now') && in_array($get('advance_payment_method'), ['Bank_Transfer', 'Cheque', 'Card'], true)),

                    Forms\Components\TextInput::make('advance_bank_reference')
                        ->label('Bank Slip / Transfer Ref')
                        ->visible(fn (Get $get): bool => (bool) $get('take_advance_now') && in_array($get('advance_payment_method'), ['Bank_Transfer', 'Card'], true)),

                    Forms\Components\TextInput::make('advance_cheque_no')
                        ->label('Cheque No')
                        ->visible(fn (Get $get): bool => (bool) $get('take_advance_now') && $get('advance_payment_method') === 'Cheque')
                        ->required(fn (Get $get): bool => (bool) $get('take_advance_now') && $get('advance_payment_method') === 'Cheque'),

                    Forms\Components\TextInput::make('advance_bank_name')
                        ->label('Cheque Bank Name')
                        ->visible(fn (Get $get): bool => (bool) $get('take_advance_now') && $get('advance_payment_method') === 'Cheque')
                        ->required(fn (Get $get): bool => (bool) $get('take_advance_now') && $get('advance_payment_method') === 'Cheque'),

                    Forms\Components\TextInput::make('advance_branch_name')
                        ->label('Cheque Branch')
                        ->visible(fn (Get $get): bool => (bool) $get('take_advance_now') && $get('advance_payment_method') === 'Cheque'),

                    Forms\Components\DatePicker::make('advance_cheque_date')
                        ->label('Cheque Date')
                        ->default(now())
                        ->visible(fn (Get $get): bool => (bool) $get('take_advance_now') && $get('advance_payment_method') === 'Cheque')
                        ->required(fn (Get $get): bool => (bool) $get('take_advance_now') && $get('advance_payment_method') === 'Cheque'),
                ]),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->pendingAdvanceData = [
            'take_advance_now' => (bool) ($data['take_advance_now'] ?? false),
            'amount' => (float) ($data['advance_amount'] ?? 0),
            'payment_method' => (string) ($data['advance_payment_method'] ?? 'Cash'),
            'bank_account_label' => $data['advance_bank_account_label'] ?? null,
            'bank_reference' => $data['advance_bank_reference'] ?? null,
            'cheque_no' => $data['advance_cheque_no'] ?? null,
            'bank_name' => $data['advance_bank_name'] ?? null,
            'branch_name' => $data['advance_branch_name'] ?? null,
            'cheque_date' => $data['advance_cheque_date'] ?? null,
        ];

        foreach ([
            'take_advance_now',
            'advance_amount',
            'advance_payment_method',
            'advance_bank_account_label',
            'advance_bank_reference',
            'advance_cheque_no',
            'advance_bank_name',
            'advance_branch_name',
            'advance_cheque_date',
        ] as $virtualField) {
            unset($data[$virtualField]);
        }

        // Enforce system-driven booking state & receipt-derived paid totals
        $data['status'] = 'Booked_Pending_Advance';
        $data['down_payment_paid'] = 0;
        $data['current_payment'] = 0;

        if (! empty($data['customer_id']) && ($customer = Customer::find($data['customer_id']))) {
            $data['customer_name'] = $customer->full_name;
            $data['customer_nic'] = $customer->nic_or_passport;
            $data['customer_phone'] = $customer->phone_primary;
            $data['customer_email'] = $customer->email;
            $data['customer_address'] = $customer->permanent_address;
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        /** @var ProjectReservation $reservation */
        $reservation = $this->getRecord();

        if (
            $this->pendingAdvanceData
            && $this->pendingAdvanceData['take_advance_now']
            && $this->pendingAdvanceData['amount'] > 0
            && PaymentReceiptResource::canCreate()
        ) {
            $receipt = app(CashierService::class)->recordReceipt([
                'receipt_type' => 'Reservation_Deposit',
                'project_reservation_id' => $reservation->id,
                'project_id' => $reservation->project_id,
                'customer_id' => $reservation->customer_id,
                'payer_name' => $reservation->customer_name,
                'payer_nic' => $reservation->customer_nic,
                'payer_phone' => $reservation->customer_phone,
                'amount' => $this->pendingAdvanceData['amount'],
                'payment_method' => $this->pendingAdvanceData['payment_method'],
                'bank_account_label' => $this->pendingAdvanceData['bank_account_label'],
                'bank_reference' => $this->pendingAdvanceData['bank_reference'],
                'cheque_no' => $this->pendingAdvanceData['cheque_no'],
                'bank_name' => $this->pendingAdvanceData['bank_name'],
                'branch_name' => $this->pendingAdvanceData['branch_name'],
                'cheque_date' => $this->pendingAdvanceData['cheque_date'],
                'received_by_id' => auth()->id(),
            ]);

            Notification::make()
                ->title("Advance Receipt {$receipt->receipt_no} Issued")
                ->body('Rs. ' . number_format((float) $receipt->amount, 2) . ' recorded. Sale status updated automatically.')
                ->success()
                ->send();
        }
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }
}
