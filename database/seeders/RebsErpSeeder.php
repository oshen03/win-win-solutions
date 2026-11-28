<?php

namespace Database\Seeders;

use App\Models\BlockOutPlan;
use App\Models\CustomerLetter;
use App\Models\DeedTransfer;
use App\Models\LandIntroducer;
use App\Models\LandOwner;
use App\Models\Project;
use App\Models\ProjectCostCategory;
use App\Models\ProjectCostItem;
use App\Models\ProjectLandOwner;
use App\Models\ProjectLot;
use App\Models\ProjectReservation;
use App\Models\User;
use App\Services\CustomerLetterPdfService;
use App\Services\EasyPaymentCalculator;
use App\Services\ProjectFinancialCalculator;
use Illuminate\Database\Seeder;

class RebsErpSeeder extends Seeder
{
    public function run(): void
    {
        $director = User::where('email', 'director@winwinsolutions.lk')->first() ?? User::first();
        $salesAgent = User::where('email', 'sales@winwinsolutions.lk')->first() ?? $director;

        // 1. Seed Land Introducers
        $introducer1 = LandIntroducer::updateOrCreate(
            ['nic' => '681420912V'],
            [
                'name' => 'Tikiri Banda',
                'phone' => '0752592199',
                'commission_rate' => 1.50,
                'address' => 'Gurudeniya, Kandy',
                'notes' => 'Primary land scout for Central & Sabaragamuwa provinces.',
            ]
        );

        $introducer2 = LandIntroducer::updateOrCreate(
            ['nic' => '752180445V'],
            [
                'name' => 'W. M. Senanayake',
                'phone' => '0771122334',
                'commission_rate' => 2.00,
                'address' => 'Kandy Road, Kegalle',
                'notes' => 'Commercial & residential estate introducer for Kegalle District.',
            ]
        );

        // 2. Link existing Mailapitiya project if present
        if ($mailapitiya = Project::where('code', 'PRJ-CAB-001')->first()) {
            $mailapitiya->update([
                'introducer_id' => $introducer1->id,
                'introduced_date' => '2024-10-25',
                'property_name_as_per_deed' => 'Hathbawa Lakeside Estate',
                'district' => 'Kandy',
                'local_authority' => 'Pathahewaheta Pradeshiya Sabha',
                'street_address' => 'Hathbawa Road, Mailapitiya, Kandy',
                'plan_number' => 'Plan No 2024/811',
                'deed_number' => 'Deed No 3104',
                'drawn_by' => 'K.B. Ratnayake (Lic. Surveyor)',
                'drawn_date' => '2024-10-30',
                'attest_by' => 'AAL S. Wijesekara',
                'attest_date' => '2024-11-09',
            ]);

            $owner1 = LandOwner::updateOrCreate(
                ['nic' => '841520981V'],
                [
                    'name' => 'Mr Asitha Bandara Herath',
                    'phone' => '0706373040',
                    'address' => 'Hathbawa, Mailapitiya Kandy',
                ]
            );

            ProjectLandOwner::updateOrCreate(
                ['project_id' => $mailapitiya->id, 'land_owner_id' => $owner1->id],
                ['ownership_share_pct' => 100.00]
            );
        }

        // 3. Seed Dedicated REBS Sample Project: "Heritage - 1" (Multi-Lot)
        $heritage = Project::updateOrCreate(
            ['code' => 'PRJ-HER-001'],
            [
                'name' => 'Heritage - 1',
                'location' => 'Ranwala, Kegalle',
                'property_name_as_per_deed' => 'Ranwala Heritage Estate (Part A & B)',
                'district' => 'Kegalle',
                'local_authority' => 'Kegalle Urban Council',
                'street_address' => 'Kandy Road, Ranwala, Kegalle',
                'branch' => 'Kegalle',
                'date_of_purchase' => '2026-06-15',
                'selling_starts_on' => '2026-08-01',
                'introduced_date' => '2026-06-01',
                'introducer_id' => $introducer2->id,
                'introducer_name' => $introducer2->name,
                'introducer_phone' => $introducer2->phone,
                'introducer_address' => $introducer2->address,
                'introducer_commission' => 450000,
                'project_period_months' => 9,
                'development_period_months' => 3,
                'selling_period_months' => 6,
                'extent_acres' => 1,
                'extent_roods' => 1,
                'extent_perches' => 20.00,
                'total_reservations_perches' => 25.00,
                'saleable_perches' => 195.00,
                'residential_perches' => 195.00,
                'commercial_perches' => 0,
                'total_land_price' => 22000000,
                'perch_cost_price' => 100000,
                'plan_number' => 'Plan No 2026/4412',
                'deed_number' => 'Deed No 8812',
                'drawn_by' => 'T. B. Wijeratne (Lic. Surveyor)',
                'drawn_date' => '2026-06-10',
                'attest_by' => 'AAL K. Jayasinghe',
                'attest_date' => '2026-06-15',
                'status' => 'Selling',
                'approval_stage' => 'Director Approved',
                'director_approved_at' => '2026-06-20 11:00:00',
                'director_approved_by' => $director?->id,
                'created_by_user_id' => $director?->id,
                'land_remarks' => 'Prime elevated residential development 1.5km from Kegalle town.',
                'environment_data' => '3-phase electricity, municipal pipe-borne water, 20ft tarred access.',
                'notes' => 'Flagship REBS residential subdivision in Kegalle Urban Council.',
            ]
        );

        // Co-owners for Heritage - 1
        $heritageOwnerA = LandOwner::updateOrCreate(
            ['nic' => '651120334V'],
            ['name' => 'Mr. R. M. Karunaratne', 'phone' => '0714455661', 'address' => 'Ranwala, Kegalle']
        );
        $heritageOwnerB = LandOwner::updateOrCreate(
            ['nic' => '685900112V'],
            ['name' => 'Mrs. C. K. Karunaratne', 'phone' => '0714455662', 'address' => 'Ranwala, Kegalle']
        );
        ProjectLandOwner::updateOrCreate(
            ['project_id' => $heritage->id, 'land_owner_id' => $heritageOwnerA->id],
            ['ownership_share_pct' => 50.00]
        );
        ProjectLandOwner::updateOrCreate(
            ['project_id' => $heritage->id, 'land_owner_id' => $heritageOwnerB->id],
            ['ownership_share_pct' => 50.00]
        );

        // Cost Ledger for Heritage - 1
        $purchaseCat = ProjectCostCategory::firstOrCreate(['name' => 'Purchases Consideration'], ['type' => 'purchase', 'sort_order' => 10]);
        $civilCat = ProjectCostCategory::firstOrCreate(['name' => 'Road Construction'], ['type' => 'civil', 'sort_order' => 80]);

        ProjectCostItem::updateOrCreate(
            ['project_id' => $heritage->id, 'item_name' => 'Purchases Price'],
            ['category_id' => $purchaseCat->id, 'budgeted_amount' => 22000000, 'actual_amount' => 22000000, 'sort_order' => 1]
        );
        ProjectCostItem::updateOrCreate(
            ['project_id' => $heritage->id, 'item_name' => 'Internal Tarred Road & Concrete Drains'],
            ['category_id' => $civilCat->id, 'budgeted_amount' => 4500000, 'actual_amount' => 4500000, 'sort_order' => 2]
        );

        // 4. Block-Out Plan for Heritage - 1
        $blockOutPlan = BlockOutPlan::updateOrCreate(
            ['project_id' => $heritage->id, 'plan_number' => 'BOP-HER-2026-01'],
            [
                'total_blocks' => 4,
                'salable_area_perch' => 195.00,
                'common_area_perch' => 25.00,
                'drawn_by' => 'T. B. Wijeratne (Lic. Surveyor)',
                'drawn_date' => '2026-07-01',
                'finance_cost' => 1250000,
                'status' => 'Active',
            ]
        );

        // Lots for Heritage - 1
        $lotDefs = [
            ['seq' => 1, 'number' => 'Lot 01', 'extent' => 50.0, 'price' => 250000, 'status' => 'Sold'],
            ['seq' => 2, 'number' => 'Lot 02', 'extent' => 48.0, 'price' => 240000, 'status' => 'Reserved'],
            ['seq' => 3, 'number' => 'Lot 03', 'extent' => 48.5, 'price' => 235000, 'status' => 'Available'],
            ['seq' => 4, 'number' => 'Lot 04', 'extent' => 48.5, 'price' => 230000, 'status' => 'Available'],
        ];

        $lotsByNumber = [];
        foreach ($lotDefs as $ld) {
            $lotsByNumber[$ld['number']] = ProjectLot::updateOrCreate(
                ['project_id' => $heritage->id, 'lot_number' => $ld['number']],
                [
                    'block_out_plan_id' => $blockOutPlan->id,
                    'plan_sequence' => $ld['seq'],
                    'lot_extent' => $ld['extent'],
                    'perch_price' => $ld['price'],
                    'sale_price' => round($ld['extent'] * $ld['price'], 2),
                    'status' => $ld['status'],
                ]
            );
        }

        ProjectFinancialCalculator::calculateCumulativeAndPerPerch($heritage);

        // 5. Outright Reservation (HED00466)
        $outrightRes = ProjectReservation::updateOrCreate(
            ['reservation_code' => 'HED00466'],
            [
                'project_id' => $heritage->id,
                'lot_id' => $lotsByNumber['Lot 01']->id,
                'reservation_type' => 'Sales',
                'sales_division' => 'Kegalle',
                'sales_officer_id' => $salesAgent?->id,
                'reservation_date' => '2026-08-10',
                'customer_name' => 'Mr. Nimal Bandara',
                'customer_nic' => '792341890V',
                'customer_phone' => '077 554 9910',
                'customer_email' => 'nimal.bandara@example.lk',
                'customer_address' => 'No 24, Circular Road, Kegalle',
                'land_extent' => 50.0,
                'perch_price' => 250000,
                'la_tax_pct' => 1.00,
                'vat_pct' => 15.00,
                'other_tax' => 0,
                'discount_amount' => 500000,
                'discount_reason' => 'Full outright settlement incentive',
                'purchase_mode' => 'Outright',
                'down_payment_pct' => 100.00,
                'non_refundable_deposit' => 100000,
                'down_payment_paid' => 14000000,
                'down_payment_due_date' => '2026-08-20',
                'full_payment_due_date' => '2026-09-05',
                'status' => 'Settled',
                'remarks' => 'Settled via bank draft. Ready for deed transfer.',
            ]
        );

        // 6. Easy Payment Reservation (HED00467) & Active Loan Account + Payment History
        $epRes = ProjectReservation::updateOrCreate(
            ['reservation_code' => 'HED00467'],
            [
                'project_id' => $heritage->id,
                'lot_id' => $lotsByNumber['Lot 02']->id,
                'reservation_type' => 'Sales',
                'sales_division' => 'Kegalle',
                'sales_officer_id' => $salesAgent?->id,
                'reservation_date' => '2026-08-15',
                'customer_name' => 'Mrs. Dilani Perera',
                'customer_nic' => '865120987V',
                'customer_phone' => '071 883 2201',
                'customer_email' => 'dilani.p@example.lk',
                'customer_address' => 'No 12, Temple View, Mawanella',
                'land_extent' => 48.0,
                'perch_price' => 240000,
                'la_tax_pct' => 1.00,
                'vat_pct' => 15.00,
                'other_tax' => 0,
                'discount_amount' => 0,
                'purchase_mode' => 'Easy_Payment',
                'down_payment_pct' => 30.00,
                'non_refundable_deposit' => 100000,
                'down_payment_paid' => 4009920,
                'down_payment_due_date' => '2026-08-30',
                'full_payment_due_date' => '2031-08-30',
                'status' => 'Confirmed',
                'remarks' => '60-month Easy Payment facility approved.',
            ]
        );

        $epSchedule = EasyPaymentCalculator::initializeLoanAccountForReservation($epRes, 60, 18.0);
        if (! $epSchedule->repaymentEntries()->where('status', 'Paid')->exists()) {
            EasyPaymentCalculator::recordPayment(
                $epSchedule,
                (float) $epSchedule->monthly_rental * 2,
                now()->subDays(10),
                'RCP-2026-0001',
                $director?->id,
                'Initial 2 monthly rentals collected'
            );
        }

        // 7. Legal & Deed Transfer Folio for Lot 01
        DeedTransfer::updateOrCreate(
            ['project_id' => $heritage->id, 'lot_id' => $lotsByNumber['Lot 01']->id],
            [
                'reservation_id' => $outrightRes->id,
                'instruction_received_date' => '2026-09-06',
                'stamp_payable_amount' => 495000,
                'stamp_paid_amount' => 495000,
                'stamp_request_date' => '2026-09-08',
                'stamp_paid_date' => '2026-09-12',
                'assigned_lawyer' => 'AAL K. Jayasinghe',
                'deed_date' => '2026-09-18',
                'deed_no' => '4108',
                'daybook_no' => 'DB-2026-119',
                'lr_submission_date' => '2026-09-22',
                'lr_registered_date' => '2026-10-10',
                'registered_folio_no' => 'F-88/21',
                'registered_by_staff_id' => $director?->id,
                'handover_method' => 'Hand_Delivery',
                'handover_date' => '2026-10-15',
                'issued_by_staff_id' => $director?->id,
                'received_by_name' => 'Mr. Nimal Bandara',
                'remarks' => 'Original deed and certified plan handed over to purchaser.',
            ]
        );

        // 8. Customer Lifecycle Letters (1 unprinted in queue, 1 printed in audit log)
        $advLetter = CustomerLetter::firstOrNew([
            'reservation_id' => $outrightRes->id,
            'letter_type' => 'Advance_1st',
        ]);
        if (! $advLetter->exists) {
            $advLetter->reference_no = 'WW/ADV/2026/0001';
            $advLetter->generated_at = now();
            $advLetter->issued_by_id = $director?->id;
            $advLetter->content_payload = CustomerLetterPdfService::buildDefaultPayload($advLetter);
            $advLetter->save();
        }

        $epLetter = CustomerLetter::firstOrNew([
            'reservation_id' => $epRes->id,
            'letter_type' => 'EP_1st',
        ]);
        if (! $epLetter->exists) {
            $epLetter->reference_no = 'WW/EP1/2026/0002';
            $epLetter->generated_at = now()->subDays(5);
            $epLetter->printed_at = now()->subDays(5);
            $epLetter->issued_by_id = $director?->id;
            $epLetter->content_payload = CustomerLetterPdfService::buildDefaultPayload($epLetter);
            $epLetter->save();
        }
    }
}
