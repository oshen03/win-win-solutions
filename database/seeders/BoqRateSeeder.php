<?php

namespace Database\Seeders;

use App\Models\BoqRateItem;
use Illuminate\Database\Seeder;

class BoqRateSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['code' => 'BOQ-001', 'category' => 'Surveying_Demolition', 'name' => 'Perimeter & Contour Engineering Survey', 'unit' => 'Perch', 'material_rate' => 0, 'labour_rate' => 650, 'default_unit_rate' => 650],
            ['code' => 'BOQ-002', 'category' => 'Surveying_Demolition', 'name' => 'Existing Structure Demolition & Debris Clearing', 'unit' => 'Sq.ft', 'material_rate' => 45, 'labour_rate' => 135, 'default_unit_rate' => 180],
            ['code' => 'BOQ-003', 'category' => 'Surveying_Demolition', 'name' => 'Site Jungle Clearing & Grubbing by Excavator', 'unit' => 'Perch', 'material_rate' => 1800, 'labour_rate' => 700, 'default_unit_rate' => 2500],
            ['code' => 'BOQ-004', 'category' => 'Road_Drainage', 'name' => 'Sub-Base ABC Gravel Compaction (6" Thick)', 'unit' => 'Cube', 'material_rate' => 16500, 'labour_rate' => 5500, 'default_unit_rate' => 22000],
            ['code' => 'BOQ-005', 'category' => 'Road_Drainage', 'name' => 'Asphalt / Interlock Paving Internal Access Road', 'unit' => 'Sq.ft', 'material_rate' => 520, 'labour_rate' => 180, 'default_unit_rate' => 700],
            ['code' => 'BOQ-006', 'category' => 'Road_Drainage', 'name' => 'Reinforced Concrete Storm Water Drain (1.5ft x 1.5ft)', 'unit' => 'Linear_Ft', 'material_rate' => 2100, 'labour_rate' => 1100, 'default_unit_rate' => 3200],
            ['code' => 'BOQ-007', 'category' => 'Civil_Construction', 'name' => 'Rubble Masonry Foundation & Plinth Beam', 'unit' => 'Linear_Ft', 'material_rate' => 3800, 'labour_rate' => 1700, 'default_unit_rate' => 5500],
            ['code' => 'BOQ-008', 'category' => 'Civil_Construction', 'name' => 'Turnkey Luxury Residence Superstructure (Complete)', 'unit' => 'Sq.ft', 'material_rate' => 7200, 'labour_rate' => 3300, 'default_unit_rate' => 10500],
            ['code' => 'BOQ-009', 'category' => 'Civil_Construction', 'name' => 'Boundary Parapet Wall (6ft Height Block + Plaster)', 'unit' => 'Linear_Ft', 'material_rate' => 2900, 'labour_rate' => 1400, 'default_unit_rate' => 4300],
            ['code' => 'BOQ-010', 'category' => 'Solar_Engineering', 'name' => 'On-Grid Solar PV System (Tier-1 Panels + Inverter + SPD)', 'unit' => 'kW', 'material_rate' => 165000, 'labour_rate' => 25000, 'default_unit_rate' => 190000],
            ['code' => 'BOQ-011', 'category' => 'Solar_Engineering', 'name' => 'CEB / LECO Net Accounting Grid Clearance & Sync', 'unit' => 'Lump_Sum', 'material_rate' => 15000, 'labour_rate' => 20000, 'default_unit_rate' => 35000],
            ['code' => 'BOQ-012', 'category' => 'Utility_Approvals', 'name' => 'UDA / Pradeshiya Sabha Development Permit Coordination', 'unit' => 'Lump_Sum', 'material_rate' => 25000, 'labour_rate' => 35000, 'default_unit_rate' => 60000],
            ['code' => 'BOQ-013', 'category' => 'Digital_Services', 'name' => 'Enterprise Real Estate / Corporate Web Portal Build', 'unit' => 'Lump_Sum', 'material_rate' => 0, 'labour_rate' => 350000, 'default_unit_rate' => 350000],
        ];

        foreach ($items as $item) {
            BoqRateItem::updateOrCreate(
                ['code' => $item['code']],
                array_merge($item, ['is_active' => true])
            );
        }
    }
}
