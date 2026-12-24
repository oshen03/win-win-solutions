<?php

namespace Database\Seeders;

use App\Models\BrokerageCommission;
use App\Models\BrokerageInspection;
use App\Models\BrokerageLead;
use App\Models\BrokerageProperty;
use App\Models\EasyPaymentSchedule;
use App\Models\FinancialFeasibility;
use App\Models\Project;
use App\Models\ProjectCostCategory;
use App\Models\ProjectCostItem;
use App\Models\ProjectDevelopmentPlan;
use App\Models\ProjectLot;
use App\Models\ProjectReservation;
use App\Models\ProjectValuableItem;
use App\Models\User;
use App\Services\ProjectFinancialCalculator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class WinWinDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles & Permissions Setup
        $roles = [
            'Super Admin' => 'Super Admin',
            'Director' => 'Director / Super Admin',
            'Branch Manager' => 'Branch Manager',
            'Manager Accounts' => 'Manager Accounts',
            'Cashier' => 'Cashier',
            'Project Officer' => 'Project / Technical Officer',
            'Sales Officer' => 'Sales Officer',
            'Brokering Agent' => 'Brokering Agent / Sales Executive',
            'Legal Officer' => 'Legal Officer',
        ];

        foreach ($roles as $name => $displayName) {
            Role::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        // 2. Core Users Setup
        $director = User::firstOrCreate(
            ['email' => 'director@winwinsolutions.lk'],
            [
                'name' => 'Oshen Sathsara (Director)',
                'phone' => '071 897 4521',
                'designation' => 'Managing Director',
                'branch' => 'Head Office',
                'password' => Hash::make('WinWin@2026'),
                'is_active' => true,
            ]
        );
        $director->assignRole('Director');

        $branchMgr = User::firstOrCreate(
            ['email' => 'kandy.manager@winwinsolutions.lk'],
            [
                'name' => 'K. M. Bandara (Branch Manager)',
                'phone' => '077 542 1198',
                'designation' => 'Branch Manager - Central Province',
                'branch' => 'Kandy',
                'password' => Hash::make('WinWin@2026'),
                'is_active' => true,
            ]
        );
        $branchMgr->assignRole('Branch Manager');

        $accountsMgr = User::firstOrCreate(
            ['email' => 'accounts@winwinsolutions.lk'],
            [
                'name' => 'Sunil Jayasuriya (Accounts Manager)',
                'phone' => '070 332 8765',
                'designation' => 'Manager Accounts & Audits',
                'branch' => 'Head Office',
                'password' => Hash::make('WinWin@2026'),
                'is_active' => true,
            ]
        );
        $accountsMgr->assignRole('Manager Accounts');

        $projectOfficer = User::firstOrCreate(
            ['email' => 'technical@winwinsolutions.lk'],
            [
                'name' => 'Dhammika Perera (Technical Officer)',
                'phone' => '075 994 2130',
                'designation' => 'Senior Project / Technical Officer',
                'branch' => 'Kandy',
                'password' => Hash::make('WinWin@2026'),
                'is_active' => true,
            ]
        );
        $projectOfficer->assignRole('Project Officer');

        $salesAgent = User::firstOrCreate(
            ['email' => 'sales@winwinsolutions.lk'],
            [
                'name' => 'Roshan Wickrama (Senior Brokering Agent)',
                'phone' => '076 112 3498',
                'designation' => 'Real Estate Sales Executive',
                'branch' => 'Kegalle',
                'password' => Hash::make('WinWin@2026'),
                'is_active' => true,
            ]
        );
        $salesAgent->assignRole('Brokering Agent');

        // 3. Default Standard Cost Categories
        $categoriesData = [
            ['name' => 'Purchases Consideration', 'type' => 'purchase', 'sort_order' => 10],
            ['name' => 'Survey Cost', 'type' => 'survey', 'sort_order' => 20],
            ['name' => 'Fencing', 'type' => 'site_prep', 'sort_order' => 30],
            ['name' => 'Temporary Hut', 'type' => 'site_prep', 'sort_order' => 40],
            ['name' => 'Watcher Wages', 'type' => 'site_prep', 'sort_order' => 50],
            ['name' => 'Project Officer', 'type' => 'site_prep', 'sort_order' => 60],
            ['name' => 'Clearing', 'type' => 'site_prep', 'sort_order' => 70],
            ['name' => 'Road Construction', 'type' => 'civil', 'sort_order' => 80],
            ['name' => 'Boundaries', 'type' => 'civil', 'sort_order' => 90],
            ['name' => 'Drainage', 'type' => 'civil', 'sort_order' => 100],
            ['name' => 'Cabana & Structures', 'type' => 'civil', 'sort_order' => 110],
            ['name' => 'Filling & Levelling', 'type' => 'civil', 'sort_order' => 120],
            ['name' => 'Turfing', 'type' => 'civil', 'sort_order' => 130],
            ['name' => 'Water Supply', 'type' => 'utility', 'sort_order' => 140],
            ['name' => 'Electricity Supply', 'type' => 'utility', 'sort_order' => 150],
            ['name' => 'Fuel Expenses', 'type' => 'admin_marketing', 'sort_order' => 160],
            ['name' => 'Travelling & Other Expenses', 'type' => 'admin_marketing', 'sort_order' => 170],
            ['name' => 'Documentation Charges', 'type' => 'admin_marketing', 'sort_order' => 180],
            ['name' => 'Sales Day Expenses', 'type' => 'admin_marketing', 'sort_order' => 190],
            ['name' => 'Advertising', 'type' => 'admin_marketing', 'sort_order' => 200],
            ['name' => 'Local Authority Expenses', 'type' => 'authority', 'sort_order' => 210],
        ];

        $categories = [];
        foreach ($categoriesData as $cData) {
            $cat = ProjectCostCategory::firstOrCreate(['name' => $cData['name']], $cData);
            $categories[$cData['name']] = $cat;
        }

        // ==========================================
        // 4. PROJECT 1: FT Cabana Mailapitiya
        // ==========================================
        $mailapitiya = Project::updateOrCreate(
            ['code' => 'PRJ-CAB-001'],
            [
                'name' => 'FT Cabana Mailapitiya',
                'location' => 'Hathbawa, Mailapitiya Kandy',
                'branch' => 'Kandy',
                'date_of_purchase' => '2024-11-09',
                'selling_starts_on' => '2024-12-20',
                'project_period_months' => 9,
                'development_period_months' => 3,
                'selling_period_months' => 6,

                'landowner_name' => 'Mr Asitha Bandara Herath',
                'landowner_address' => 'Hathbawa, Mailapitiya Kandy',
                'landowner_phone' => '0706373040',
                'landowner_nic' => '841520981V',

                'introducer_name' => 'Tikiri Banda',
                'introducer_address' => 'Gurudeniya- Kandy',
                'introducer_phone' => '0752592199',
                'introducer_commission' => 38000,

                'acs' => 1,
                'rds' => 0,
                'pcs' => 9.5,
                'total_perches' => 169.5,
                'total_reservations_perches' => 0,
                'saleable_perches' => 169.5,
                'residential_perches' => 169.5,
                'commercial_perches' => 0,

                'negotiated_price_per_perch' => 22418.88,
                'total_purchase_price' => 3800000,

                'total_estimated_cost' => 8537000,
                'cost_per_perch' => 50365.78,
                'total_projected_sales' => 11865000,
                'avg_selling_price_per_perch' => 70000,
                'projected_profit' => 3328000,
                'avg_profit_per_perch' => 19634.22,

                'roi_on_cost' => 38.9832,
                'roi_on_sales' => 28.0489,
                'monthly_roi_on_cost' => 6.4972,
                'monthly_roi_on_sales' => 4.6748,

                'status' => 'Selling',
                'approval_stage' => 'Director Approved',
                'assistant_manager_approved_at' => '2024-11-10 10:30:00',
                'assistant_manager_user_id' => $branchMgr->id,
                'accounts_manager_approved_at' => '2024-11-12 14:15:00',
                'accounts_manager_user_id' => $accountsMgr->id,
                'branch_manager_approved_at' => '2024-11-15 16:00:00',
                'branch_manager_user_id' => $branchMgr->id,
                'director_approved_at' => '2024-11-18 11:00:00',
                'director_approved_by' => $director->id,
                'created_by_user_id' => $director->id,
                'notes' => 'Scenic lakeside land suitable for 4 luxury tourism cabanas with mountain view.',
            ]
        );

        // Mailapitiya Cost Items
        $mailapitiyaCostItems = [
            ['cat' => 'Purchases Consideration', 'name' => 'Purchases Price', 'budget' => 3800000, 'rate' => null],
            ['cat' => 'Purchases Consideration', 'name' => 'Stamp Fees (4%)', 'budget' => 151000, 'rate' => 0.04],
            ['cat' => 'Purchases Consideration', 'name' => 'Legal Fees (1%)', 'budget' => 38000, 'rate' => 0.01],
            ['cat' => 'Purchases Consideration', 'name' => 'Introducer Commission', 'budget' => 38000, 'rate' => null],
            ['cat' => 'Survey Cost', 'name' => 'Perimeter Survey', 'budget' => 50000, 'rate' => null],
            ['cat' => 'Survey Cost', 'name' => 'Demarcation of Boundaries', 'budget' => 20000, 'rate' => null],
            ['cat' => 'Survey Cost', 'name' => 'Labour Charges', 'budget' => 15000, 'rate' => null],
            ['cat' => 'Survey Cost', 'name' => 'Travelling', 'budget' => 15000, 'rate' => null],
            ['cat' => 'Fencing', 'name' => 'Parapet Walls', 'budget' => 50000, 'rate' => null],
            ['cat' => 'Temporary Hut', 'name' => 'Site Shed', 'budget' => 100000, 'rate' => null],
            ['cat' => 'Watcher Wages', 'name' => 'Security Watcher Wages', 'budget' => 60000, 'rate' => null],
            ['cat' => 'Project Officer', 'name' => 'Technical Officer Charges', 'budget' => 100000, 'rate' => null],
            ['cat' => 'Clearing', 'name' => 'Clearing of Trees & Roots', 'budget' => 100000, 'rate' => null],
            ['cat' => 'Clearing', 'name' => 'Clearing of Shrubs', 'budget' => 50000, 'rate' => null],
            ['cat' => 'Road Construction', 'name' => 'Earth Cutting', 'budget' => 300000, 'rate' => null],
            ['cat' => 'Boundaries', 'name' => 'Purchasing Boundary Stones', 'budget' => 40000, 'rate' => null],
            ['cat' => 'Boundaries', 'name' => 'Purchasing of Pegs', 'budget' => 10000, 'rate' => null],
            ['cat' => 'Boundaries', 'name' => 'Painting & Installing', 'budget' => 20000, 'rate' => null],
            ['cat' => 'Boundaries', 'name' => 'Fixing of Number Boards', 'budget' => 20000, 'rate' => null],
            ['cat' => 'Boundaries', 'name' => 'Zone Boards', 'budget' => 10000, 'rate' => null],
            ['cat' => 'Drainage', 'name' => 'Earth Drainage Works', 'budget' => 100000, 'rate' => null],
            ['cat' => 'Cabana & Structures', 'name' => 'Cabana Construction', 'budget' => 2500000, 'rate' => null],
            ['cat' => 'Water Supply', 'name' => 'Well Water Connection', 'budget' => 200000, 'rate' => null],
            ['cat' => 'Electricity Supply', 'name' => 'Electricity Line Extension', 'budget' => 100000, 'rate' => null],
            ['cat' => 'Fuel Expenses', 'name' => 'Project Officer Fuel', 'budget' => 200000, 'rate' => null],
            ['cat' => 'Travelling & Other Expenses', 'name' => 'Travelling & Miscellaneous', 'budget' => 100000, 'rate' => null],
            ['cat' => 'Documentation Charges', 'name' => 'Documentation & Filing', 'budget' => 50000, 'rate' => null],
            ['cat' => 'Sales Day Expenses', 'name' => 'Sales Launch Event', 'budget' => 50000, 'rate' => null],
            ['cat' => 'Advertising', 'name' => 'Banners & Road Signs', 'budget' => 100000, 'rate' => null],
            ['cat' => 'Advertising', 'name' => 'Hoardings & Billboards', 'budget' => 100000, 'rate' => null],
            ['cat' => 'Local Authority Expenses', 'name' => 'Pradeshiya Sabha Plan Approval', 'budget' => 50000, 'rate' => null],
        ];

        ProjectCostItem::where('project_id', $mailapitiya->id)->delete();
        $order = 1;
        foreach ($mailapitiyaCostItems as $ci) {
            $catId = $categories[$ci['cat']]->id ?? null;
            ProjectCostItem::create([
                'project_id' => $mailapitiya->id,
                'category_id' => $catId,
                'item_name' => $ci['name'],
                'budgeted_amount' => $ci['budget'],
                'actual_amount' => $ci['budget'],
                'rate' => $ci['rate'],
                'sort_order' => $order++,
            ]);
        }

        // Subdivided Lots for Mailapitiya (4 Lots totaling 169.5 perches)
        ProjectLot::where('project_id', $mailapitiya->id)->delete();
        $lotsData = [
            ['lot' => 'Lot 01 (Cabana Lakefront)', 'pcs' => 45.0, 'rate' => 75000, 'status' => 'Sold', 'method' => 'Outright', 'buyer' => 'Dr. Samantha W.'],
            ['lot' => 'Lot 02 (Cabana Plot 2)', 'pcs' => 40.0, 'rate' => 70000, 'status' => 'Sold', 'method' => 'Easy Payment', 'buyer' => 'Mr. C. Silva'],
            ['lot' => 'Lot 03 (Cabana Plot 3)', 'pcs' => 42.5, 'rate' => 70000, 'status' => 'Reserved', 'method' => 'Bank Loan', 'buyer' => 'Mrs. P. Fernando'],
            ['lot' => 'Lot 04 (Hill View Block)', 'pcs' => 42.0, 'rate' => 65000, 'status' => 'Available', 'method' => null, 'buyer' => null],
        ];
        foreach ($lotsData as $ld) {
            ProjectLot::create([
                'project_id' => $mailapitiya->id,
                'lot_number' => $ld['lot'],
                'extent_pcs' => $ld['pcs'],
                'price_per_perch' => $ld['rate'],
                'total_price' => round($ld['pcs'] * $ld['rate'], 2),
                'status' => $ld['status'],
                'sales_method' => $ld['method'],
                'buyer_name' => $ld['buyer'],
                'buyer_phone' => $ld['buyer'] ? '077 123 4567' : null,
                'sold_date' => $ld['status'] === 'Sold' ? '2025-01-15' : null,
            ]);
        }

        // Run calculation engine for Mailapitiya
        ProjectFinancialCalculator::calculateCumulativeAndPerPerch($mailapitiya);

        // ==========================================
        // 5. PROJECT 2: FT Cabana Hettimulla
        // ==========================================
        $hettimulla = Project::updateOrCreate(
            ['code' => 'PRJ-CAB-002'],
            [
                'name' => 'FT Cabana Hettimulla',
                'location' => 'Hettimulla Kegalle',
                'branch' => 'Kegalle',
                'date_of_purchase' => '2022-04-05',
                'selling_starts_on' => '2022-07-05',
                'project_period_months' => 3,
                'development_period_months' => 3,
                'selling_period_months' => 6,

                'landowner_name' => 'First Team Real Estate Co, Pvt Ltd',
                'landowner_address' => 'No 53 , Anagarika Dharmapala Mw, Kandy',
                'landowner_phone' => '081 5655564',

                'acs' => 2,
                'rds' => 1,
                'pcs' => 32.82,
                'total_perches' => 392.82,
                'total_reservations_perches' => 0,
                'saleable_perches' => 392.82,
                'residential_perches' => 392.82,
                'commercial_perches' => 0,

                'negotiated_price_per_perch' => 0,
                'total_purchase_price' => 0,

                'total_estimated_cost' => 174000000,
                'cost_per_perch' => 442950.97,
                'total_projected_sales' => 254999998.63,
                'avg_selling_price_per_perch' => 649152.28,
                'projected_profit' => 80999998.63,
                'avg_profit_per_perch' => 206201.31,

                'roi_on_cost' => 46.5517,
                'roi_on_sales' => 31.7647,
                'monthly_roi_on_cost' => 7.7586,
                'monthly_roi_on_sales' => 5.2941,

                'status' => 'Selling',
                'approval_stage' => 'Director Approved',
                'assistant_manager_approved_at' => '2022-04-10 09:00:00',
                'accounts_manager_approved_at' => '2022-04-12 11:30:00',
                'branch_manager_approved_at' => '2022-04-15 15:00:00',
                'director_approved_at' => '2022-04-20 10:00:00',
                'created_by_user_id' => $director->id,
                'director_approved_by' => $director->id,
                'notes' => 'Major luxury cabana resort community with swimming pool and landscaped gardens.',
            ]
        );

        $hettimullaCostItems = [
            ['cat' => 'Fencing', 'name' => 'Parapet Walls & Boundary Fencing', 'budget' => 12000000],
            ['cat' => 'Cabana & Structures', 'name' => 'Luxury Cabana Units Construction', 'budget' => 129000000],
            ['cat' => 'Turfing', 'name' => 'Landscaping & Lawn Turfing', 'budget' => 3000000],
            ['cat' => 'Water Supply', 'name' => 'Resort Swimming Pool & Water Treatment', 'budget' => 30000000],
        ];

        ProjectCostItem::where('project_id', $hettimulla->id)->delete();
        $order = 1;
        foreach ($hettimullaCostItems as $ci) {
            $catId = $categories[$ci['cat']]->id ?? null;
            ProjectCostItem::create([
                'project_id' => $hettimulla->id,
                'category_id' => $catId,
                'item_name' => $ci['name'],
                'budgeted_amount' => $ci['budget'],
                'actual_amount' => $ci['budget'],
                'sort_order' => $order++,
            ]);
        }

        // Subdivided Lots for Hettimulla
        ProjectLot::where('project_id', $hettimulla->id)->delete();
        $hettimullaLots = [
            ['lot' => 'Cabana Suite 01 (Pool View)', 'pcs' => 98.2, 'rate' => 650000, 'status' => 'Sold', 'method' => 'Easy Payment', 'buyer' => 'Dr. H. Ranasinghe'],
            ['lot' => 'Cabana Suite 02 (Garden Front)', 'pcs' => 98.2, 'rate' => 650000, 'status' => 'Reserved', 'method' => 'Bank Loan', 'buyer' => 'Mr. P. Alahakoon'],
            ['lot' => 'Cabana Suite 03 (Panoramic Block)', 'pcs' => 98.2, 'rate' => 650000, 'status' => 'Available', 'method' => null, 'buyer' => null],
            ['lot' => 'Cabana Suite 04 (Executive Villa Plot)', 'pcs' => 98.22, 'rate' => 646500, 'status' => 'Available', 'method' => null, 'buyer' => null],
        ];
        foreach ($hettimullaLots as $hLot) {
            ProjectLot::create([
                'project_id' => $hettimulla->id,
                'lot_number' => $hLot['lot'],
                'extent_pcs' => $hLot['pcs'],
                'price_per_perch' => $hLot['rate'],
                'total_price' => round($hLot['pcs'] * $hLot['rate'], 2),
                'status' => $hLot['status'],
                'sales_method' => $hLot['method'],
                'buyer_name' => $hLot['buyer'],
                'buyer_phone' => $hLot['buyer'] ? '071 998 7766' : null,
                'sold_date' => $hLot['status'] === 'Sold' ? '2023-01-10' : null,
            ]);
        }

        ProjectFinancialCalculator::calculateCumulativeAndPerPerch($hettimulla);

        // ==========================================
        // 6. BROKERING PROPERTIES SEEDING
        // ==========================================
        $prop1 = BrokerageProperty::updateOrCreate(
            ['slug' => 'commercial-land-kegalle-main-road'],
            [
                'title' => 'Prime 40-Perch Commercial Land Facing Colombo-Kandy Road, Kegalle',
                'property_type' => 'Commercial Property',
                'province' => 'Sabaragamuwa',
                'district' => 'Kegalle',
                'city' => 'Kegalle Town',
                'address' => 'Near Jubilee Building, Colombo-Kandy Road, Kegalle',
                'google_maps_pin' => 'https://maps.google.com/?q=7.2514,80.3464',
                'latitude' => 7.2514,
                'longitude' => 80.3464,
                'extent_acres' => 0,
                'extent_roods' => 1,
                'extent_perches' => 0,
                'total_extent_perches' => 40.0,
                'price_type' => 'Per Perch',
                'price_per_perch' => 1250000,
                'asking_price' => 50000000,
                'deed_type' => 'Sinnakkara',
                'survey_plan_number' => 'Plan No 3110 / 2024',
                'survey_date' => '2024-03-15',
                'surveyor_name' => 'T.B. Wijeratne (Lic. Surveyor)',
                'description' => 'Unbeatable high-visibility commercial plot directly facing the Colombo-Kandy A1 highway. 80ft road frontage, 3-phase electricity, pipe-borne water, clear Sinnakkara title. Ideal for vehicle showroom, bank branch, or commercial office complex.',
                'features' => ['Main Road Facing', '3-Phase Electricity', 'Pipe-borne Water', 'Clear Sinnakkara Deed', 'Commercial Approved', 'Parapet Wall'],
                'is_featured' => true,
                'status' => 'Published',
                'seller_name' => 'Deshamanya Sarath Jayawardena',
                'seller_phone' => '077 789 4512',
                'seller_address' => 'No 18, Temple Road, Kegalle',
                'seller_nic' => '541290871V',
                'expected_net_price' => 48000000,
                'agreed_commission_pct' => 3.00,
                'assigned_agent_id' => $salesAgent->id,
            ]
        );

        $prop2 = BrokerageProperty::updateOrCreate(
            ['slug' => 'tea-cinnamon-plantation-peradeniya'],
            [
                'title' => 'Scenic 2-Acre Cinnamon & Tea Plantation with Luxury Villa, Peradeniya',
                'property_type' => 'Agricultural / Plantation Land',
                'province' => 'Central',
                'district' => 'Kandy',
                'city' => 'Peradeniya',
                'address' => 'Galaha Road, near Peradeniya Botanical Gardens',
                'google_maps_pin' => 'https://maps.google.com/?q=7.2605,80.5980',
                'latitude' => 7.2605,
                'longitude' => 80.5980,
                'extent_acres' => 2,
                'extent_roods' => 0,
                'extent_perches' => 0,
                'total_extent_perches' => 320.0,
                'price_type' => 'Total Price',
                'asking_price' => 68000000,
                'price_per_perch' => 212500,
                'deed_type' => 'Bim Saviya Class 1',
                'survey_plan_number' => 'Plan No 8914 / 2023',
                'survey_date' => '2023-08-20',
                'surveyor_name' => 'K.B. Ratnayake',
                'description' => 'Fully yielding export-quality cinnamon and tea estate with panoramic valley views. Includes a newly built 3-bedroom colonial style holiday bungalow, freshwater natural stream, and complete caretaker quarters.',
                'features' => ['Mountain View', 'Tea & Cinnamon Yield', 'Natural Water Stream', 'Bungalow Included', 'Electricity 3-Phase', 'Carpet Road Access'],
                'is_featured' => true,
                'status' => 'Published',
                'seller_name' => 'Mrs. Menaka Aluwihare',
                'seller_phone' => '071 234 5678',
                'seller_address' => 'Galaha Road, Peradeniya',
                'seller_nic' => '685410982V',
                'expected_net_price' => 65000000,
                'agreed_commission_pct' => 3.00,
                'assigned_agent_id' => $salesAgent->id,
            ]
        );

        $prop3 = BrokerageProperty::updateOrCreate(
            ['slug' => 'hettimulla-residential-land-blocks'],
            [
                'title' => 'Subdivided Residential Plots - Hill View Enclave, Hettimulla',
                'property_type' => 'Bare Land',
                'province' => 'Sabaragamuwa',
                'district' => 'Kegalle',
                'city' => 'Hettimulla',
                'address' => 'Bulathkohupitiya Road, Hettimulla',
                'google_maps_pin' => 'https://maps.google.com/?q=7.2280,80.3650',
                'latitude' => 7.2280,
                'longitude' => 80.3650,
                'extent_acres' => 0,
                'extent_roods' => 2,
                'extent_perches' => 15,
                'total_extent_perches' => 95.0,
                'price_type' => 'Per Perch',
                'price_per_perch' => 320000,
                'asking_price' => 30400000,
                'deed_type' => 'Sinnakkara',
                'survey_plan_number' => 'Plan No 4420 / 2024',
                'survey_date' => '2024-05-10',
                'surveyor_name' => 'C.K. Senanayake',
                'description' => 'Peaceful residential neighborhood just 5 minutes from Kegalle town. 20ft wide concrete paved access road, CEB electricity and tap water available on site. Ideal for building private luxury residence.',
                'features' => ['Concrete Road Access', 'Electricity Connected', 'Well Water', 'Clear Sinnakkara Deed', 'Peaceful Neighborhood'],
                'is_featured' => true,
                'status' => 'Inspection Scheduled',
                'seller_name' => 'Mr. Ranjith Rajapaksa',
                'seller_phone' => '070 445 6677',
                'seller_address' => 'Hettimulla, Kegalle',
                'seller_nic' => '721450981V',
                'expected_net_price' => 29500000,
                'agreed_commission_pct' => 3.00,
                'assigned_agent_id' => $salesAgent->id,
            ]
        );

        // ==========================================
        // 7. BROKERAGE LEADS (CRM) SEEDING
        // ==========================================
        $lead1 = BrokerageLead::updateOrCreate(
            ['customer_phone' => '077 789 1234'],
            [
                'customer_name' => 'Dr. Samantha Wickramasinghe',
                'customer_email' => 'samantha.wickrama@gmail.com',
                'property_id' => $prop1->id,
                'budget_min' => 45000000,
                'budget_max' => 55000000,
                'preferred_district' => 'Kegalle',
                'preferred_property_type' => 'Commercial Property',
                'stage' => 'Negotiation',
                'assigned_to_user_id' => $salesAgent->id,
                'inquiry_date' => '2025-02-10',
                'notes' => 'Looking for highway-facing commercial land for an eye hospital branch in Kegalle. Very interested in Prop 1.',
            ]
        );

        $lead2 = BrokerageLead::updateOrCreate(
            ['customer_phone' => '071 889 9001'],
            [
                'customer_name' => 'Mr. Chaminda Silva (Exporter)',
                'customer_email' => 'chaminda@ceyloncinnamon.lk',
                'property_id' => $prop2->id,
                'budget_min' => 60000000,
                'budget_max' => 70000000,
                'preferred_district' => 'Kandy',
                'preferred_property_type' => 'Agricultural / Plantation Land',
                'stage' => 'Inspection Scheduled',
                'assigned_to_user_id' => $salesAgent->id,
                'inquiry_date' => '2025-02-14',
                'notes' => 'Wants high-yield plantation estate with holiday villa for agro-tourism.',
            ]
        );

        $lead3 = BrokerageLead::updateOrCreate(
            ['customer_phone' => '076 554 4332'],
            [
                'customer_name' => 'Mrs. Priyanthi Fernando',
                'customer_email' => 'priyanthi.f@yahoo.com',
                'property_id' => $prop3->id,
                'budget_min' => 15000000,
                'budget_max' => 30000000,
                'preferred_district' => 'Kegalle',
                'preferred_property_type' => 'Bare Land',
                'stage' => 'Closed - Deal Won',
                'assigned_to_user_id' => $salesAgent->id,
                'inquiry_date' => '2025-01-20',
                'notes' => 'Purchased residential block in Hettimulla. Deed signed.',
            ]
        );

        // ==========================================
        // 8. INSPECTIONS & COMMISSIONS SEEDING
        // ==========================================
        BrokerageInspection::firstOrCreate(
            ['property_id' => $prop1->id, 'lead_id' => $lead1->id],
            [
                'agent_user_id' => $salesAgent->id,
                'inspection_date' => '2025-02-18 10:00:00',
                'customer_feedback' => 'Dr. Samantha inspected the site along with his civil engineer. Approved highway access and road elevation.',
                'status' => 'Completed',
            ]
        );

        BrokerageInspection::firstOrCreate(
            ['property_id' => $prop2->id, 'lead_id' => $lead2->id],
            [
                'agent_user_id' => $salesAgent->id,
                'inspection_date' => now()->addDays(2)->setHour(14)->setMinute(30),
                'customer_feedback' => 'Scheduled site inspection for Peradeniya tea/cinnamon estate with client.',
                'status' => 'Scheduled',
            ]
        );

        BrokerageCommission::firstOrCreate(
            ['property_id' => $prop3->id, 'lead_id' => $lead3->id],
            [
                'agent_user_id' => $salesAgent->id,
                'deal_value' => 30400000,
                'commission_rate_pct' => 3.00,
                'commission_amount' => 912000,
                'company_share' => 547200, // 60%
                'agent_share' => 364800,   // 40%
                'status' => 'Paid',
                'invoice_number' => 'INV-COM-2025-8841',
                'paid_at' => '2025-02-05',
            ]
        );
    }
}
