<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerLetter;
use App\Models\ProjectReservation;
use App\Models\ReservationCancellation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ProjectReservationService
{
    /**
     * Director / Branch Manager discount approval.
     */
    public function approveDiscount(ProjectReservation $reservation, User $actor): ProjectReservation
    {
        $reservation->discount_approval_status = 'Approved';
        $reservation->discount_approved_by_id = $actor->id;
        $reservation->discount_approved_at = now();
        $reservation->discount_rejection_reason = null;
        $reservation->save();

        return $reservation->fresh();
    }

    /**
     * Reject a requested discount and clear pending approval.
     */
    public function rejectDiscount(ProjectReservation $reservation, string $reason, User $actor): ProjectReservation
    {
        $reservation->discount_approval_status = 'Rejected';
        $reservation->discount_approved_by_id = $actor->id;
        $reservation->discount_approved_at = now();
        $reservation->discount_rejection_reason = $reason;
        $reservation->save();

        return $reservation->fresh();
    }

    /**
     * Cancel a reservation, compute refundable balance after non-refundable & admin deductions,
     * release the lot back to Available, and record the governance ledger.
     */
    public function cancelAndRefund(
        ProjectReservation $reservation,
        float $nonRefundableForfeited,
        float $adminFee,
        string $reason,
        User $actor
    ): ReservationCancellation {
        return DB::transaction(function () use ($reservation, $nonRefundableForfeited, $adminFee, $reason, $actor): ReservationCancellation {
            $totalPaid = (float) ($reservation->current_payment > 0 ? $reservation->current_payment : $reservation->down_payment_paid);
            $netRefund = max(0.0, round($totalPaid - $nonRefundableForfeited - $adminFee, 2));

            $cancellation = ReservationCancellation::create([
                'project_reservation_id' => $reservation->id,
                'action_type' => 'Cancellation_Refund',
                'total_paid_amount' => $totalPaid,
                'non_refundable_forfeited' => round($nonRefundableForfeited, 2),
                'admin_fee_deducted' => round($adminFee, 2),
                'net_refundable_or_transfer_amount' => $netRefund,
                'reason' => $reason,
                'status' => 'Completed',
                'processed_by_id' => $actor->id,
                'approved_by_id' => $actor->id,
                'processed_at' => now(),
            ]);

            $reservation->status = 'Cancelled';
            $reservation->save();

            if ($reservation->lot) {
                $reservation->lot->update([
                    'status' => 'Available',
                    'buyer_name' => null,
                    'buyer_phone' => null,
                    'buyer_nic' => null,
                    'reservation_date' => null,
                    'sold_date' => null,
                ]);
            }

            if ($ep = $reservation->easyPaymentSchedule) {
                $ep->update(['status' => 'Cancelled']);
            }

            return $cancellation->fresh(['reservation']);
        });
    }

    /**
     * Transfer customer equity from an existing reservation into a brand-new reservation for a Resale buyer,
     * mark old reservation Resold, reassign the lot, and queue a Resale_Letter.
     */
    public function resaleTransfer(
        ProjectReservation $oldReservation,
        Customer $newCustomer,
        float $adminFee,
        string $reason,
        User $actor,
        ?string $newPurchaseMode = null
    ): ReservationCancellation {
        return DB::transaction(function () use ($oldReservation, $newCustomer, $adminFee, $reason, $actor, $newPurchaseMode): ReservationCancellation {
            $totalPaid = (float) ($oldReservation->current_payment > 0 ? $oldReservation->current_payment : $oldReservation->down_payment_paid);
            $netEquity = max(0.0, round($totalPaid - $adminFee, 2));

            // 1. Mark old reservation Resold first (saves lot transition cleanly)
            $oldReservation->status = 'Resold';
            $oldReservation->save();

            // 2. Queue Resale_Letter for the outgoing customer
            CustomerLetter::create([
                'reservation_id' => $oldReservation->id,
                'customer_id' => $oldReservation->customer_id,
                'letter_type' => 'Resale_Letter',
                'issued_by_id' => $actor->id,
                'generated_at' => now(),
                'content_payload' => [
                    'reason' => $reason,
                    'admin_fee_deducted' => $adminFee,
                    'net_equity_transferred' => $netEquity,
                    'new_customer_name' => $newCustomer->full_name,
                ],
            ]);

            // 3. Create new Reservation carrying the transferred equity
            $discountApproved = (float) $oldReservation->discount_amount > 0;
            $newReservation = ProjectReservation::create([
                'project_id' => $oldReservation->project_id,
                'lot_id' => $oldReservation->lot_id,
                'sales_division' => $oldReservation->sales_division,
                'sales_officer_id' => $oldReservation->sales_officer_id ?? $actor->id,
                'reservation_date' => now()->toDateString(),
                'customer_id' => $newCustomer->id,
                'customer_name' => $newCustomer->full_name,
                'customer_nic' => $newCustomer->nic_or_passport,
                'customer_phone' => $newCustomer->phone_primary,
                'customer_email' => $newCustomer->email,
                'customer_address' => $newCustomer->permanent_address,
                'extent_pcs' => $oldReservation->extent_pcs,
                'land_extent' => $oldReservation->land_extent,
                'perch_price' => $oldReservation->perch_price,
                'la_tax_pct' => $oldReservation->la_tax_pct,
                'vat_pct' => $oldReservation->vat_pct,
                'other_tax' => $oldReservation->other_tax,
                'discount_amount' => 0,
                'discount_approval_status' => 'Not_Required',
                'purchase_mode' => $newPurchaseMode ?? $oldReservation->purchase_mode ?? 'Outright',
                'down_payment_pct' => $oldReservation->down_payment_pct,
                'non_refundable_deposit' => $oldReservation->non_refundable_deposit,
                'down_payment_paid' => $netEquity,
                'current_payment' => $netEquity,
                'status' => $netEquity >= (float) $oldReservation->net_selling_price && (float) $oldReservation->net_selling_price > 0
                    ? 'Settled'
                    : ($netEquity >= (float) $oldReservation->minimum_down_payment ? 'Confirmed' : 'Pending'),
            ]);

            $cancellation = ReservationCancellation::create([
                'project_reservation_id' => $oldReservation->id,
                'action_type' => 'Resale_Transfer',
                'total_paid_amount' => $totalPaid,
                'non_refundable_forfeited' => 0.0,
                'admin_fee_deducted' => round($adminFee, 2),
                'net_refundable_or_transfer_amount' => $netEquity,
                'new_customer_id' => $newCustomer->id,
                'new_reservation_id' => $newReservation->id,
                'reason' => $reason,
                'status' => 'Completed',
                'processed_by_id' => $actor->id,
                'approved_by_id' => $actor->id,
                'processed_at' => now(),
            ]);

            if ($newCustomer->status === 'Prospect') {
                $newCustomer->update(['status' => 'Active_Buyer']);
            }

            return $cancellation->fresh(['reservation', 'newReservation', 'newCustomer']);
        });
    }
}
