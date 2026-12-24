<?php

namespace App\Filament\Pages;

use App\Filament\Resources\PaymentReceiptResource;
use App\Models\EasyPaymentSchedule;
use App\Models\PaymentReceipt;
use App\Models\ProjectReservation;
use App\Services\CashierService;
use App\Services\PaymentReceiptPdfService;
use App\Services\SystemSettingsService;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class TakePaymentPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationGroup = 'Collect';

    protected static ?string $slug = 'take-payment';

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Take Payment';

    protected static ?string $title = 'Take Payment';

    protected static ?int $navigationSort = 0;

    protected static string $view = 'filament.pages.take-payment-page';

    public string $search = '';

    public ?int $selectedReservationId = null;

    public ?int $lastReceiptId = null;

    /** @var array<string, mixed>|null */
    public ?array $paymentData = [];

    public static function canAccess(): bool
    {
        return PaymentReceiptResource::canCreate();
    }

    public function mount(): void
    {
        if ($reservationId = request()->integer('reservation_id')) {
            if (ProjectReservation::whereKey($reservationId)->exists()) {
                $this->selectReservation($reservationId);

                return;
            }
        }

        if ($customerId = request()->integer('customer_id')) {
            $firstOpen = ProjectReservation::query()
                ->salesContracts()
                ->where('customer_id', $customerId)
                ->whereNotIn('status', ['Cancelled', 'Resold'])
                ->latest('id')
                ->first();

            if ($firstOpen) {
                $this->search = (string) ($firstOpen->customer_nic ?: $firstOpen->customer_name);
                $this->selectReservation($firstOpen->id);

                return;
            }
        }

        $this->paymentForm->fill([
            'receipt_date' => now()->toDateString(),
            'payment_method' => 'Cash',
        ]);
    }

    protected function getForms(): array
    {
        return ['paymentForm'];
    }

    public function selectReservation(int $reservationId): void
    {
        $reservation = ProjectReservation::with(['project', 'lot', 'customer', 'easyPaymentSchedule'])
            ->find($reservationId);

        if (! $reservation) {
            return;
        }

        $this->selectedReservationId = $reservation->id;
        $this->lastReceiptId = null;

        $detectedType = $this->detectReceiptType($reservation);
        $suggestedAmount = $this->suggestAmountDue($reservation, $detectedType);

        $this->paymentForm->fill([
            'receipt_date' => now()->toDateString(),
            'receipt_type' => $detectedType,
            'amount' => $suggestedAmount > 0 ? $suggestedAmount : null,
            'payment_method' => 'Cash',
            'bank_account_label' => null,
            'bank_reference' => null,
            'cheque_no' => null,
            'bank_name' => null,
            'branch_name' => null,
            'cheque_date' => now()->toDateString(),
            'notes' => null,
        ]);
    }

    public function clearSelection(): void
    {
        $this->selectedReservationId = null;
        $this->lastReceiptId = null;
    }

    /**
     * @return Collection<int, ProjectReservation>
     */
    public function getMatchingAccountsProperty(): Collection
    {
        $q = trim($this->search);

        return ProjectReservation::query()
            ->salesContracts()
            ->with(['project', 'lot', 'customer', 'easyPaymentSchedule'])
            ->whereNotIn('status', ['Cancelled', 'Resold'])
            ->when($q !== '', function (Builder $query) use ($q): void {
                $like = '%' . $q . '%';
                $query->where(function (Builder $sub) use ($like): void {
                    $sub->where('reservation_code', 'like', $like)
                        ->orWhere('customer_name', 'like', $like)
                        ->orWhere('customer_nic', 'like', $like)
                        ->orWhere('customer_phone', 'like', $like)
                        ->orWhereHas('customer', fn (Builder $c) => $c->where('customer_code', 'like', $like))
                        ->orWhereHas('lot', fn (Builder $l) => $l->where('lot_number', 'like', $like))
                        ->orWhereHas('easyPaymentSchedule', fn (Builder $s) => $s->where('loan_number', 'like', $like));
                });
            })
            ->latest('id')
            ->limit(12)
            ->get();
    }

    public function getSelectedReservationProperty(): ?ProjectReservation
    {
        if (! $this->selectedReservationId) {
            return null;
        }

        return ProjectReservation::with(['project', 'lot', 'customer', 'easyPaymentSchedule'])
            ->find($this->selectedReservationId);
    }

    public function getLastReceiptProperty(): ?PaymentReceipt
    {
        if (! $this->lastReceiptId) {
            return null;
        }

        return PaymentReceipt::with(['reservation', 'project', 'customer'])->find($this->lastReceiptId);
    }

    public function paymentForm(Form $form): Form
    {
        $settings = app(SystemSettingsService::class);
        $bankAccounts = collect($settings->getArray('company_bank_accounts_json', []))
            ->mapWithKeys(function (array $row): array {
                $label = trim(($row['bank_name'] ?? 'Bank') . ' - ' . ($row['account_number'] ?? ''));

                return [$label => $label];
            })
            ->all();

        return $form
            ->schema([
                Forms\Components\Section::make('Payment Details')
                    ->description('An official receipt number is generated automatically on save.')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Select::make('receipt_type')
                            ->label('Payment For')
                            ->options([
                                'Reservation_Deposit' => 'Advance / Down Payment',
                                'Outright_Settlement' => 'Outright Settlement',
                                'EP_Rental' => 'Easy Payment Instalment',
                                'Legal_Survey_Fee' => 'Legal & Survey Fee',
                                'Other' => 'Other Payment',
                            ])
                            ->required(),

                        Forms\Components\TextInput::make('amount')
                            ->label('Amount Received (Rs.)')
                            ->numeric()
                            ->prefix('Rs.')
                            ->minValue(1)
                            ->required(),

                        Forms\Components\DatePicker::make('receipt_date')
                            ->label('Payment Date')
                            ->default(now())
                            ->required(),

                        Forms\Components\Select::make('payment_method')
                            ->label('Payment Method')
                            ->options(PaymentReceipt::PAYMENT_METHODS)
                            ->default('Cash')
                            ->required()
                            ->live(),

                        Forms\Components\Select::make('bank_account_label')
                            ->label('Company Bank Account')
                            ->options($bankAccounts)
                            ->searchable()
                            ->visible(fn (Get $get): bool => in_array($get('payment_method'), ['Bank_Transfer', 'Cheque', 'Card'], true)),

                        Forms\Components\TextInput::make('bank_reference')
                            ->label('Bank Slip / Reference')
                            ->visible(fn (Get $get): bool => in_array($get('payment_method'), ['Bank_Transfer', 'Card'], true)),

                        Forms\Components\TextInput::make('cheque_no')
                            ->label('Cheque No')
                            ->visible(fn (Get $get): bool => $get('payment_method') === 'Cheque')
                            ->required(fn (Get $get): bool => $get('payment_method') === 'Cheque'),

                        Forms\Components\TextInput::make('bank_name')
                            ->label('Cheque Bank')
                            ->visible(fn (Get $get): bool => $get('payment_method') === 'Cheque')
                            ->required(fn (Get $get): bool => $get('payment_method') === 'Cheque'),

                        Forms\Components\TextInput::make('branch_name')
                            ->label('Cheque Branch')
                            ->visible(fn (Get $get): bool => $get('payment_method') === 'Cheque'),

                        Forms\Components\DatePicker::make('cheque_date')
                            ->label('Cheque Date')
                            ->default(now())
                            ->visible(fn (Get $get): bool => $get('payment_method') === 'Cheque')
                            ->required(fn (Get $get): bool => $get('payment_method') === 'Cheque'),

                        Forms\Components\Textarea::make('notes')
                            ->label('Remarks (Optional)')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('paymentData');
    }

    public function submitPayment(): void
    {
        $reservation = $this->selectedReservation;
        if (! $reservation) {
            Notification::make()->title('Select an account first')->warning()->send();

            return;
        }

        $data = $this->paymentForm->getState();

        $receipt = app(CashierService::class)->recordReceipt([
            'receipt_date' => $data['receipt_date'],
            'receipt_type' => $data['receipt_type'],
            'project_reservation_id' => $reservation->id,
            'project_id' => $reservation->project_id,
            'customer_id' => $reservation->customer_id,
            'payer_name' => $reservation->customer_name,
            'payer_nic' => $reservation->customer_nic,
            'payer_phone' => $reservation->customer_phone,
            'amount' => (float) $data['amount'],
            'payment_method' => $data['payment_method'],
            'bank_account_label' => $data['bank_account_label'] ?? null,
            'bank_reference' => $data['bank_reference'] ?? null,
            'cheque_no' => $data['cheque_no'] ?? null,
            'bank_name' => $data['bank_name'] ?? null,
            'branch_name' => $data['branch_name'] ?? null,
            'cheque_date' => $data['cheque_date'] ?? null,
            'notes' => $data['notes'] ?? null,
            'received_by_id' => auth()->id(),
        ]);

        $this->lastReceiptId = $receipt->id;

        $reservation->refresh();
        $nextType = $this->detectReceiptType($reservation);
        $nextSuggested = $this->suggestAmountDue($reservation, $nextType);

        $this->paymentForm->fill([
            'receipt_date' => now()->toDateString(),
            'receipt_type' => $nextType,
            'amount' => $nextSuggested > 0 ? $nextSuggested : null,
            'payment_method' => 'Cash',
            'notes' => null,
        ]);

        Notification::make()
            ->title("Receipt {$receipt->receipt_no} Recorded")
            ->body('Rs. ' . number_format((float) $receipt->amount, 2) . ' (' . str_replace('_', ' ', (string) $receipt->status) . ')')
            ->success()
            ->send();
    }

    public function downloadLastReceipt()
    {
        $receipt = $this->lastReceipt;
        if (! $receipt) {
            return null;
        }

        return PaymentReceiptPdfService::download($receipt);
    }

    public function detectReceiptType(ProjectReservation $reservation): string
    {
        if (
            $reservation->purchase_mode === 'Easy_Payment'
            && $reservation->easyPaymentSchedule instanceof EasyPaymentSchedule
            && $reservation->easyPaymentSchedule->status === 'Active'
        ) {
            return 'EP_Rental';
        }

        if (in_array($reservation->status, ['Booked_Pending_Advance', 'Advance_Paid', 'Pending'], true)) {
            $paid = $reservation->total_paid_effective;
            if ((float) $reservation->minimum_down_payment > 0 && $paid < (float) $reservation->minimum_down_payment) {
                return 'Reservation_Deposit';
            }
        }

        return 'Outright_Settlement';
    }

    public function suggestAmountDue(ProjectReservation $reservation, string $receiptType): float
    {
        if ($receiptType === 'EP_Rental' && ($schedule = $reservation->easyPaymentSchedule)) {
            $arrears = RecoveryWorkbenchPage::computeScheduleArrears($schedule);
            if ($arrears['overdue_amount'] > 0) {
                return round($arrears['overdue_amount'] + $arrears['delay_interest_accrued'], 2);
            }

            return round((float) $schedule->monthly_rental, 2);
        }

        if ($receiptType === 'Reservation_Deposit') {
            $paid = $reservation->total_paid_effective;
            if ($paid <= 0 && (float) $reservation->non_refundable_deposit > 0) {
                return round((float) $reservation->non_refundable_deposit, 2);
            }

            return round(max(0.0, (float) $reservation->minimum_down_payment - $paid), 2);
        }

        return $reservation->balance_remaining;
    }
}
