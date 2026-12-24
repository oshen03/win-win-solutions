<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class StaffHrSeeder extends Seeder
{
    public function run(): void
    {
        $headOffice = Branch::where('code', 'KEG-HO')->first() ?? Branch::first();
        $kandyBranch = Branch::where('code', 'KDY-01')->first() ?? $headOffice;

        $director = User::where('email', 'director@winwinsolutions.lk')->first();
        $branchMgr = User::where('email', 'kandy.manager@winwinsolutions.lk')->first();

        $staffList = [
            [
                'employee_code' => 'EMP-0001',
                'user_id' => $director?->id,
                'branch_id' => $headOffice?->id,
                'title' => 'Mr',
                'full_name' => 'Oshen Sathsara',
                'name_with_initials' => 'O. Sathsara',
                'nic_number' => '199801234567',
                'gender' => 'Male',
                'phone_primary' => '0718974521',
                'personal_email' => 'director@winwinsolutions.lk',
                'permanent_address' => 'NO 08, Jubilee Shopping Mall, Kegalle',
                'department' => 'Executive_Directors',
                'designation' => 'Director',
                'employment_type' => 'Permanent',
                'joined_date' => '2022-01-01',
                'status' => 'Active',
                'epf_number' => 'EPF-0001',
                'etf_number' => 'ETF-0001',
                'is_epf_etf_eligible' => true,
                'basic_salary' => 250000,
                'fuel_allowance' => 35000,
                'phone_allowance' => 5000,
            ],
            [
                'employee_code' => 'EMP-0002',
                'user_id' => $branchMgr?->id,
                'branch_id' => $kandyBranch?->id,
                'title' => 'Mr',
                'full_name' => 'K. M. Bandara',
                'name_with_initials' => 'K. M. Bandara',
                'nic_number' => '881234567V',
                'gender' => 'Male',
                'phone_primary' => '0775421198',
                'permanent_address' => 'No 53, Anagarika Dharmapala Mw, Kandy',
                'department' => 'Real_Estate_Sales',
                'designation' => 'Branch Manager',
                'employment_type' => 'Permanent',
                'joined_date' => '2023-03-15',
                'status' => 'Active',
                'epf_number' => 'EPF-0002',
                'etf_number' => 'ETF-0002',
                'is_epf_etf_eligible' => true,
                'basic_salary' => 140000,
                'fuel_allowance' => 20000,
                'phone_allowance' => 3500,
            ],
            [
                'employee_code' => 'EMP-0003',
                'user_id' => null,
                'branch_id' => $headOffice?->id,
                'title' => 'Mr',
                'full_name' => 'Kasun Jayawardena',
                'name_with_initials' => 'K. Jayawardena',
                'nic_number' => '931122334V',
                'gender' => 'Male',
                'phone_primary' => '0763322114',
                'permanent_address' => 'Galigamuwa Town, Kegalle',
                'department' => 'Real_Estate_Sales',
                'designation' => 'Sales Officer',
                'employment_type' => 'Permanent',
                'joined_date' => '2024-02-01',
                'status' => 'Active',
                'epf_number' => 'EPF-0003',
                'etf_number' => 'ETF-0003',
                'is_epf_etf_eligible' => true,
                'basic_salary' => 65000,
                'travelling_allowance' => 15000,
                'phone_allowance' => 2500,
            ],
            [
                'employee_code' => 'EMP-0004',
                'user_id' => null,
                'branch_id' => $headOffice?->id,
                'title' => 'Mr',
                'full_name' => 'Nuwan Wijesinghe',
                'name_with_initials' => 'N. Wijesinghe',
                'nic_number' => '902233445V',
                'gender' => 'Male',
                'phone_primary' => '0778899001',
                'permanent_address' => 'Mawanella Road, Kegalle',
                'department' => 'Construction_Engineering',
                'designation' => 'Site Engineer',
                'employment_type' => 'Permanent',
                'joined_date' => '2024-06-01',
                'status' => 'Active',
                'epf_number' => 'EPF-0004',
                'etf_number' => 'ETF-0004',
                'is_epf_etf_eligible' => true,
                'basic_salary' => 115000,
                'fuel_allowance' => 25000,
            ],
            [
                'employee_code' => 'EMP-0005',
                'user_id' => null,
                'branch_id' => $headOffice?->id,
                'title' => 'Mr',
                'full_name' => 'R. M. Somapala',
                'name_with_initials' => 'R. M. Somapala',
                'nic_number' => '681239876V',
                'gender' => 'Male',
                'phone_primary' => '0714455667',
                'permanent_address' => 'Mailapitiya Estate Quarters, Kandy',
                'department' => 'Site_Operations',
                'designation' => 'Site Watcher',
                'employment_type' => 'Casual',
                'joined_date' => '2025-01-10',
                'status' => 'Active',
                'is_epf_etf_eligible' => false,
                'basic_salary' => 45000,
            ],
        ];

        foreach ($staffList as $row) {
            StaffProfile::updateOrCreate(['nic_number' => $row['nic_number']], $row);
        }
    }
}
