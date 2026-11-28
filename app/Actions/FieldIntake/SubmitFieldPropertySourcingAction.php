<?php

namespace App\Actions\FieldIntake;

use App\Models\BrokerageProperty;
use App\Models\User;
use App\Services\LandExtentConverter;
use App\Services\SystemSettingsService;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Schema;

class SubmitFieldPropertySourcingAction
{
    /**
     * Submit a field-sourced brokerage property into Pending_Review status for admin verification.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data, User $actor): BrokerageProperty
    {
        $settings = app(SystemSettingsService::class);
        $acs = (float) ($data['extent_acres'] ?? 0);
        $rds = (float) ($data['extent_roods'] ?? 0);
        $pcs = (float) ($data['extent_perches'] ?? 0);
        $totalPerches = LandExtentConverter::toPerches($acs, $rds, $pcs);

        $netPrice = (float) ($data['expected_net_price'] ?? $data['asking_price'] ?? 0);
        $askingPrice = (float) ($data['asking_price'] ?? $netPrice);

        $property = BrokerageProperty::create([
            'title' => (string) $data['title'],
            'property_type' => (string) ($data['property_type'] ?? 'Bare Land'),
            'district' => (string) ($data['district'] ?? 'Kegalle'),
            'city' => (string) ($data['city'] ?? $data['district'] ?? 'Kegalle'),
            'address' => $data['address'] ?? null,
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'extent_acres' => $acs,
            'extent_roods' => $rds,
            'extent_perches' => $pcs,
            'total_extent_perches' => $totalPerches,
            'price_type' => $data['price_type'] ?? 'Total Price',
            'asking_price' => $askingPrice,
            'expected_net_price' => $netPrice,
            'agreed_commission_pct' => (float) ($data['agreed_commission_pct'] ?? $settings->getFloat('default_brokerage_fee_pct', 3.0)),
            'deed_type' => $data['deed_type'] ?? 'Sinnakkara',
            'seller_name' => $data['seller_name'],
            'seller_phone' => $data['seller_phone'],
            'seller_nic' => $data['seller_nic'] ?? null,
            'seller_address' => $data['seller_address'] ?? null,
            'signed_mandate_path' => $data['signed_mandate_path'] ?? null,
            'description' => $data['description'] ?? null,
            'status' => 'Pending_Review',
            'assigned_agent_id' => $actor->id,
            'field_officer_id' => $actor->id,
            'created_by' => $actor->id,
        ]);

        // Attach uploaded field photos / deed copies via Spatie MediaLibrary when supplied
        foreach (['property_photos' => 'property_photos', 'deed_copy' => 'deeds', 'survey_plan_copy' => 'survey_plans'] as $inputKey => $collection) {
            if (! empty($data[$inputKey])) {
                foreach ((array) $data[$inputKey] as $relPath) {
                    $absPath = storage_path('app/public/' . ltrim((string) $relPath, '/'));
                    if (is_file($absPath)) {
                        $property->addMedia($absPath)->preservingOriginal()->toMediaCollection($collection);
                    }
                }
            }
        }

        if (Schema::hasTable('notifications')) {
            $admins = User::whereHas('roles', fn ($q) => $q->whereIn('name', ['Super Admin', 'Director', 'Branch Manager']))->get();
            if ($admins->isNotEmpty()) {
                Notification::make()
                    ->title('New Field Property Intake')
                    ->body("{$actor->name} submitted '{$property->title}' ({$property->city}) for review.")
                    ->info()
                    ->sendToDatabase($admins);
            }
        }

        return $property->fresh();
    }
}
