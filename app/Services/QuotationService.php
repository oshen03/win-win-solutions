<?php

namespace App\Services;

use App\Models\ContractMilestone;
use App\Models\Quotation;
use App\Models\ServiceContract;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class QuotationService
{
    /**
     * Recompute BOQ item line totals, subtotal, margin, discount, SSCL, VAT, and grand total.
     */
    public function recalculateTotals(Quotation $quotation): Quotation
    {
        $settings = app(SystemSettingsService::class);
        $quotation->loadMissing('items');

        $subtotal = 0.0;
        foreach ($quotation->items as $item) {
            $lineTotal = round((float) $item->quantity * (float) $item->unit_rate, 2);
            if ((float) $item->line_total !== $lineTotal) {
                $item->line_total = $lineTotal;
                $item->saveQuietly();
            }
            $subtotal += $lineTotal;
        }

        $subtotal = round($subtotal, 2);
        $marginPct = (float) ($quotation->margin_pct ?? 15.0);
        $marginAmount = round($subtotal * ($marginPct / 100), 2);
        $discountAmount = max(0.0, (float) ($quotation->discount_amount ?? 0.0));

        $taxableBase = max(0.0, round($subtotal + $marginAmount - $discountAmount, 2));

        $ssclPct = $quotation->sscl_pct !== null
            ? (float) $quotation->sscl_pct
            : $settings->getFloat('sscl_rate_pct', 2.5);
        $ssclAmount = $quotation->apply_sscl
            ? round($taxableBase * ($ssclPct / 100), 2)
            : 0.0;

        $vatPct = $quotation->vat_pct !== null
            ? (float) $quotation->vat_pct
            : $settings->getFloat('vat_rate_pct', 18.0);
        $vatBase = round($taxableBase + $ssclAmount, 2);
        $vatAmount = $quotation->apply_vat
            ? round($vatBase * ($vatPct / 100), 2)
            : 0.0;

        $grandTotal = round($taxableBase + $ssclAmount + $vatAmount, 2);

        $quotation->subtotal = $subtotal;
        $quotation->margin_amount = $marginAmount;
        $quotation->sscl_pct = $ssclPct;
        $quotation->sscl_amount = $ssclAmount;
        $quotation->vat_pct = $vatPct;
        $quotation->vat_amount = $vatAmount;
        $quotation->grand_total = $grandTotal;
        $quotation->saveQuietly();

        return $quotation->fresh('items');
    }

    /**
     * Convert an approved BOQ Quotation into a live ServiceContract with stage milestones.
     *
     * @param  array<int, array<string, mixed>>  $milestones
     * @param  array<string, mixed>  $contractData
     */
    public function convertToContract(
        Quotation $quotation,
        array $milestones,
        User $actor,
        array $contractData = []
    ): ServiceContract {
        return DB::transaction(function () use ($quotation, $milestones, $actor, $contractData): ServiceContract {
            $quotation = $this->recalculateTotals($quotation);

            $contractValue = (float) ($contractData['contract_value'] ?? $quotation->grand_total);
            $retentionPct = (float) ($contractData['retention_pct'] ?? 5.0);
            $mobAdvancePct = (float) ($contractData['mobilization_advance_pct'] ?? 20.0);

            $contract = ServiceContract::create([
                'quotation_id' => $quotation->id,
                'customer_id' => $quotation->customer_id,
                'branch_id' => $contractData['branch_id'] ?? $quotation->branch_id,
                'site_engineer_id' => $contractData['site_engineer_id'] ?? $actor->id,
                'vertical' => $quotation->vertical,
                'title' => $contractData['title'] ?? $quotation->title,
                'site_location' => $contractData['site_location'] ?? $quotation->site_location,
                'contract_value' => $contractValue,
                'retention_pct' => $retentionPct,
                'mobilization_advance_pct' => $mobAdvancePct,
                'start_date' => $contractData['start_date'] ?? now()->toDateString(),
                'expected_completion_date' => $contractData['expected_completion_date'] ?? now()->addMonths(3)->toDateString(),
                'status' => 'Mobilizing',
            ]);

            if (empty($milestones)) {
                $milestones = [
                    ['stage_name' => 'Mobilization Advance', 'weight_pct' => $mobAdvancePct, 'due_date' => now()->toDateString()],
                    ['stage_name' => 'Structural / Mid-Stage Progress', 'weight_pct' => 50.0, 'due_date' => now()->addMonths(1)->toDateString()],
                    ['stage_name' => 'Practical Completion & Handover', 'weight_pct' => round(max(0.0, 100.0 - $mobAdvancePct - 50.0), 2), 'due_date' => now()->addMonths(3)->toDateString()],
                ];
            }

            foreach ($milestones as $idx => $ms) {
                $weightPct = (float) ($ms['weight_pct'] ?? 0);
                $gross = isset($ms['gross_amount']) && (float) $ms['gross_amount'] > 0
                    ? round((float) $ms['gross_amount'], 2)
                    : round($contractValue * ($weightPct / 100), 2);
                $retention = round($gross * ($retentionPct / 100), 2);
                $netPayable = round($gross - $retention, 2);

                ContractMilestone::create([
                    'service_contract_id' => $contract->id,
                    'stage_name' => (string) ($ms['stage_name'] ?? 'Stage ' . ($idx + 1)),
                    'weight_pct' => $weightPct,
                    'gross_amount' => $gross,
                    'retention_deducted' => $retention,
                    'net_payable' => $netPayable,
                    'due_date' => $ms['due_date'] ?? null,
                    'status' => 'Pending',
                    'sort_order' => $idx + 1,
                ]);
            }

            $quotation->update(['status' => 'Converted']);

            return $contract->fresh(['milestones', 'customer']);
        });
    }
}
