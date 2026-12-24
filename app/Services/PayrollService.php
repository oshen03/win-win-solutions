<?php

namespace App\Services;

use App\Models\CommissionPayoutSplit;
use App\Models\ExpenseVoucher;
use App\Models\PayrollItem;
use App\Models\PayrollRun;
use App\Models\StaffLeave;
use App\Models\StaffProfile;
use App\Models\StaffSalaryAdvance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PayrollService
{
    public function __construct(protected SystemSettingsService $settings)
    {
    }

    /**
     * Compute annual, casual, and medical leave entitlements, used days, and remaining balances.
     *
     * @return array<string, array{entitled: float, used: float, remaining: float}>
     */
    public function getLeaveBalances(StaffProfile $staff, int $year): array
    {
        $quotas = [
            'Annual' => (float) $this->settings->getInt('default_annual_leave_days', 14),
            'Casual' => (float) $this->settings->getInt('default_casual_leave_days', 7),
            'Medical' => (float) $this->settings->getInt('default_medical_leave_days', 7),
        ];

        $approvedLeaves = StaffLeave::query()
            ->where('staff_profile_id', $staff->id)
            ->where('status', 'Approved')
            ->whereYear('start_date', $year)
            ->get()
            ->groupBy('leave_type');

        $balances = [];
        foreach ($quotas as $type => $entitled) {
            $used = round((float) $approvedLeaves->get($type, collect())->sum('days_count'), 1);
            $balances[$type] = [
                'entitled' => $entitled,
                'used' => $used,
                'remaining' => max(0.0, round($entitled - $used, 1)),
            ];
        }

        return $balances;
    }

    /**
     * Generate or regenerate a monthly PayrollRun calculating No-Pay deductions, EPF 8%/12%, ETF 3%,
     * scheduled Salary Advances, and approved Brokerage Commissions.
     */
    public function generateMonthlyPayroll(
        string $payrollMonth,
        User $actor,
        ?int $branchId = null,
        bool $includeCommissions = true
    ): PayrollRun {
        return DB::transaction(function () use ($payrollMonth, $actor, $branchId, $includeCommissions): PayrollRun {
            $workingDays = max(1, $this->settings->getInt('payroll_working_days_per_month', 26));
            $epfEmployeePct = $this->settings->getFloat('epf_employee_pct', 8.0);
            $epfEmployerPct = $this->settings->getFloat('epf_employer_pct', 12.0);
            $etfEmployerPct = $this->settings->getFloat('etf_employer_pct', 3.0);

            $monthStart = Carbon::createFromFormat('Y-m', $payrollMonth)->startOfMonth();
            $monthEnd = $monthStart->copy()->endOfMonth();

            $run = PayrollRun::firstOrCreate(
                ['payroll_month' => $payrollMonth],
                [
                    'branch_id' => $branchId,
                    'status' => 'Draft',
                    'prepared_by_id' => $actor->id,
                ]
            );

            // Clear non-paid draft items on regeneration
            if ($run->status === 'Draft') {
                $run->items()->delete();
            }

            $staffMembers = StaffProfile::query()
                ->where('status', 'Active')
                ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
                ->get();

            foreach ($staffMembers as $staff) {
                $basic = round((float) $staff->basic_salary, 2);
                $fixedAllowances = $staff->fixed_allowances_total;

                // Approved No_Pay leaves overlapping this month
                $noPayLeaves = StaffLeave::query()
                    ->where('staff_profile_id', $staff->id)
                    ->where('leave_type', 'No_Pay')
                    ->where('status', 'Approved')
                    ->whereDate('start_date', '<=', $monthEnd->toDateString())
                    ->whereDate('end_date', '>=', $monthStart->toDateString())
                    ->get();

                $noPayDays = 0.0;
                foreach ($noPayLeaves as $leave) {
                    $s = $leave->start_date->copy();
                    $e = $leave->end_date->copy();
                    if ($s->gte($monthStart) && $e->lte($monthEnd)) {
                        $noPayDays += (float) $leave->days_count;
                    } else {
                        $overlapStart = $s->gt($monthStart) ? $s : $monthStart;
                        $overlapEnd = $e->lt($monthEnd) ? $e : $monthEnd;
                        $noPayDays += $overlapStart->diffInDays($overlapEnd) + 1;
                    }
                }
                $noPayDays = round($noPayDays, 1);
                $noPayDeduction = $noPayDays > 0 ? round(($basic / $workingDays) * $noPayDays, 2) : 0.0;

                // Scheduled Salary Advances for YYYY-MM
                $advanceDeduction = round((float) StaffSalaryAdvance::query()
                    ->where('staff_profile_id', $staff->id)
                    ->where('deduct_in_month', $payrollMonth)
                    ->whereIn('status', ['Approved', 'Paid'])
                    ->sum('amount'), 2);

                // Approved (unpaid) Commission Splits linked to this employee's ERP User
                $commissionBonus = ($includeCommissions && $staff->user_id)
                    ? round((float) CommissionPayoutSplit::query()
                        ->where('user_id', $staff->user_id)
                        ->where('status', 'Approved')
                        ->sum('payout_amount'), 2)
                    : 0.0;

                $grossEarnings = round($basic + $fixedAllowances + $commissionBonus, 2);

                $epfLiableSalary = $staff->is_epf_etf_eligible
                    ? max(0.0, round($basic - $noPayDeduction, 2))
                    : 0.0;

                $employeeEpf = round($epfLiableSalary * ($epfEmployeePct / 100), 2);
                $employerEpf = round($epfLiableSalary * ($epfEmployerPct / 100), 2);
                $employerEtf = round($epfLiableSalary * ($etfEmployerPct / 100), 2);

                $netSalary = max(0.0, round(
                    $grossEarnings - $noPayDeduction - $advanceDeduction - $employeeEpf,
                    2
                ));

                PayrollItem::create([
                    'payroll_run_id' => $run->id,
                    'staff_profile_id' => $staff->id,
                    'basic_salary' => $basic,
                    'fixed_allowances' => $fixedAllowances,
                    'commission_bonus' => $commissionBonus,
                    'overtime_amount' => 0.0,
                    'gross_earnings' => $grossEarnings,
                    'no_pay_days' => $noPayDays,
                    'no_pay_deduction' => $noPayDeduction,
                    'salary_advance_deduction' => $advanceDeduction,
                    'other_deductions' => 0.0,
                    'employee_epf_amount' => $employeeEpf,
                    'employer_epf_amount' => $employerEpf,
                    'employer_etf_amount' => $employerEtf,
                    'net_salary' => $netSalary,
                    'payment_status' => 'Pending',
                ]);
            }

            return $this->recalculateRunTotals($run->fresh('items'));
        });
    }

    /**
     * Recompute gross, EPF/ETF, and net totals for a PayrollRun after manual line adjustments.
     */
    public function recalculateRunTotals(PayrollRun $run): PayrollRun
    {
        $epfEmployeePct = $this->settings->getFloat('epf_employee_pct', 8.0);
        $epfEmployerPct = $this->settings->getFloat('epf_employer_pct', 12.0);
        $etfEmployerPct = $this->settings->getFloat('etf_employer_pct', 3.0);

        $run->loadMissing('items.staffProfile');

        foreach ($run->items as $item) {
            $gross = round((float) $item->basic_salary + (float) $item->fixed_allowances + (float) $item->commission_bonus + (float) $item->overtime_amount, 2);
            $epfLiable = ($item->staffProfile?->is_epf_etf_eligible ?? false)
                ? max(0.0, round((float) $item->basic_salary - (float) $item->no_pay_deduction, 2))
                : 0.0;

            $empEpf = round($epfLiable * ($epfEmployeePct / 100), 2);
            $emplrEpf = round($epfLiable * ($epfEmployerPct / 100), 2);
            $emplrEtf = round($epfLiable * ($etfEmployerPct / 100), 2);

            $net = max(0.0, round(
                $gross - (float) $item->no_pay_deduction - (float) $item->salary_advance_deduction - (float) $item->other_deductions - $empEpf,
                2
            ));

            $item->update([
                'gross_earnings' => $gross,
                'employee_epf_amount' => $empEpf,
                'employer_epf_amount' => $emplrEpf,
                'employer_etf_amount' => $emplrEtf,
                'net_salary' => $net,
            ]);
        }

        $freshItems = $run->items()->get();
        $run->update([
            'total_gross_salary' => round((float) $freshItems->sum('gross_earnings'), 2),
            'total_employee_epf' => round((float) $freshItems->sum('employee_epf_amount'), 2),
            'total_employer_epf' => round((float) $freshItems->sum('employer_epf_amount'), 2),
            'total_employer_etf' => round((float) $freshItems->sum('employer_etf_amount'), 2),
            'total_net_salary' => round((float) $freshItems->sum('net_salary'), 2),
        ]);

        return $run->fresh('items');
    }

    /**
     * Approve & post a PayrollRun to Accounts, recovering advances and creating an ExpenseVoucher.
     */
    public function approveAndPostPayroll(PayrollRun $run, User $actor): ExpenseVoucher
    {
        return DB::transaction(function () use ($run, $actor): ExpenseVoucher {
            $run = $this->recalculateRunTotals($run);

            if ($run->expense_voucher_id && $existing = $run->expenseVoucher) {
                return $existing;
            }

            // Total company payroll outlay (Net Pay + Employee/Employer EPF + Employer ETF)
            $totalOutlay = round(
                (float) $run->total_net_salary
                + (float) $run->total_employee_epf
                + (float) $run->total_employer_epf
                + (float) $run->total_employer_etf,
                2
            );

            $voucher = ExpenseVoucher::create([
                'expense_date' => now()->toDateString(),
                'branch_id' => $run->branch_id,
                'vendor_name' => "Monthly Payroll & EPF/ETF ({$run->payroll_month})",
                'description' => "Payroll Run {$run->run_code}: Net Rs. " . number_format((float) $run->total_net_salary, 2)
                    . ' | EPF (20%) Rs. ' . number_format((float) $run->total_employee_epf + (float) $run->total_employer_epf, 2)
                    . ' | ETF (3%) Rs. ' . number_format((float) $run->total_employer_etf, 2),
                'amount' => $totalOutlay,
                'payment_method' => 'Bank_Transfer',
                'payment_reference' => $run->run_code,
                'status' => 'Paid',
                'requested_by_id' => $run->prepared_by_id,
                'approved_by_id' => $actor->id,
                'approved_at' => now(),
                'paid_by_id' => $actor->id,
                'paid_at' => now(),
            ]);

            $run->items()->update(['payment_status' => 'Paid']);

            // Mark scheduled advances as Recovered
            $staffIds = $run->items()->pluck('staff_profile_id');
            StaffSalaryAdvance::query()
                ->whereIn('staff_profile_id', $staffIds)
                ->where('deduct_in_month', $run->payroll_month)
                ->whereIn('status', ['Approved', 'Paid'])
                ->update(['status' => 'Recovered']);

            $run->update([
                'status' => 'Paid',
                'approved_by_id' => $actor->id,
                'approved_at' => now(),
                'paid_at' => now(),
                'expense_voucher_id' => $voucher->id,
            ]);

            return $voucher;
        });
    }

    /**
     * Build CSV content formatted for Sri Lanka Central Bank EPF / ETF statutory filing.
     */
    public function buildEpfEtfCsv(PayrollRun $run): string
    {
        $run->loadMissing('items.staffProfile');
        $lines = [
            'Employee Code,Full Name,NIC Number,EPF Number,EPF Liable Basic (LKR),Employee EPF 8%,Employer EPF 12%,Total EPF 20%,Employer ETF 3%',
        ];

        foreach ($run->items as $item) {
            $staff = $item->staffProfile;
            if (! $staff || ! $staff->is_epf_etf_eligible) {
                continue;
            }
            $liable = max(0.0, round((float) $item->basic_salary - (float) $item->no_pay_deduction, 2));
            $totalEpf = round((float) $item->employee_epf_amount + (float) $item->employer_epf_amount, 2);

            $lines[] = sprintf(
                '"%s","%s","%s","%s",%.2f,%.2f,%.2f,%.2f,%.2f',
                $staff->employee_code,
                str_replace('"', '""', $staff->full_name),
                $staff->nic_number,
                $staff->epf_number ?: 'N/A',
                $liable,
                (float) $item->employee_epf_amount,
                (float) $item->employer_epf_amount,
                $totalEpf,
                (float) $item->employer_etf_amount
            );
        }

        return implode("\n", $lines);
    }
}
