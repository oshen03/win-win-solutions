<?php

namespace App\Actions\V1;

use App\Models\BrokerageLead;

class SubmitInquiryAction
{
    /**
     * Persist a new buyer/customer lead inquiry from the headless frontend.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): BrokerageLead
    {
        return BrokerageLead::create([
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'],
            'customer_email' => $data['customer_email'] ?? null,
            'property_id' => $data['property_id'] ?? null,
            'budget_max' => $data['budget'] ?? null,
            'stage' => 'New',
            'inquiry_date' => now(),
            'notes' => $data['notes'] ?? 'Web Portal API inquiry submission.',
        ]);
    }
}
