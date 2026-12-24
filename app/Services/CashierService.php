<?php

namespace App\Services;

use App\Models\BrokerageCommission;
use App\Models\ChequeRegister;
use App\Models\ContractMilestone;
use App\Models\Customer;
use App\Models\EasyPaymentSchedule;
use App\Models\LoanRepaymentEntry;
use App\Models\PaymentReceipt;
use App\Models\ProjectReservation;
use App\Models\ServiceContract;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CashierService
{
    /**
     * Record a unified cashier payment receipt and optionally register a Post-Dated Cheque
     * or immediately post credit to the linked reservation / EP loan / commission.
     *
     * @param  array<string, mixed>  $data
     */
    public function recordReceipt(array $data): PaymentReceipt
    {
        return DB::transaction(function () use ($data): PaymentReceipt {
            $settings = app(SystemSettingsService::class);
            $amount = round((float) $data['amount'], 2);
            $method = (string) ($data['payment_method'] ?? 'Cash');
            $isCheque = $method === 'Cheque';

            // Auto-resolve customer & project from reservation if not explicitly provided
            $reservation = ! empty($data['project_reservation_id'])
                ? ProjectReservation::find($data['project_reservation_id'])
                : null;

            $customerId = $data['customer_id'] ?? $reservation?->customer_id;
            $projectId = $data['project_id'] ?? $reservation?->project_id;
            $milestone = ! empty($data['contract_milestone_id'])
                ? ContractMilestone::with('serviceContract')->find($data['contract_milestone_id'])
                : null;
            $contractId = $data['service_contract_id'] ?? $milestone?->service_contract_id;
            if (! $customerId && $contractId) {
                $customerId = ServiceContract::find($contractId)?->customer_id;
            }
            $customer = $customerId ? Customer::find($customerId) : null;

            $threshold = $settings->getFloat('receipt_stamp_threshold', 25000.0);
            $stampFee = $settings->getFloat('receipt_stamp_fee', 25.0);
            $stampApplicable = $amount >= $threshold;

            $receipt = PaymentReceipt::create([
                'receipt_date' => $data['receipt_date'] ?? now()->toDateString(),
                'receipt_type' => $data['receipt_type'] ?? 'Reservation_Deposit',
                'customer_id' => $customerId,
                'project_id' => $projectId,
                'project_reservation_id' => $reservation?->id,
                'brokerage_commission_id' => $data['brokerage_commission_id'] ?? null,
                'service_contract_id' => $contractId,
                'contract_milestone_id' => $milestone?->id,
                'branch_id' => $data['branch_id'] ?? null,
                'payer_name' => $data['payer_name'] ?? ($customer?->full_name ?? $reservation?->customer_name ?? 'Cash Payer'),
                'payer_nic' => $data['payer_nic'] ?? ($customer?->nic_or_passport ?? $reservation?->customer_nic),
                'payer_phone' => $data['payer_phone'] ?? ($customer?->phone_primary ?? $reservation?->customer_phone),
                'amount' => $amount,
                'payment_method' => $method,
                'bank_account_label' => $data['bank_account_label'] ?? null,
                'bank_reference' => $data['bank_reference'] ?? null,
                'stamp_duty_applicable' => $stampApplicable,
                'stamp_duty_fee' => $stampApplicable ? $stampFee : 0.0,
                'status' => $isCheque ? 'Pending_Clearance' : 'Posted',
                'received_by_id' => $data['received_by_id'] ?? auth()->id(),
                'notes' => $data['notes'] ?? null,
            ]);

            if ($isCheque) {
                ChequeRegister::create([
                    'payment_receipt_id' => $receipt->id,
                    'customer_id' => $customerId,
                    'cheque_no' => (string) ($data['cheque_no'] ?? 'CHQ-PENDING'),
                    'bank_name' => (string) ($data['bank_name'] ?? 'Commercial Bank'),
                    'branch_name' => $data['branch_name'] ?? null,
                    'cheque_date' => $data['cheque_date'] ?? $receipt->receipt_date->toDateString(),
                    'amount' => $amount,
                    'status' => 'Received',
                    'handled_by_id' => $data['received_by_id'] ?? auth()->id(),
                ]);
            } else {
                $this->applyPostedReceiptCredit($receipt);
                $this->dispatchReceiptPostedAlert($receipt);
            }

            return $receipt->fresh(['cheques', 'reservation', 'customer']);
        });
    }

    /**
     * Mark a Cheque as Deposited in the bank without releasing funds yet.
     */
    public function markChequeDeposited(ChequeRegister $cheque, User $actor, ?string $depositDate = null): void
    {
        $cheque->update([
            'status' => 'Deposited',
            'deposit_date' => $depositDate ?? now()->toDateString(),
            'handled_by_id' => $actor->id,
        ]);
    }

    /**
     * Clear a Cheque, mark linked receipt Posted, and apply the financial credit.
     */
    public function clearCheque(ChequeRegister $cheque, User $actor): void
    {
        DB::transaction(function () use ($cheque, $actor): void {
            if ($cheque->status === 'Cleared') {
                return;
            }

            $cheque->update([
                'status' => 'Cleared',
                'cleared_date' => now()->toDateString(),
                'handled_by_id' => $actor->id,
            ]);

            $receipt = $cheque->paymentReceipt()->lockForUpdate()->firstOrFail();

            if ($receipt->status !== 'Posted') {
                $receipt->status = 'Posted';
                $receipt->save();
                $this->applyPostedReceiptCredit($receipt);
                $this->dispatchReceiptPostedAlert($receipt);
            }
        });
    }

    /**
     * Mark a Cheque as Bounced, reverse the linked PaymentReceipt, and undo any prior financial credit.
     */
    public function markChequeBounced(ChequeRegister $cheque, string $reason, float $bankCharges, User $actor): void
    {
        DB::transaction(function () use ($cheque, $reason, $bankCharges, $actor): void {
            $cheque->update([
                'status' => 'Bounced',
                'bounced_date' => now()->toDateString(),
                'bounce_reason' => $reason,
                'bank_charges' => round($bankCharges, 2),
                'handled_by_id' => $actor->id,
            ]);

            $receipt = $cheque->paymentReceipt()->lockForUpdate()->firstOrFail();

            $this->reversePostedReceiptCredit($receipt);

            $receipt->update([
                'status' => 'Reversed',
                'reversed_by_id' => $actor->id,
                'reversal_reason' => "Cheque #{$cheque->cheque_no} bounced: {$reason}",
            ]);

            app(NotificationDispatchService::class)->sendSmsFromTemplate(
                eventType: 'cheque_bounced',
                templateKey: 'sms_template_cheque_bounced',
                defaultTemplate: 'URGENT: Dear {customer_name}, cheque for Receipt {receipt_no} (Rs. {amount}) was returned unpaid. Please contact Accounts immediately. - Win Win Solutions',
                recipientPhone: $receipt->payer_phone ?? $receipt->customer?->phone_primary,
                recipientName: $receipt->payer_name,
                placeholders: [
                    'customer_name' => $receipt->payer_name,
                    'receipt_no' => $receipt->receipt_no,
                    'amount' => number_format((float) $receipt->amount, 2),
                ],
                notifiable: $cheque,
                toggleKey: 'notify_on_cheque_status'
            );
        });
    }

    protected function dispatchReceiptPostedAlert(PaymentReceipt $receipt): void
    {
        $receipt->loadMissing(['project', 'reservation', 'customer']);
        $phone = $receipt->payer_phone ?? $receipt->customer?->phone_primary;
        if (! $phone) {
            return;
        }

        $balance = 0.0;
        if ($receipt->reservation) {
            $balance = max(0.0, round((float) $receipt->reservation->net_selling_price - (float) $receipt->reservation->current_payment, 2));
        }

        app(NotificationDispatchService::class)->sendSmsFromTemplate(
            eventType: 'receipt_posted',
            templateKey: 'sms_template_receipt_posted',
            defaultTemplate: 'Dear {customer_name}, we received Rs. {amount} (Receipt {receipt_no}) for {project_name}. Balance: Rs. {balance}. - Win Win Solutions',
            recipientPhone: $phone,
            recipientName: $receipt->payer_name,
            placeholders: [
                'customer_name' => $receipt->payer_name,
                'receipt_no' => $receipt->receipt_no,
                'amount' => number_format((float) $receipt->amount, 2),
                'project_name' => $receipt->project?->name ?? 'Win Win Solutions',
                'balance' => number_format($balance, 2),
            ],
            notifiable: $receipt,
            toggleKey: 'notify_on_receipt_posted'
        );
    }

    /**
     * Apply the credit of a Posted PaymentReceipt to Reservation, EP Loan, or Brokerage Commission
     * and store an exact reversal snapshot so future bounces/reversals restore exact prior balances.
     */
    protected function applyPostedReceiptCredit(PaymentReceipt $receipt): void
    {
        $amount = (float) $receipt->amount;
        $snapshot = ['type' => $receipt->receipt_type, 'amount' => $amount];

        if (
            in_array($receipt->receipt_type, ['Reservation_Deposit', 'Outright_Settlement'], true)
            && $receipt->project_reservation_id
        ) {
            $reservation = ProjectReservation::query()
                ->lockForUpdate()
                ->find($receipt->project_reservation_id);

            if ($reservation) {
                $previousPaid = (float) $reservation->current_payment;
                $previousStatus = $reservation->status;
                $newPaid = round($previousPaid + $amount, 2);

                $snapshot['reservation_id'] = $reservation->id;
                $snapshot['previous_payment'] = $previousPaid;
                $snapshot['previous_status'] = $previousStatus;

                $reservation->current_payment = $newPaid;
                $reservation->down_payment_paid = $newPaid;

                $netPrice = (float) $reservation->net_selling_price;
                $minDp = (float) $reservation->minimum_down_payment;

                $discountBlocked = (float) $reservation->discount_amount > 0
                    && in_array($reservation->discount_approval_status, ['Pending', 'Rejected'], true);

                if (! $discountBlocked) {
                    if ($netPrice > 0 && $newPaid >= $netPrice) {
                        $reservation->status = 'Settled';
                    } elseif ($minDp > 0 && $newPaid >= $minDp && in_array($reservation->status, ['Booked_Pending_Advance', 'Advance_Paid', 'Pending'], true)) {
                        $reservation->status = 'Confirmed';
                    } elseif ($newPaid > 0 && in_array($reservation->status, ['Booked_Pending_Advance', 'Pending'], true)) {
                        $reservation->status = 'Advance_Paid';
                    }
                } elseif ($newPaid > 0 && in_array($reservation->status, ['Booked_Pending_Advance', 'Pending'], true)) {
                    $reservation->status = 'Advance_Paid';
                }

                $reservation->save();

                if ($reservation->customer_id && $reservation->customer && $reservation->customer->status === 'Prospect') {
                    $reservation->customer->update(['status' => 'Active_Buyer']);
                }
            }
        } elseif ($receipt->receipt_type === 'EP_Rental' && $receipt->project_reservation_id) {
            $schedule = EasyPaymentSchedule::query()
                ->where('reservation_id', $receipt->project_reservation_id)
                ->first();

            if ($schedule) {
                $beforeEntries = $schedule->repaymentEntries()
                    ->get()
                    ->mapWithKeys(fn (LoanRepaymentEntry $e) => [
                        $e->id => [
                            'delay_days' => $e->delay_days,
                            'delay_interest_charged' => $e->delay_interest_charged,
                            'delay_interest_paid' => $e->delay_interest_paid,
                            'capital_paid' => $e->capital_paid,
                            'interest_paid' => $e->interest_paid,
                            'total_paid' => $e->total_paid,
                            'paid_date' => $e->paid_date?->toDateString(),
                            'receipt_no' => $e->receipt_no,
                            'status' => $e->status,
                        ],
                    ])
                    ->all();

                EasyPaymentCalculator::recordPayment(
                    schedule: $schedule,
                    amountPaid: $amount,
                    paidDate: $receipt->receipt_date,
                    receiptNo: $receipt->receipt_no,
                    cashierId: $receipt->received_by_id,
                    remarks: "Unified Cashier Receipt {$receipt->receipt_no}"
                );

                $snapshot['schedule_id'] = $schedule->id;
                $snapshot['previous_schedule_status'] = $schedule->status;
                $snapshot['entries_before'] = $beforeEntries;
            }
        } elseif ($receipt->receipt_type === 'Brokerage_Commission' && $receipt->brokerage_commission_id) {
            $commission = BrokerageCommission::find($receipt->brokerage_commission_id);
            if ($commission) {
                $snapshot['commission_id'] = $commission->id;
                $snapshot['previous_status'] = $commission->status;
                $snapshot['previous_paid_at'] = $commission->paid_at?->toDateString();

                $totalPosted = (float) PaymentReceipt::query()
                    ->where('brokerage_commission_id', $commission->id)
                    ->where('status', 'Posted')
                    ->sum('amount');

                if ($totalPosted >= (float) $commission->commission_amount && (float) $commission->commission_amount > 0) {
                    $commission->update([
                        'status' => 'Paid',
                        'paid_at' => $receipt->receipt_date->toDateString(),
                    ]);
                } elseif ($totalPosted > 0) {
                    $commission->update(['status' => 'Invoiced']);
                }
            }
        } elseif ($receipt->receipt_type === 'Contract_Milestone' && $receipt->contract_milestone_id) {
            $milestone = ContractMilestone::query()->lockForUpdate()->find($receipt->contract_milestone_id);
            if ($milestone) {
                $contract = ServiceContract::query()->lockForUpdate()->find($milestone->service_contract_id);
                $prevPaid = (float) $milestone->paid_amount;
                $prevStatus = $milestone->status;
                $newPaid = round($prevPaid + $amount, 2);

                $snapshot['milestone_id'] = $milestone->id;
                $snapshot['contract_id'] = $contract?->id;
                $snapshot['previous_milestone_paid'] = $prevPaid;
                $snapshot['previous_milestone_status'] = $prevStatus;
                $snapshot['previous_contract_collected'] = (float) ($contract?->total_collected ?? 0);

                $milestone->paid_amount = $newPaid;
                $netPayable = (float) $milestone->net_payable;
                $milestone->status = ($netPayable > 0 && $newPaid >= $netPayable)
                    ? 'Paid'
                    : ($newPaid > 0 ? 'Partially_Paid' : $milestone->status);
                $milestone->save();

                if ($contract) {
                    $contract->update([
                        'total_collected' => round((float) $contract->milestones()->sum('paid_amount'), 2),
                    ]);
                }
            }
        }

        $receipt->reversal_snapshot_json = $snapshot;
        $receipt->saveQuietly();
    }

    /**
     * Reverse any financial balance previously credited by a Posted receipt.
     */
    protected function reversePostedReceiptCredit(PaymentReceipt $receipt): void
    {
        if ($receipt->status !== 'Posted' || empty($receipt->reversal_snapshot_json)) {
            return;
        }

        $snapshot = $receipt->reversal_snapshot_json;
        $amount = (float) $receipt->amount;

        if (! empty($snapshot['reservation_id'])) {
            $reservation = ProjectReservation::query()->lockForUpdate()->find($snapshot['reservation_id']);
            if ($reservation) {
                $restored = max(0.0, round((float) $reservation->current_payment - $amount, 2));
                $reservation->current_payment = $restored;
                $reservation->down_payment_paid = $restored;

                if ($restored < (float) $reservation->net_selling_price && $reservation->status === 'Settled') {
                    $reservation->status = $restored >= (float) $reservation->minimum_down_payment ? 'Confirmed' : 'Pending';
                    if ($reservation->lot) {
                        $reservation->lot->update(['status' => 'Reserved', 'sold_date' => null]);
                    }
                } elseif ($restored < (float) $reservation->minimum_down_payment && $reservation->status === 'Confirmed') {
                    $reservation->status = 'Pending';
                }

                $reservation->save();
            }
        }

        if (! empty($snapshot['schedule_id']) && ! empty($snapshot['entries_before'])) {
            foreach ($snapshot['entries_before'] as $entryId => $state) {
                if ($entry = LoanRepaymentEntry::find($entryId)) {
                    $entry->update($state);
                }
            }
            if ($schedule = EasyPaymentSchedule::find($snapshot['schedule_id'])) {
                $schedule->update(['status' => $snapshot['previous_schedule_status'] ?? 'Active']);
            }
        }

        if (! empty($snapshot['commission_id'])) {
            if ($commission = BrokerageCommission::find($snapshot['commission_id'])) {
                $commission->update([
                    'status' => $snapshot['previous_status'] ?? 'Pending',
                    'paid_at' => $snapshot['previous_paid_at'] ?? null,
                ]);
            }
        }

        if (! empty($snapshot['milestone_id'])) {
            if ($milestone = ContractMilestone::query()->lockForUpdate()->find($snapshot['milestone_id'])) {
                $restoredPaid = max(0.0, round((float) $milestone->paid_amount - $amount, 2));
                $netPayable = (float) $milestone->net_payable;
                $restoredStatus = $restoredPaid <= 0.01
                    ? ($milestone->invoice_no ? 'Invoiced' : 'Pending')
                    : ($restoredPaid >= $netPayable ? 'Paid' : 'Partially_Paid');

                $milestone->update([
                    'paid_amount' => $restoredPaid,
                    'status' => $restoredStatus,
                ]);

                if (! empty($snapshot['contract_id']) && ($contract = ServiceContract::find($snapshot['contract_id']))) {
                    $contract->update([
                        'total_collected' => round((float) $contract->milestones()->sum('paid_amount'), 2),
                    ]);
                }
            }
        }
    }
}
