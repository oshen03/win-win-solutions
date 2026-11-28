<?php

namespace App\Services;

use App\Models\ContractMilestone;
use App\Models\ContractVariation;
use App\Models\ExpenseVoucher;
use App\Models\MaterialRequisition;
use App\Models\ServiceContract;
use App\Models\SubcontractorClaim;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ConstructionCostingService
{
    /**
     * Compute live P&L, cashflow, variations, retention, and job profit metrics for a ServiceContract.
     *
     * @return array<string, float>
     */
    public function summarizeContract(ServiceContract $contract): array
    {
        $approvedVariations = round((float) $contract->variations()->where('status', 'Approved')->sum('amount'), 2);
        $revisedValue = round((float) $contract->contract_value + $approvedVariations, 2);

        $totalInvoiced = round((float) $contract->milestones()
            ->whereIn('status', ['Invoiced', 'Partially_Paid', 'Paid'])
            ->sum('net_payable'), 2);
        $totalCollected = round((float) $contract->milestones()->sum('paid_amount'), 2);
        $retentionHeld = round((float) $contract->milestones()
            ->whereIn('status', ['Invoiced', 'Partially_Paid', 'Paid'])
            ->sum('retention_deducted'), 2);

        $approvedJobCosts = round((float) ExpenseVoucher::query()
            ->where('service_contract_id', $contract->id)
            ->whereIn('status', ['Approved', 'Paid'])
            ->sum('amount'), 2);

        $grossProfit = round($revisedValue - $approvedJobCosts, 2);
        $marginPct = $revisedValue > 0 ? round(($grossProfit / $revisedValue) * 100, 2) : 0.0;

        return [
            'base_contract_value' => (float) $contract->contract_value,
            'approved_variations_total' => $approvedVariations,
            'revised_contract_value' => $revisedValue,
            'total_invoiced' => $totalInvoiced,
            'total_collected' => $totalCollected,
            'outstanding_receivable' => max(0.0, round($totalInvoiced - $totalCollected, 2)),
            'retention_held' => $retentionHeld,
            'total_approved_job_costs' => $approvedJobCosts,
            'gross_job_profit' => $grossProfit,
            'job_margin_pct' => $marginPct,
        ];
    }

    /**
     * Issue a commercial milestone invoice and refresh contract total_invoiced.
     */
    public function issueMilestoneInvoice(ContractMilestone $milestone): ContractMilestone
    {
        return DB::transaction(function () use ($milestone): ContractMilestone {
            if (empty($milestone->invoice_no)) {
                $milestone->invoice_no = ContractMilestone::generateNextInvoiceNo();
            }
            if ($milestone->invoiced_at === null) {
                $milestone->invoiced_at = now();
            }
            if ($milestone->status === 'Pending') {
                $milestone->status = 'Invoiced';
            }
            $milestone->save();

            $contract = $milestone->serviceContract;
            $contract->update([
                'total_invoiced' => round((float) $contract->milestones()
                    ->whereIn('status', ['Invoiced', 'Partially_Paid', 'Paid'])
                    ->sum('net_payable'), 2),
            ]);

            $customer = $contract->customer;
            if ($customer?->phone_primary) {
                app(NotificationDispatchService::class)->sendSmsFromTemplate(
                    eventType: 'milestone_invoice',
                    templateKey: 'sms_template_milestone_invoice',
                    defaultTemplate: 'Dear {customer_name}, stage invoice {receipt_no} for Rs. {amount} ({project_name}) has been issued due {due_date}. - Win Win Solutions',
                    recipientPhone: $customer->phone_primary,
                    recipientName: $customer->full_name,
                    placeholders: [
                        'customer_name' => $customer->full_name,
                        'receipt_no' => $milestone->invoice_no,
                        'amount' => number_format((float) $milestone->net_payable, 2),
                        'project_name' => $contract->title,
                        'due_date' => $milestone->due_date?->format('d M Y') ?? 'upon presentation',
                    ],
                    notifiable: $milestone,
                    toggleKey: 'notify_on_milestone_invoice'
                );
            }

            return $milestone->fresh();
        });
    }

    /**
     * Approve a variation order and update service_contracts.approved_variations_total.
     */
    public function approveVariation(ContractVariation $variation, User $actor): ContractVariation
    {
        return DB::transaction(function () use ($variation, $actor): ContractVariation {
            $variation->update([
                'status' => 'Approved',
                'approved_by_id' => $actor->id,
                'approved_at' => now(),
            ]);

            $contract = $variation->serviceContract;
            $contract->update([
                'approved_variations_total' => round((float) $contract->variations()
                    ->where('status', 'Approved')
                    ->sum('amount'), 2),
            ]);

            return $variation->fresh();
        });
    }

    /**
     * Mark a Material Requisition as Delivered (GRN) and generate an Approved job-cost ExpenseVoucher.
     */
    public function markMaterialDeliveredGrn(MaterialRequisition $requisition, User $actor, ?string $deliveryNotePath = null): MaterialRequisition
    {
        return DB::transaction(function () use ($requisition, $actor, $deliveryNotePath): MaterialRequisition {
            if ($requisition->status === 'Delivered_GRN' && $requisition->expense_voucher_id) {
                return $requisition;
            }

            $voucher = ExpenseVoucher::create([
                'expense_date' => now()->toDateString(),
                'project_id' => $requisition->project_id,
                'service_contract_id' => $requisition->service_contract_id,
                'branch_id' => $requisition->serviceContract?->branch_id,
                'vendor_name' => $requisition->supplier_name ?: 'Hardware / Material Supplier',
                'description' => "Material GRN {$requisition->requisition_no} (Site Delivery)",
                'amount' => (float) $requisition->total_amount,
                'payment_method' => 'Bank_Transfer',
                'payment_reference' => $requisition->requisition_no,
                'status' => 'Approved',
                'requested_by_id' => $requisition->requested_by_id,
                'approved_by_id' => $actor->id,
                'approved_at' => now(),
            ]);

            $requisition->update([
                'status' => 'Delivered_GRN',
                'approved_by_id' => $requisition->approved_by_id ?? $actor->id,
                'grn_received_at' => now(),
                'grn_delivery_note_path' => $deliveryNotePath ?? $requisition->grn_delivery_note_path,
                'expense_voucher_id' => $voucher->id,
            ]);

            if ($requisition->project) {
                ProjectFinancialCalculator::calculateCumulativeAndPerPerch($requisition->project);
            }

            return $requisition->fresh(['expenseVoucher']);
        });
    }

    /**
     * Certify a Subcontractor Claim and create a linked Approved ExpenseVoucher for Accounts payout.
     */
    public function certifySubcontractorClaim(SubcontractorClaim $claim, float $certifiedAmount, User $actor): SubcontractorClaim
    {
        return DB::transaction(function () use ($claim, $certifiedAmount, $actor): SubcontractorClaim {
            $amount = round($certifiedAmount, 2);

            $voucher = ExpenseVoucher::create([
                'expense_date' => now()->toDateString(),
                'project_id' => $claim->project_id,
                'service_contract_id' => $claim->service_contract_id,
                'branch_id' => $claim->serviceContract?->branch_id,
                'vendor_name' => $claim->subcontractor_name,
                'description' => "Certified Subcontractor Claim {$claim->claim_no}: {$claim->work_description}",
                'amount' => $amount,
                'payment_method' => 'Bank_Transfer',
                'payment_reference' => $claim->claim_no,
                'status' => 'Approved',
                'requested_by_id' => $actor->id,
                'approved_by_id' => $actor->id,
                'approved_at' => now(),
            ]);

            $claim->update([
                'certified_amount' => $amount,
                'status' => 'Certified',
                'certified_by_id' => $actor->id,
                'expense_voucher_id' => $voucher->id,
            ]);

            if ($claim->project) {
                ProjectFinancialCalculator::calculateCumulativeAndPerPerch($claim->project);
            }

            return $claim->fresh(['expenseVoucher']);
        });
    }
}
