<?php

namespace App\Services;

use App\Models\ExpenseVoucher;
use App\Models\Project;
use App\Models\ProjectCostCategory;
use App\Models\ProjectOwnerPayment;
use App\Models\User;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OwnerPaymentService
{
    /**
     * Create a staged payment tranche and automatically split it across co-owners
     * according to their ownership_share_pct in project_land_owners.
     *
     * @return Collection<int, ProjectOwnerPayment>
     */
    public function createStagedTranche(
        Project $project,
        string $trancheName,
        float $totalTrancheAmount,
        ?string $dueDate = null,
        ?string $notes = null
    ): Collection {
        if ($totalTrancheAmount <= 0) {
            throw new DomainException('Tranche amount must be greater than zero.');
        }

        return DB::transaction(function () use ($project, $trancheName, $totalTrancheAmount, $dueDate, $notes): Collection {
            $nextTrancheNo = ((int) $project->ownerPayments()->max('tranche_number')) + 1;
            $coOwners = $project->projectLandOwners()->with('landOwner')->get();

            $created = collect();

            if ($coOwners->isEmpty()) {
                $created->push(ProjectOwnerPayment::create([
                    'project_id' => $project->id,
                    'land_owner_id' => null,
                    'tranche_number' => $nextTrancheNo,
                    'tranche_name' => $trancheName,
                    'owner_name' => $project->landowner_name ?: 'Primary Land Owner',
                    'share_pct' => 100.00,
                    'due_date' => $dueDate,
                    'amount' => round($totalTrancheAmount, 2),
                    'status' => 'Scheduled',
                    'notes' => $notes,
                ]));

                return $created;
            }

            $totalShare = (float) $coOwners->sum('ownership_share_pct');
            if ($totalShare <= 0) {
                $totalShare = 100.0;
            }

            $allocatedSoFar = 0.0;
            $lastIndex = $coOwners->count() - 1;

            foreach ($coOwners->values() as $idx => $pivot) {
                $sharePct = (float) $pivot->ownership_share_pct;
                $ratio = $sharePct / $totalShare;

                if ($idx === $lastIndex) {
                    $ownerAmount = round($totalTrancheAmount - $allocatedSoFar, 2);
                } else {
                    $ownerAmount = round($totalTrancheAmount * $ratio, 2);
                    $allocatedSoFar += $ownerAmount;
                }

                $created->push(ProjectOwnerPayment::create([
                    'project_id' => $project->id,
                    'land_owner_id' => $pivot->land_owner_id,
                    'tranche_number' => $nextTrancheNo,
                    'tranche_name' => $trancheName,
                    'owner_name' => $pivot->landOwner?->name ?: ($project->landowner_name ?: 'Co-Owner #' . ($idx + 1)),
                    'share_pct' => round($sharePct, 2),
                    'due_date' => $dueDate,
                    'amount' => $ownerAmount,
                    'status' => 'Scheduled',
                    'notes' => $notes,
                ]));
            }

            return $created;
        });
    }

    /**
     * Disburse a scheduled owner payment tranche and automatically create + link
     * an ExpenseVoucher to the project so Accounts Payable stays unified.
     */
    public function disburse(
        ProjectOwnerPayment $payment,
        User $actor,
        string $paymentMethod = 'Bank_Transfer',
        ?string $paymentReference = null,
        ?string $paidDate = null
    ): ExpenseVoucher {
        if ($payment->status === 'Disbursed') {
            throw new DomainException('This owner payment tranche has already been disbursed.');
        }

        if ($payment->status === 'Cancelled') {
            throw new DomainException('Cancelled owner payment tranches cannot be disbursed.');
        }

        return DB::transaction(function () use ($payment, $actor, $paymentMethod, $paymentReference, $paidDate): ExpenseVoucher {
            $project = $payment->project()->firstOrFail();

            $purchaseCategory = ProjectCostCategory::query()
                ->where('type', 'purchase')
                ->orWhere('name', 'like', '%Purchase%')
                ->orderBy('sort_order')
                ->first();

            $expenseDate = $paidDate ?: now()->toDateString();

            $voucher = ExpenseVoucher::create([
                'expense_date' => $expenseDate,
                'project_id' => $project->id,
                'cost_category_id' => $purchaseCategory?->id,
                'vendor_name' => $payment->owner_name,
                'description' => sprintf(
                    'Land Owner Payment — %s (Tranche #%d, %.2f%% share) for %s (%s)',
                    $payment->tranche_name,
                    $payment->tranche_number,
                    (float) $payment->share_pct,
                    $project->name,
                    $project->code
                ),
                'amount' => (float) $payment->amount,
                'payment_method' => in_array($paymentMethod, ['Cash', 'Bank_Transfer', 'Cheque', 'Petty_Cash'], true)
                    ? $paymentMethod
                    : 'Bank_Transfer',
                'payment_reference' => $paymentReference,
                'status' => 'Paid',
                'requested_by_id' => $actor->id,
                'approved_by_id' => $actor->id,
                'approved_at' => now(),
                'paid_by_id' => $actor->id,
                'paid_at' => now(),
            ]);

            $payment->update([
                'status' => 'Disbursed',
                'payment_method' => $paymentMethod,
                'payment_reference' => $paymentReference,
                'paid_at' => now(),
                'paid_by_id' => $actor->id,
                'expense_voucher_id' => $voucher->id,
            ]);

            ProjectFinancialCalculator::calculateCumulativeAndPerPerch($project);

            return $voucher->fresh();
        });
    }
}
