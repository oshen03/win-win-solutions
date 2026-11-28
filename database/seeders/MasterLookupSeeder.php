<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\DeedType;
use App\Models\District;
use App\Models\LocalAuthority;
use Illuminate\Database\Seeder;

class MasterLookupSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Branches
        $branches = [
            ['code' => 'KEG-HO', 'name' => 'Kegalle Head Office', 'address' => 'NO 08, Jubilee Shopping Mall, Kandy Road, Kegalle 71000', 'phone' => '077 732 8472'],
            ['code' => 'KDY-01', 'name' => 'Kandy Branch', 'address' => 'No 53, Anagarika Dharmapala Mw, Kandy', 'phone' => '081 565 5564'],
            ['code' => 'KUR-01', 'name' => 'Kurunegala Branch', 'address' => 'Colombo Road, Kurunegala', 'phone' => '074 258 6690'],
            ['code' => 'CMB-01', 'name' => 'Colombo Office', 'address' => 'Malabe - Kaduwela Corridor, Colombo', 'phone' => '074 258 6690'],
        ];

        foreach ($branches as $b) {
            Branch::updateOrCreate(['code' => $b['code']], array_merge($b, ['is_active' => true]));
        }

        // 2. All 25 Sri Lankan Districts
        $districts = [
            ['name' => 'Colombo', 'province' => 'Western'],
            ['name' => 'Gampaha', 'province' => 'Western'],
            ['name' => 'Kalutara', 'province' => 'Western'],
            ['name' => 'Kandy', 'province' => 'Central'],
            ['name' => 'Matale', 'province' => 'Central'],
            ['name' => 'Nuwara Eliya', 'province' => 'Central'],
            ['name' => 'Galle', 'province' => 'Southern'],
            ['name' => 'Matara', 'province' => 'Southern'],
            ['name' => 'Hambantota', 'province' => 'Southern'],
            ['name' => 'Jaffna', 'province' => 'Northern'],
            ['name' => 'Kilinochchi', 'province' => 'Northern'],
            ['name' => 'Mannar', 'province' => 'Northern'],
            ['name' => 'Vavuniya', 'province' => 'Northern'],
            ['name' => 'Mullaitivu', 'province' => 'Northern'],
            ['name' => 'Batticaloa', 'province' => 'Eastern'],
            ['name' => 'Ampara', 'province' => 'Eastern'],
            ['name' => 'Trincomalee', 'province' => 'Eastern'],
            ['name' => 'Kurunegala', 'province' => 'North Western'],
            ['name' => 'Puttalam', 'province' => 'North Western'],
            ['name' => 'Anuradhapura', 'province' => 'North Central'],
            ['name' => 'Polonnaruwa', 'province' => 'North Central'],
            ['name' => 'Badulla', 'province' => 'Uva'],
            ['name' => 'Monaragala', 'province' => 'Uva'],
            ['name' => 'Ratnapura', 'province' => 'Sabaragamuwa'],
            ['name' => 'Kegalle', 'province' => 'Sabaragamuwa'],
        ];

        $districtMap = [];
        foreach ($districts as $d) {
            $districtMap[$d['name']] = District::updateOrCreate(
                ['name' => $d['name']],
                ['province' => $d['province'], 'is_active' => true]
            );
        }

        // 3. Core Local Authorities
        $authorities = [
            ['district' => 'Kegalle', 'name' => 'Kegalle Urban Council', 'type' => 'Urban Council'],
            ['district' => 'Kegalle', 'name' => 'Kegalle Pradeshiya Sabha', 'type' => 'Pradeshiya Sabha'],
            ['district' => 'Kegalle', 'name' => 'Mawanella Pradeshiya Sabha', 'type' => 'Pradeshiya Sabha'],
            ['district' => 'Kegalle', 'name' => 'Warakapola Pradeshiya Sabha', 'type' => 'Pradeshiya Sabha'],
            ['district' => 'Kegalle', 'name' => 'Rambukkana Pradeshiya Sabha', 'type' => 'Pradeshiya Sabha'],
            ['district' => 'Kegalle', 'name' => 'Galigamuwa Pradeshiya Sabha', 'type' => 'Pradeshiya Sabha'],
            ['district' => 'Kandy', 'name' => 'Kandy Municipal Council', 'type' => 'Municipal Council'],
            ['district' => 'Kandy', 'name' => 'Pathahewaheta Pradeshiya Sabha', 'type' => 'Pradeshiya Sabha'],
            ['district' => 'Kandy', 'name' => 'Yatinuwara Pradeshiya Sabha', 'type' => 'Pradeshiya Sabha'],
            ['district' => 'Kurunegala', 'name' => 'Kurunegala Municipal Council', 'type' => 'Municipal Council'],
            ['district' => 'Kurunegala', 'name' => 'Polgahawela Pradeshiya Sabha', 'type' => 'Pradeshiya Sabha'],
            ['district' => 'Colombo', 'name' => 'Kaduwela Municipal Council', 'type' => 'Municipal Council'],
        ];

        foreach ($authorities as $auth) {
            $district = $districtMap[$auth['district']] ?? null;
            if (! $district) {
                continue;
            }
            LocalAuthority::updateOrCreate(
                ['district_id' => $district->id, 'name' => $auth['name']],
                ['type' => $auth['type'], 'is_active' => true]
            );
        }

        // 4. Deed Types
        $deedTypes = [
            ['name' => 'Sinnakkara', 'requires_government_consent' => false],
            ['name' => 'Bim Saviya', 'requires_government_consent' => false],
            ['name' => 'Swarnabhoomi', 'requires_government_consent' => true],
            ['name' => 'Jayabhoomi', 'requires_government_consent' => true],
            ['name' => 'LDO Grant', 'requires_government_consent' => true],
            ['name' => 'Condominium', 'requires_government_consent' => false],
        ];

        foreach ($deedTypes as $dt) {
            DeedType::updateOrCreate(
                ['name' => $dt['name']],
                ['requires_government_consent' => $dt['requires_government_consent'], 'is_active' => true]
            );
        }
    }
}
