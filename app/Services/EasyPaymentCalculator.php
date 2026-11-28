<?php

namespace App\Services;

use App\Models\EasyPaymentSchedule;
use App\Models\LoanRepaymentEntry;
use App\Models\ProjectReservation;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EasyPaymentCalculator
{
    /**
     * Exact 5-Year Principal and Interest Distribution Ratios
     * Derived from Win Win Solutions standard financial feasibility model.
     */
    const PRINCIPAL_RATIOS_5Y = [
        1 => 0.5183333333, // Year 1 capital recovery
        2 => 0.2183333333, // Year 2
        3 => 0.1183333333, // Year 3
        4 => 0.0850000000, // Year 4
        5 => 0.0600000000, // Year 5
    ];

    const INTEREST_RATIOS_5Y = [
        1 => 0.3269230769, // Year 1 interest income
        2 => 0.2445054945, // Year 2
        3 => 0.1785714286, // Year 3
        4 => 0.1428571429, // Year 4
        5 => 0.1071428571, // Year 5
    ];

    /**
     * Compute amortization schedule, monthly rental, and annual breakdowns.
     */
    public static function amortize(
        float $totalAmount,
        ?float $downPaymentPct = null,
        int $tenureMonths = 60,
        ?float $interestRatePct = null
    ): array {
        $settings = app(SystemSettingsService::class);
        $downPaymentPct = $downPaymentPct ?? $settings->getFloat('default_down_payment_pct', 30.0);
        $interestRatePct = $interestRatePct ?? $settings->getFloat('ep_default_annual_interest_pct', 18.0);

        $downPaymentAmount = round($totalAmount * ($downPaymentPct / 100), 2);
        $principalAmount = round($totalAmount - $downPaymentAmount, 2);

        $interestMultiplier = ($interestRatePct / 100) * ($tenureMonths / 12) * 0.404444;
        if ($tenureMonths == 60) {
            $interestMultiplier = 0.364000;
        }

        $totalInterest = round($principalAmount * $interestMultiplier, 2);
        $totalRentals = round($principalAmount + $totalInterest, 2);
        $monthlyRental = $tenureMonths > 0 ? round($totalRentals / $tenureMonths, 2) : 0.0;

        $yearly = [];
        for ($y = 1; $y <= 5; $y++) {
            if ($y <= ceil($tenureMonths / 12)) {
                $pRatio = self::PRINCIPAL_RATIOS_5Y[$y] ?? 0.0;
                $iRatio = self::INTEREST_RATIOS_5Y[$y] ?? 0.0;

                $yearlyPrincipal = round($principalAmount * $pRatio, 2);
                $yearlyInterest = round($totalInterest * $iRatio, 2);
            } else {
                $yearlyPrincipal = 0.0;
                $yearlyInterest = 0.0;
            }

            $yearly[$y] = [
                'year' => $y,
                'principal' => $yearlyPrincipal,
                'interest' => $yearlyInterest,
                'total_rental' => round($yearlyPrincipal + $yearlyInterest, 2),
                'real_estate_income' => $y === 1 ? $downPaymentAmount : 0.0,
                'total_income' => round(($y === 1 ? $downPaymentAmount : 0.0) + $yearlyPrincipal + $yearlyInterest, 2),
            ];
        }

        return [
            'total_amount' => $totalAmount,
            'down_payment_pct' => $downPaymentPct,
            'down_payment_amount' => $downPaymentAmount,
            'principal_amount' => $principalAmount,
            'tenure_months' => $tenureMonths,
            'interest_rate_pct' => $interestRatePct,
            'total_interest' => $totalInterest,
            'total_rentals' => $totalRentals,
            'monthly_rental' => $monthlyRental,
            'yearly' => $yearly,
        ];
    }

    /**
     * Create or fetch an EasyPaymentSchedule and its monthly instalment ledger for a reservation.
     */
    public static function initializeLoanAccountForReservation(
        ProjectReservation $reservation,
        int $tenureMonths = 60,
        ?float $interestRatePct = null,
        ?Carbon $startDate = null
    ): EasyPaymentSchedule {
        $existing = EasyPaymentSchedule::where('reservation_id', $reservation->id)->first();
        if ($existing) {
            return $existing;
        }

        $settings = app(SystemSettingsService::class);
        $interestRatePct = $interestRatePct ?? $settings->getFloat('ep_default_annual_interest_pct', 18.0);

        $totalAmount = (float) ($reservation->net_selling_price > 0
            ? $reservation->net_selling_price
            : $reservation->gross_selling_price);
        $downPaymentPct = (float) ($reservation->down_payment_pct ?: $settings->getFloat('default_down_payment_pct', 30.0));

        $amortized = self::amortize($totalAmount, $downPaymentPct, $tenureMonths, $interestRatePct);
        $start = $startDate ?? ($reservation->reservation_date ? Carbon::parse($reservation->reservation_date) : now());
        $loanNumber = 'LN-' . ($reservation->reservation_code ?: ('RES' . str_pad((string) $reservation->id, 5, '0', STR_PAD_LEFT)));

        $schedule = EasyPaymentSchedule::create([
            'loan_number' => $loanNumber,
            'project_id' => $reservation->project_id,
            'lot_id' => $reservation->lot_id,
            'reservation_id' => $reservation->id,
            'customer_id' => $reservation->customer_id,
            'plan_name' => "Easy Payment ({$tenureMonths} Months)",
            'down_payment_pct' => $downPaymentPct,
            'tenure_months' => $tenureMonths,
            'interest_rate_pct' => $interestRatePct,
            'total_amount' => $amortized['total_amount'],
            'down_payment_amount' => $amortized['down_payment_amount'],
            'principal_amount' => $amortized['principal_amount'],
            'total_interest' => $amortized['total_interest'],
            'monthly_rental' => $amortized['monthly_rental'],
            'start_date' => $start->toDateString(),
            'delay_interest_rate_pct' => $settings->getFloat('ep_delay_interest_monthly_pct', 2.0),
            'status' => 'Active',
            'year_1_principal' => $amortized['yearly'][1]['principal'],
            'year_1_interest' => $amortized['yearly'][1]['interest'],
            'year_2_principal' => $amortized['yearly'][2]['principal'],
            'year_2_interest' => $amortized['yearly'][2]['interest'],
            'year_3_principal' => $amortized['yearly'][3]['principal'],
            'year_3_interest' => $amortized['yearly'][3]['interest'],
            'year_4_principal' => $amortized['yearly'][4]['principal'],
            'year_4_interest' => $amortized['yearly'][4]['interest'],
            'year_5_principal' => $amortized['yearly'][5]['principal'],
            'year_5_interest' => $amortized['yearly'][5]['interest'],
        ]);

        self::generateMonthlyInstalments($schedule, $start);

        return $schedule->fresh('repaymentEntries');
    }

    /**
     * Generate scheduled monthly LoanRepaymentEntry rows for an EasyPaymentSchedule.
     */
    public static function generateMonthlyInstalments(
        EasyPaymentSchedule $schedule,
        ?Carbon $startDate = null
    ): Collection {
        if ($schedule->repaymentEntries()->exists()) {
            return $schedule->repaymentEntries()->orderBy('instalment_number')->get();
        }

        $tenure = max(1, (int) $schedule->tenure_months);
        $start = $startDate ?? ($schedule->start_date ? Carbon::parse($schedule->start_date) : now());

        $totalPrincipal = (float) $schedule->principal_amount;
        $totalInterest = (float) $schedule->total_interest;

        $baseCapital = round($totalPrincipal / $tenure, 2);
        $baseInterest = round($totalInterest / $tenure, 2);

        $capitalAccum = 0.0;
        $interestAccum = 0.0;
        $rows = [];

        for ($i = 1; $i <= $tenure; $i++) {
            $isLast = ($i === $tenure);
            $cap = $isLast ? round($totalPrincipal - $capitalAccum, 2) : $baseCapital;
            $int = $isLast ? round($totalInterest - $interestAccum, 2) : $baseInterest;

            $capitalAccum += $cap;
            $interestAccum += $int;

            $rows[] = [
                'easy_payment_schedule_id' => $schedule->id,
                'loan_account_id' => $schedule->reservation_id,
                'instalment_number' => $i,
                'scheduled_rental' => round($cap + $int, 2),
                'scheduled_capital' => $cap,
                'scheduled_interest' => $int,
                'due_date' => $start->copy()->addMonths($i)->toDateString(),
                'delay_days' => 0,
                'delay_interest_charged' => 0,
                'delay_interest_paid' => 0,
                'capital_paid' => 0,
                'interest_paid' => 0,
                'total_paid' => 0,
                'status' => 'Pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        LoanRepaymentEntry::insert($rows);

        return $schedule->repaymentEntries()->orderBy('instalment_number')->get();
    }

    /**
     * Calculate overdue delay penalty interest based on overdue rental and delay days.
     */
    public static function calculateDelayPenalty(
        float $overdueAmount,
        int $delayDays,
        float $monthlyPenaltyRatePct = 2.0
    ): float {
        if ($overdueAmount <= 0 || $delayDays <= 0 || $monthlyPenaltyRatePct <= 0) {
            return 0.0;
        }

        return round($overdueAmount * ($monthlyPenaltyRatePct / 100) * ($delayDays / 30), 2);
    }

    /**
     * Allocate a cashier cash/cheque payment across pending instalments in waterfall order:
     * 1) Overdue Delay Interest -> 2) Scheduled Interest -> 3) Scheduled Capital (Principal).
     *
     * @return array{
     *   total_paid: float,
     *   delay_interest_charged: float,
     *   delay_interest_paid: float,
     *   interest_paid: float,
     *   capital_paid: float,
     *   unallocated_surplus: float,
     *   entries_updated: int
     * }
     */
    public static function recordPayment(
        EasyPaymentSchedule $schedule,
        float $amountPaid,
        Carbon|string $paidDate,
        string $receiptNo,
        ?int $cashierId = null,
        ?string $remarks = null
    ): array {
        $paymentDate = $paidDate instanceof Carbon ? $paidDate->copy() : Carbon::parse($paidDate);

        if (! $schedule->repaymentEntries()->exists()) {
            self::generateMonthlyInstalments($schedule);
        }

        return DB::transaction(function () use ($schedule, $amountPaid, $paymentDate, $receiptNo, $cashierId, $remarks): array {
            $remainingCash = round(max(0.0, $amountPaid), 2);
            $penaltyRate = (float) ($schedule->delay_interest_rate_pct ?: app(SystemSettingsService::class)->getFloat('ep_delay_interest_monthly_pct', 2.0));

            $summary = [
                'total_paid' => $remainingCash,
                'delay_interest_charged' => 0.0,
                'delay_interest_paid' => 0.0,
                'interest_paid' => 0.0,
                'capital_paid' => 0.0,
                'unallocated_surplus' => 0.0,
                'entries_updated' => 0,
            ];

            $pendingEntries = $schedule->repaymentEntries()
                ->whereIn('status', ['Pending', 'Partial'])
                ->orderBy('instalment_number')
                ->get();

            foreach ($pendingEntries as $entry) {
                if ($remainingCash <= 0.009) {
                    break;
                }

                $dueDate = Carbon::parse($entry->due_date);
                $delayDays = $paymentDate->gt($dueDate) ? (int) $dueDate->diffInDays($paymentDate) : 0;

                $scheduledRental = (float) $entry->scheduled_rental;
                $scheduledCapital = (float) $entry->scheduled_capital;
                $scheduledInterest = (float) $entry->scheduled_interest;

                // Fallback split if legacy entry has 0 scheduled_capital/interest
                if ($scheduledCapital <= 0 && $scheduledInterest <= 0 && $scheduledRental > 0) {
                    $ratio = $schedule->total_rentals > 0
                        ? ((float) $schedule->principal_amount / (float) $schedule->total_rentals)
                        : 0.73;
                    $scheduledCapital = round($scheduledRental * $ratio, 2);
                    $scheduledInterest = round($scheduledRental - $scheduledCapital, 2);
                }

                $unpaidCapital = max(0.0, round($scheduledCapital - (float) $entry->capital_paid, 2));
                $unpaidInterest = max(0.0, round($scheduledInterest - (float) $entry->interest_paid, 2));
                $unpaidRental = round($unpaidCapital + $unpaidInterest, 2);

                $newDelayCharge = $delayDays > 0
                    ? self::calculateDelayPenalty($unpaidRental, $delayDays, $penaltyRate)
                    : 0.0;
                $totalDelayCharged = max((float) $entry->delay_interest_charged, $newDelayCharge);
                $unpaidDelayInterest = max(0.0, round($totalDelayCharged - (float) $entry->delay_interest_paid, 2));

                // Waterfall allocation
                $allocDelay = min($remainingCash, $unpaidDelayInterest);
                $remainingCash = round($remainingCash - $allocDelay, 2);

                $allocInterest = min($remainingCash, $unpaidInterest);
                $remainingCash = round($remainingCash - $allocInterest, 2);

                $allocCapital = min($remainingCash, $unpaidCapital);
                $remainingCash = round($remainingCash - $allocCapital, 2);

                $appliedNow = round($allocDelay + $allocInterest + $allocCapital, 2);
                if ($appliedNow <= 0) {
                    continue;
                }

                $entry->delay_days = $delayDays;
                $entry->delay_interest_charged = $totalDelayCharged;
                $entry->delay_interest_paid = round((float) $entry->delay_interest_paid + $allocDelay, 2);
                $entry->interest_paid = round((float) $entry->interest_paid + $allocInterest, 2);
                $entry->capital_paid = round((float) $entry->capital_paid + $allocCapital, 2);
                $entry->total_paid = round((float) $entry->total_paid + $appliedNow, 2);
                $entry->paid_date = $paymentDate->toDateString();
                $entry->receipt_no = $receiptNo;
                $entry->cashier_id = $cashierId;
                if ($remarks) {
                    $entry->remarks = $remarks;
                }

                $stillDue = round(
                    max(0.0, $scheduledCapital - $entry->capital_paid) +
                    max(0.0, $scheduledInterest - $entry->interest_paid) +
                    max(0.0, $totalDelayCharged - $entry->delay_interest_paid),
                    2
                );

                $entry->status = $stillDue <= 0.01 ? 'Paid' : 'Partial';
                $entry->save();

                $summary['delay_interest_charged'] = round($summary['delay_interest_charged'] + $totalDelayCharged, 2);
                $summary['delay_interest_paid'] = round($summary['delay_interest_paid'] + $allocDelay, 2);
                $summary['interest_paid'] = round($summary['interest_paid'] + $allocInterest, 2);
                $summary['capital_paid'] = round($summary['capital_paid'] + $allocCapital, 2);
                $summary['entries_updated']++;
            }

            $summary['unallocated_surplus'] = $remainingCash;

            // Update schedule settlement status if all instalments are paid
            $hasOpen = $schedule->repaymentEntries()->where('status', '!=', 'Paid')->exists();
            if (! $hasOpen) {
                $schedule->update(['status' => 'Settled']);
            }

            return $summary;
        });
    }
}
