<?php

namespace App\Services;

use App\Models\BrokerageCommission;
use App\Models\CommissionPayoutSplit;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BrokerageCommissionService
{
    /**
     * Generate balanced 100% commission split rows from SystemSettingsService defaults.
     *
     * @return Collection<int, CommissionPayoutSplit>
     */
    public function generateCommissionSplits(
        BrokerageCommission $commission,
        ?int $listingOfficerId = null,
        ?int $closingOfficerId = null,
        ?string $introducerName = null
    ): Collection {
        return DB::transaction(function () use ($commission, $listingOfficerId, $closingOfficerId, $introducerName): Collection {
            $settings = app(SystemSettingsService::class);
            $totalAmount = (float) $commission->commission_amount;

            $companyPct = $settings->getFloat('commission_split_company_pct', 70.0);
            $listingPct = $settings->getFloat('commission_split_listing_officer_pct', 10.0);
            $closingPct = $settings->getFloat('commission_split_closing_officer_pct', 10.0);
            $introducerPct = $settings->getFloat('commission_split_introducer_pct', 10.0);

            $commission->payoutSplits()->delete();

            $rows = [
                [
                    'recipient_type' => 'Company',
                    'user_id' => null,
                    'external_recipient_name' => 'Win Win Solutions (Pvt) Ltd',
                    'split_pct' => $companyPct,
                ],
                [
                    'recipient_type' => 'Listing_Officer',
                    'user_id' => $listingOfficerId ?? $commission->property?->assigned_agent_id ?? $commission->agent_user_id,
                    'external_recipient_name' => null,
                    'split_pct' => $listingPct,
                ],
                [
                    'recipient_type' => 'Closing_Officer',
                    'user_id' => $closingOfficerId ?? $commission->agent_user_id ?? $commission->lead?->assigned_to_user_id,
                    'external_recipient_name' => null,
                    'split_pct' => $closingPct,
                ],
                [
                    'recipient_type' => 'Introducer',
                    'user_id' => null,
                    'external_recipient_name' => $introducerName ?: 'External Introducer',
                    'split_pct' => $introducerPct,
                ],
            ];

            $allocated = 0.0;
            $created = collect();
            $lastIdx = count($rows) - 1;

            foreach ($rows as $idx => $row) {
                $payout = $idx === $lastIdx
                    ? round($totalAmount - $allocated, 2)
                    : round($totalAmount * ($row['split_pct'] / 100), 2);
                $allocated = round($allocated + $payout, 2);

                $created->push(CommissionPayoutSplit::create([
                    'brokerage_commission_id' => $commission->id,
                    'recipient_type' => $row['recipient_type'],
                    'user_id' => $row['user_id'],
                    'external_recipient_name' => $row['external_recipient_name'],
                    'split_pct' => $row['split_pct'],
                    'payout_amount' => $payout,
                    'status' => 'Pending',
                ]));
            }

            return $created;
        });
    }
}
