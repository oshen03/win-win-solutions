<?php

namespace App\Actions\FieldIntake;

use App\Models\ExpenseVoucher;
use App\Models\User;

class SubmitFieldExpenseClaimAction
{
    /**
     * Submit a field petty cash / site expense claim directly into the Accounts Pending_Approval queue.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data, User $actor): ExpenseVoucher
    {
        return ExpenseVoucher::create([
            'expense_date' => $data['expense_date'] ?? now()->toDateString(),
            'project_id' => $data['project_id'] ?? null,
            'service_contract_id' => $data['service_contract_id'] ?? null,
            'cost_category_id' => $data['cost_category_id'] ?? null,
            'vendor_name' => (string) $data['vendor_name'],
            'description' => (string) $data['description'],
            'amount' => round((float) $data['amount'], 2),
            'payment_method' => $data['payment_method'] ?? 'Petty_Cash',
            'receipt_file_path' => $data['receipt_file_path'] ?? null,
            'status' => 'Pending_Approval',
            'requested_by_id' => $actor->id,
        ]);
    }
}
