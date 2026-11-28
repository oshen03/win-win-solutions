<?php

namespace App\Actions\FieldIntake;

use App\Models\BrokerageInspection;
use App\Models\BrokerageLead;
use App\Models\Customer;
use App\Models\User;

class SubmitFieldInspectionAction
{
    /**
     * Record a mobile field site visit check-in against a BrokerageProperty or ProjectLot.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data, User $actor): BrokerageInspection
    {
        $leadId = $data['lead_id'] ?? null;
        $propertyId = $data['property_id'] ?? null;
        $lotId = $data['lot_id'] ?? null;

        if (! $leadId && ! empty($data['customer_id'])) {
            $customer = Customer::find($data['customer_id']);
            if ($customer) {
                $lead = BrokerageLead::create([
                    'property_id' => $propertyId,
                    'customer_id' => $customer->id,
                    'customer_name' => $customer->full_name,
                    'customer_phone' => $customer->phone_primary,
                    'customer_email' => $customer->email,
                    'stage' => 'Inspection Scheduled',
                    'assigned_to_user_id' => $actor->id,
                    'inquiry_date' => now()->toDateString(),
                ]);
                $leadId = $lead->id;
            }
        } elseif (! $leadId && ! empty($data['quick_lead_name'])) {
            $lead = BrokerageLead::create([
                'property_id' => $propertyId,
                'customer_name' => (string) $data['quick_lead_name'],
                'customer_phone' => (string) ($data['quick_lead_phone'] ?? 'Pending'),
                'stage' => 'Inspection Scheduled',
                'assigned_to_user_id' => $actor->id,
                'inquiry_date' => now()->toDateString(),
            ]);
            $leadId = $lead->id;
        }

        $inspection = BrokerageInspection::create([
            'property_id' => $propertyId,
            'lot_id' => $lotId,
            'lead_id' => $leadId,
            'agent_user_id' => $actor->id,
            'inspection_date' => $data['inspection_date'] ?? now(),
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'interest_temperature' => $data['interest_temperature'] ?? 'Warm',
            'offered_price' => $data['offered_price'] ?? null,
            'customer_feedback' => $data['customer_feedback'] ?? null,
            'objections' => $data['objections'] ?? null,
            'next_follow_up_date' => $data['next_follow_up_date'] ?? null,
            'photo_path' => $data['photo_path'] ?? null,
            'status' => 'Completed',
        ]);

        if ($leadId && ($lead = BrokerageLead::find($leadId))) {
            $newStage = ($data['interest_temperature'] ?? '') === 'Hot' ? 'Negotiation' : 'Inspection Scheduled';
            $lead->update([
                'stage' => $lead->stage === 'Closed - Deal Won' ? $lead->stage : $newStage,
                'notes' => trim(($lead->notes ? $lead->notes . "\n" : '') . now()->format('d M Y') . ": Field visit ({$inspection->interest_temperature}) — " . ($data['objections'] ?? $data['customer_feedback'] ?? '')),
            ]);
        }

        return $inspection->fresh(['property', 'lot', 'lead']);
    }
}
