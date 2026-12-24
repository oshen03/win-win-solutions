<?php

namespace App\Filament\Pages;

use App\Models\CustomerLetter;
use App\Models\EasyPaymentSchedule;
use App\Models\LoanRepaymentEntry;
use App\Models\RecoveryLog;
use App\Services\CustomerLetterPdfService;
use App\Services\EasyPaymentCalculator;
use App\Services\SystemSettingsService;
use App\Support\RoleAccess;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class RecoveryWorkbenchPage extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationGroup = 'Collect';

    protected static ?string $slug = 'recovery-workbench';

    protected static ?string $navigationIcon = 'heroicon-o-phone';

    protected static ?string $navigationLabel = 'Overdue & Follow-up';

    protected static ?string $title = 'Overdue & Follow-up';

    protected static ?int $navigationSort = 3;

    protected static string $view = 'filament.pages.recovery-workbench-page';

    public static function canAccess(): bool
    {
        return RoleAccess::hasAny(auth()->user(), RoleAccess::combine(RoleAccess::MANAGEMENT, RoleAccess::CASHIER));
    }

    public string $bucketFilter = 'all';

    public function setBucketFilter(string $bucket): void
    {
        $this->bucketFilter = $bucket;
        $this->resetTable();
    }

    /**
     * Classify overdue Easy Payment accounts into 1-30, 31-60, 61-90, and 90+ day buckets.
     *
     * @return array<string, mixed>
     */
    public static function summarizeOverdueBuckets(): array
    {
        $today = now()->startOfDay();
        $buckets = [
            '1-30' => ['count' => 0, 'amount' => 0.0],
            '31-60' => ['count' => 0, 'amount' => 0.0],
            '61-90' => ['count' => 0, 'amount' => 0.0],
            '90+' => ['count' => 0, 'amount' => 0.0],
        ];

        $schedules = EasyPaymentSchedule::query()
            ->where('status', 'Active')
            ->with(['repaymentEntries' => fn ($q) => $q->whereIn('status', ['Pending', 'Partial'])->whereDate('due_date', '<', $today)])
            ->get();

        foreach ($schedules as $schedule) {
            $metrics = self::computeScheduleArrears($schedule, $today);
            if ($metrics['days_overdue'] <= 0 || ! $metrics['bucket']) {
                continue;
            }
            $buckets[$metrics['bucket']]['count']++;
            $buckets[$metrics['bucket']]['amount'] = round($buckets[$metrics['bucket']]['amount'] + $metrics['overdue_amount'], 2);
        }

        return $buckets;
    }

    /**
     * Compute overdue metrics, aging bucket, and delay interest accrued for an EP schedule.
     *
     * @return array{days_overdue: int, bucket: ?string, overdue_amount: float, delay_interest_accrued: float}
     */
    public static function computeScheduleArrears(EasyPaymentSchedule $schedule, ?Carbon $asOf = null): array
    {
        $asOf = ($asOf ?? now())->copy()->startOfDay();
        $overdueEntries = $schedule->repaymentEntries()
            ->whereIn('status', ['Pending', 'Partial'])
            ->whereDate('due_date', '<', $asOf->toDateString())
            ->orderBy('due_date')
            ->get();

        if ($overdueEntries->isEmpty()) {
            return [
                'days_overdue' => 0,
                'bucket' => null,
                'overdue_amount' => 0.0,
                'delay_interest_accrued' => 0.0,
            ];
        }

        $oldestDue = Carbon::parse($overdueEntries->first()->due_date)->startOfDay();
        $daysOverdue = max(1, (int) $oldestDue->diffInDays($asOf));
        $penaltyRate = (float) ($schedule->delay_interest_rate_pct ?: app(SystemSettingsService::class)->getFloat('ep_delay_interest_monthly_pct', 2.0));

        $overdueAmount = 0.0;
        $delayAccrued = 0.0;

        foreach ($overdueEntries as $entry) {
            $unpaid = max(0.0, round((float) $entry->scheduled_rental - ((float) $entry->capital_paid + (float) $entry->interest_paid), 2));
            $overdueAmount += $unpaid;
            $entryDays = max(1, (int) Carbon::parse($entry->due_date)->startOfDay()->diffInDays($asOf));
            $delayAccrued += EasyPaymentCalculator::calculateDelayPenalty($unpaid, $entryDays, $penaltyRate);
        }

        $bucket = match (true) {
            $daysOverdue <= 30 => '1-30',
            $daysOverdue <= 60 => '31-60',
            $daysOverdue <= 90 => '61-90',
            default => '90+',
        };

        return [
            'days_overdue' => $daysOverdue,
            'bucket' => $bucket,
            'overdue_amount' => round($overdueAmount, 2),
            'delay_interest_accrued' => round($delayAccrued, 2),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(function (): Builder {
                $today = now()->startOfDay();

                $matchingIds = EasyPaymentSchedule::query()
                    ->where('status', 'Active')
                    ->get()
                    ->filter(function (EasyPaymentSchedule $s) use ($today): bool {
                        $m = self::computeScheduleArrears($s, $today);
                        if ($m['days_overdue'] <= 0) {
                            return false;
                        }

                        return $this->bucketFilter === 'all' || $m['bucket'] === $this->bucketFilter;
                    })
                    ->pluck('id')
                    ->all();

                return EasyPaymentSchedule::query()
                    ->with(['reservation', 'customer', 'recoveryLogs'])
                    ->whereIn('id', empty($matchingIds) ? [-1] : $matchingIds);
            })
            ->columns([
                Tables\Columns\TextColumn::make('loan_number')
                    ->label('Loan Account')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('customer_display')
                    ->label('Customer')
                    ->state(fn (EasyPaymentSchedule $r): string => $r->customer?->full_name ?? $r->reservation?->customer_name ?? 'N/A'),
                Tables\Columns\TextColumn::make('bucket')
                    ->label('Aging Bucket')
                    ->badge()
                    ->state(fn (EasyPaymentSchedule $r): string => (self::computeScheduleArrears($r)['bucket'] ?? '0') . ' Days')
                    ->color(fn (string $state): string => match (true) {
                        str_starts_with($state, '90+') => 'danger',
                        str_starts_with($state, '61-90') => 'warning',
                        str_starts_with($state, '31-60') => 'info',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('overdue_amount')
                    ->label('Overdue Amount')
                    ->state(fn (EasyPaymentSchedule $r): float => self::computeScheduleArrears($r)['overdue_amount'])
                    ->money('LKR')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('delay_interest')
                    ->label('Delay Int. Accrued')
                    ->state(fn (EasyPaymentSchedule $r): float => self::computeScheduleArrears($r)['delay_interest_accrued'])
                    ->money('LKR'),
                Tables\Columns\TextColumn::make('last_contact')
                    ->label('Last Contact & Promise')
                    ->state(function (EasyPaymentSchedule $r): string {
                        $latest = $r->recoveryLogs->first();
                        if (! $latest) {
                            return 'No contact logged';
                        }

                        $date = $latest->created_at?->format('d M Y');
                        $outcome = RecoveryLog::OUTCOMES[$latest->outcome] ?? $latest->outcome;
                        $ptp = $latest->promised_date ? ' (PTP: ' . $latest->promised_date->format('d M') . ')' : '';

                        return "{$date} — {$outcome}{$ptp}";
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('take_payment')
                    ->label('Take Payment')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->visible(fn (EasyPaymentSchedule $record): bool => TakePaymentPage::canAccess() && (bool) $record->reservation_id)
                    ->url(fn (EasyPaymentSchedule $record): string => TakePaymentPage::getUrl(['reservation_id' => $record->reservation_id])),
                Tables\Actions\Action::make('log_recovery_call')
                    ->label('Log Recovery Call')
                    ->icon('heroicon-o-phone')
                    ->color('primary')
                    ->form([
                        Forms\Components\Select::make('contact_method')
                            ->options(RecoveryLog::CONTACT_METHODS)
                            ->default('Call')
                            ->required(),
                        Forms\Components\Select::make('outcome')
                            ->options(RecoveryLog::OUTCOMES)
                            ->default('Promised_To_Pay')
                            ->required(),
                        Forms\Components\TextInput::make('promised_amount')
                            ->label('Promised Amount (LKR)')
                            ->numeric()
                            ->prefix('Rs.'),
                        Forms\Components\DatePicker::make('promised_date')
                            ->label('Promised Payment Date'),
                        Forms\Components\DatePicker::make('next_follow_up_date')
                            ->label('Next Follow-Up Date')
                            ->default(now()->addDays(3)),
                        Forms\Components\Textarea::make('notes')
                            ->rows(2)
                            ->required(),
                    ])
                    ->action(function (EasyPaymentSchedule $record, array $data): void {
                        RecoveryLog::create([
                            'easy_payment_schedule_id' => $record->id,
                            'project_reservation_id' => $record->reservation_id,
                            'customer_id' => $record->customer_id ?? $record->reservation?->customer_id,
                            'logged_by_id' => auth()->id(),
                            'contact_method' => $data['contact_method'],
                            'outcome' => $data['outcome'],
                            'promised_amount' => $data['promised_amount'] ?? null,
                            'promised_date' => $data['promised_date'] ?? null,
                            'next_follow_up_date' => $data['next_follow_up_date'] ?? null,
                            'notes' => $data['notes'],
                        ]);

                        Notification::make()->title('Recovery Log Saved')->success()->send();
                    }),
                Tables\Actions\Action::make('send_sms_reminder')
                    ->label('Send SMS Reminder')
                    ->icon('heroicon-o-phone')
                    ->color('info')
                    ->requiresConfirmation()
                    ->action(function (EasyPaymentSchedule $record): void {
                        $arrears = self::computeScheduleArrears($record);
                        $customer = $record->customer;
                        $res = $record->reservation;
                        $phone = $customer?->phone_primary ?? $res?->customer_phone;
                        $name = $customer?->full_name ?? $res?->customer_name ?? 'Valued Customer';

                        app(\App\Services\NotificationDispatchService::class)->sendSmsFromTemplate(
                            eventType: 'ep_reminder',
                            templateKey: 'sms_template_ep_reminder',
                            defaultTemplate: 'Dear {customer_name}, your Easy Payment instalment of Rs. {amount} ({lot_no}) is overdue. Balance: Rs. {balance}. - Win Win Solutions',
                            recipientPhone: $phone,
                            recipientName: $name,
                            placeholders: [
                                'customer_name' => $name,
                                'amount' => number_format($arrears['overdue_amount'], 2),
                                'lot_no' => $record->loan_number ?? '',
                                'due_date' => now()->format('d M Y'),
                                'balance' => number_format((float) $record->outstanding_balance, 2),
                            ],
                            notifiable: $record,
                            toggleKey: 'notify_on_ep_reminder'
                        );

                        Notification::make()->title("SMS Reminder Dispatched for {$record->loan_number}")->success()->send();
                    }),
                Tables\Actions\Action::make('send_1st_reminder')
                    ->label('1st Reminder')
                    ->icon('heroicon-o-envelope-open')
                    ->color('warning')
                    ->action(fn (EasyPaymentSchedule $record) => $this->issueRecoveryLetter($record, '1st_Reminder')),
                Tables\Actions\Action::make('send_2nd_reminder')
                    ->label('2nd Reminder')
                    ->icon('heroicon-o-envelope-open')
                    ->color('warning')
                    ->action(fn (EasyPaymentSchedule $record) => $this->issueRecoveryLetter($record, '2nd_Reminder')),
                Tables\Actions\Action::make('issue_not')
                    ->label('Final Notice')
                    ->icon('heroicon-o-scale')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(fn (EasyPaymentSchedule $record) => $this->issueRecoveryLetter($record, 'Notice_Of_Termination')),
            ]);
    }

    protected function issueRecoveryLetter(EasyPaymentSchedule $schedule, string $letterType)
    {
        $letter = CustomerLetter::create([
            'reservation_id' => $schedule->reservation_id,
            'customer_id' => $schedule->customer_id ?? $schedule->reservation?->customer_id,
            'letter_type' => $letterType,
            'issued_by_id' => auth()->id(),
            'generated_at' => now(),
        ]);

        return CustomerLetterPdfService::generateAndDownload($letter);
    }
}
