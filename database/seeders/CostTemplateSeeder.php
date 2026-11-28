<?php

namespace Database\Seeders;

use App\Models\ProjectCostCategory;
use App\Models\ProjectCostTemplateItem;
use Illuminate\Database\Seeder;

class CostTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'code' => 'CAT-01',
                'name' => 'Purchases Consideration',
                'legacy_names' => ['Purchases Consideration'],
                'cost_group' => 'purchase',
                'type' => 'purchase',
                'sort_order' => 10,
                'items' => [
                    ['name' => 'Purchases Price', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Stamp Fees', 'basis' => 'stamp_duty_slab', 'rate' => null, 'amount' => 0],
                    ['name' => 'Legal Fees', 'basis' => 'pct_of_purchase_price', 'rate' => 1.0, 'amount' => 0],
                    ['name' => 'Title Insurance', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Introducer Commission', 'basis' => 'pct_of_purchase_price', 'rate' => 1.0, 'amount' => 0],
                    ['name' => 'Others', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-02',
                'name' => 'Survey Cost',
                'legacy_names' => ['Survey Cost'],
                'cost_group' => 'legal_survey',
                'type' => 'survey',
                'sort_order' => 20,
                'items' => [
                    ['name' => 'Perimeter', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Blocking Out of Plan', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Demarcation of Boundaries', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Labour Charges', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Travelling', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-03',
                'name' => 'Fencing',
                'legacy_names' => ['Fencing'],
                'cost_group' => 'development',
                'type' => 'site_prep',
                'sort_order' => 30,
                'items' => [
                    ['name' => 'Parapet Walls', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Fencing', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-04',
                'name' => 'Temporary Hut',
                'legacy_names' => ['Temporary Hut'],
                'cost_group' => 'development',
                'type' => 'site_prep',
                'sort_order' => 40,
                'items' => [
                    ['name' => 'Shed', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Structure Building', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Renovation of Existing Building', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-05',
                'name' => 'Watcher Wages',
                'legacy_names' => ['Watcher Wages'],
                'cost_group' => 'development',
                'type' => 'site_prep',
                'sort_order' => 50,
                'items' => [
                    ['name' => 'Watcher Wages', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-06',
                'name' => 'Project Officer / T/O',
                'legacy_names' => ['Project Officer', 'Project Officer / T/O'],
                'cost_group' => 'development',
                'type' => 'site_prep',
                'sort_order' => 60,
                'items' => [
                    ['name' => 'Project Officer', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Technical Officer (T/O)', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-07',
                'name' => 'Clearing',
                'legacy_names' => ['Clearing'],
                'cost_group' => 'development',
                'type' => 'site_prep',
                'sort_order' => 70,
                'items' => [
                    ['name' => 'Clearing of Trees & Roots', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Clearing of Shrubs', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-08',
                'name' => 'Road Construction',
                'legacy_names' => ['Road Construction'],
                'cost_group' => 'development',
                'type' => 'civil',
                'sort_order' => 80,
                'items' => [
                    ['name' => 'Earth Cutting', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Tarring', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Filling', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Grading', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Retaining Walls', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-09',
                'name' => 'Boundaries',
                'legacy_names' => ['Boundaries'],
                'cost_group' => 'development',
                'type' => 'civil',
                'sort_order' => 90,
                'items' => [
                    ['name' => 'Purchasing Boundary Stones', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Purchasing of Pegs', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Painting & Installing', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Fixing of Number Boards', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Zone Boards', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-10',
                'name' => 'Drainage',
                'legacy_names' => ['Drainage'],
                'cost_group' => 'development',
                'type' => 'civil',
                'sort_order' => 100,
                'items' => [
                    ['name' => 'Earth', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Cement-Brick Works', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Cement-Concrete (Bridge)', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Rubble', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-11',
                'name' => 'Cabana',
                'legacy_names' => ['Cabana & Structures', 'Cabana'],
                'cost_group' => 'development',
                'type' => 'civil',
                'sort_order' => 110,
                'items' => [
                    ['name' => 'Cabana Construction', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-12',
                'name' => 'Filling & Levelling',
                'legacy_names' => ['Filling & Levelling'],
                'cost_group' => 'development',
                'type' => 'civil',
                'sort_order' => 120,
                'items' => [
                    ['name' => 'Earth Cutting & Filling', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Earth Transport & Filling', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-13',
                'name' => 'Turfing',
                'legacy_names' => ['Turfing'],
                'cost_group' => 'development',
                'type' => 'civil',
                'sort_order' => 130,
                'items' => [
                    ['name' => 'Turfing', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-14',
                'name' => 'Water Supply',
                'legacy_names' => ['Water Supply'],
                'cost_group' => 'development',
                'type' => 'utility',
                'sort_order' => 140,
                'items' => [
                    ['name' => 'Well Water', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Pipe-Borne Water (Mainline)', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-15',
                'name' => 'Electricity Supply',
                'legacy_names' => ['Electricity Supply'],
                'cost_group' => 'development',
                'type' => 'utility',
                'sort_order' => 150,
                'items' => [
                    ['name' => 'Providing from Existing Line', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Transformer / 3-Phase Extension', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-16',
                'name' => 'Fuel Expenses',
                'legacy_names' => ['Fuel Expenses'],
                'cost_group' => 'development',
                'type' => 'admin_marketing',
                'sort_order' => 160,
                'items' => [
                    ['name' => 'SM', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'AM', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'PO', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-17',
                'name' => 'Travelling & Other Expenses',
                'legacy_names' => ['Travelling & Other Expenses'],
                'cost_group' => 'development',
                'type' => 'admin_marketing',
                'sort_order' => 170,
                'items' => [
                    ['name' => 'Travelling & Other Expenses', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-18',
                'name' => 'Documentation Charges',
                'legacy_names' => ['Documentation Charges'],
                'cost_group' => 'selling',
                'type' => 'admin_marketing',
                'sort_order' => 180,
                'items' => [
                    ['name' => 'Documentation Charges', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-19',
                'name' => 'Sales Day Expenses',
                'legacy_names' => ['Sales Day Expenses'],
                'cost_group' => 'selling',
                'type' => 'admin_marketing',
                'sort_order' => 190,
                'items' => [
                    ['name' => 'Sales Day Expenses', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-20',
                'name' => 'Advertising',
                'legacy_names' => ['Advertising'],
                'cost_group' => 'selling',
                'type' => 'admin_marketing',
                'sort_order' => 200,
                'items' => [
                    ['name' => 'Banners', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Hoardings', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Hand Bills', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Radio', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'TV', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Press', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                    ['name' => 'Digital / Social Media Ads', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
            [
                'code' => 'CAT-21',
                'name' => 'Local Authority Expenses',
                'legacy_names' => ['Local Authority Expenses'],
                'cost_group' => 'legal_survey',
                'type' => 'authority',
                'sort_order' => 210,
                'items' => [
                    ['name' => '1% LA Tax', 'basis' => 'pct_of_purchase_price', 'rate' => 1.0, 'amount' => 0],
                    ['name' => 'Plan Approval', 'basis' => 'fixed', 'rate' => null, 'amount' => 0],
                ],
            ],
        ];

        foreach ($categories as $catDef) {
            $category = ProjectCostCategory::query()
                ->where('code', $catDef['code'])
                ->orWhereIn('name', $catDef['legacy_names'])
                ->first();

            if ($category) {
                $category->update([
                    'code' => $catDef['code'],
                    'name' => $catDef['name'],
                    'type' => $catDef['type'],
                    'cost_group' => $catDef['cost_group'],
                    'sort_order' => $catDef['sort_order'],
                    'is_active' => true,
                ]);
            } else {
                $category = ProjectCostCategory::create([
                    'code' => $catDef['code'],
                    'name' => $catDef['name'],
                    'type' => $catDef['type'],
                    'cost_group' => $catDef['cost_group'],
                    'sort_order' => $catDef['sort_order'],
                    'is_active' => true,
                ]);
            }

            $itemOrder = 10;
            foreach ($catDef['items'] as $itemDef) {
                ProjectCostTemplateItem::updateOrCreate(
                    [
                        'cost_category_id' => $category->id,
                        'name' => $itemDef['name'],
                    ],
                    [
                        'calculation_basis' => $itemDef['basis'],
                        'default_rate_pct' => $itemDef['rate'],
                        'default_amount' => $itemDef['amount'],
                        'sort_order' => $itemOrder,
                        'is_active' => true,
                    ]
                );
                $itemOrder += 10;
            }
        }
    }
}
