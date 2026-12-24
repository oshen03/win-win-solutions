<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\PayrollRunResource\Pages\ListPayrollRuns;
use App\Filament\Resources\StaffLeaveResource\Pages\ListStaffLeaves;
use App\Filament\Resources\StaffProfileResource;
use App\Filament\Resources\StaffProfileResource\Pages\ListStaffProfiles;
use App\Filament\Resources\StaffProfileResource\Pages\ViewStaffProfile;
use App\Filament\Resources\StaffSalaryAdvanceResource\Pages\ManageStaffSalaryAdvances;
use App\Filament\Resources\StaffSalesTargetResource\Pages\ManageStaffSalesTargets;
use App\Filament\Widgets\SalesTeamPerformanceWidget;
use App\Models\ExpenseVoucher;
use App\Models\PayrollItem;
use App\Models\PayrollRun;
use App\Models\StaffLeave;
use App\Models\StaffProfile;
use App\Models\StaffSalaryAdvance;
use App\Models\User;
use App\Services\PayrollService;
use App\Services\PayslipPdfService;
use Illuminate\Database\QueryException;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class StaffAndHrTest extends TestCase
{
    private User $director;

    protected function setUp(): void
    {
        parent::setUp();

        $this->director = User::where('email', 'director@winwinsolutions.lk')->firstOrFail();
        $this->actingAs($this->director);
    }

    public function test_staff_profile_auto_code_unique_nic_non_login_and_erp_login_provisioning(): void
    {
        $nic = '95' . random_int(10000000, 99999999) . 'V';
        $watcher = StaffProfile::create([
            'full_name' => 'Site Watcher Bandara',
            'nic_number' => $nic,
            'phone_primary' => '0711112233',
            'permanent_address' => 'Mailapitiya Estate',
            'department' => 'Site_Operations',
            'designation' => 'Site Watcher',
            'employment_type' => 'Casual',
            'joined_date' => now()->toDateString(),
            'is_epf_etf_eligible' => false,
            'basic_salary' => 45000,
        ]);

        $createdUser = null;

        try {
            $this->assertMatchesRegularExpression('/^EMP-\d{4,}$/', $watcher->employee_code);
            $this->assertNull($watcher->user_id);

            // Unique NIC constraint enforced
            $dupFailed = false;
            try {
                StaffProfile::create([
                    'full_name' => 'Duplicate NIC Staff',
                    'nic_number' => $nic,
                    'phone_primary' => '0770000000',
                    'permanent_address' => 'Kandy',
                    'designation' => 'Driver',
                ]);
            } catch (QueryException) {
                $dupFailed = true;
            }
            $this->assertTrue($dupFailed, 'Duplicate nic_number must violate unique constraint');

            // Provision ERP Login links a newly created User cleanly
            $email = 'staff.login.' . random_int(1000, 9999) . '@winwinsolutions.lk';
            $createdUser = StaffProfileResource::provisionErpLogin($watcher, [
                'email' => $email,
                'password' => 'TempPass@123',
                'role' => 'Project Officer',
            ]);

            $this->assertSame($createdUser->id, $watcher->fresh()->user_id);
            $this->assertSame($watcher->id, $createdUser->staffProfile->id);

            Livewire::test(ListStaffProfiles::class)->assertSuccessful();
            Livewire::test(ViewStaffProfile::class, ['record' => $watcher->getRouteKey()])->assertSuccessful();
        } finally {
            Activity::where('subject_type', StaffProfile::class)->where('subject_id', $watcher->id)->delete();
            $watcher->forceDelete();
            $createdUser?->forceDelete();
        }
    }

    public function test_leave_balances_payroll_epf_etf_no_pay_advance_recovery_and_voucher_posting(): void
    {
        /** @var PayrollService $payroll */
        $payroll = app(PayrollService::class);

        $eligibleStaff = StaffProfile::create([
            'full_name' => 'Payroll Eligible Officer',
            'nic_number' => '89' . random_int(10000000, 99999999) . 'V',
            'phone_primary' => '0772223344',
            'permanent_address' => 'Kegalle',
            'department' => 'Accounts_Finance',
            'designation' => 'Accounts Executive',
            'joined_date' => '2024-01-01',
            'epf_number' => 'EPF-TEST-01',
            'etf_number' => 'ETF-TEST-01',
            'is_epf_etf_eligible' => true,
            'basic_salary' => 52000.00, // 52,000 / 26 = 2,000 per day!
            'fuel_allowance' => 8000.00,
        ]);

        $nonEligibleStaff = StaffProfile::create([
            'full_name' => 'Casual Non-EPF Helper',
            'nic_number' => '75' . random_int(10000000, 99999999) . 'V',
            'phone_primary' => '0719998877',
            'permanent_address' => 'Kandy',
            'department' => 'Site_Operations',
            'designation' => 'Site Casual',
            'employment_type' => 'Casual',
            'joined_date' => '2025-01-01',
            'is_epf_etf_eligible' => false,
            'basic_salary' => 26000.00,
        ]);

        // Use a dedicated future month so existing runs never collide
        $month = '2028-11';
        $run = null;
        $voucher = null;

        try {
            // 1. Leave Balance Calculation
            StaffLeave::create([
                'staff_profile_id' => $eligibleStaff->id,
                'leave_type' => 'Annual',
                'start_date' => '2028-06-10',
                'end_date' => '2028-06-12',
                'days_count' => 3.5,
                'reason' => 'Family holiday',
                'status' => 'Approved',
            ]);

            $balances = $payroll->getLeaveBalances($eligibleStaff, 2028);
            $this->assertEquals(14.0, $balances['Annual']['entitled']);
            $this->assertEquals(3.5, $balances['Annual']['used']);
            $this->assertEquals(10.5, $balances['Annual']['remaining']);

            // Approved No-Pay leave (2 days in 2028-11) => 2 * (52000/26) = 4,000 deduction
            StaffLeave::create([
                'staff_profile_id' => $eligibleStaff->id,
                'leave_type' => 'No_Pay',
                'start_date' => '2028-11-05',
                'end_date' => '2028-11-06',
                'days_count' => 2.0,
                'reason' => 'Unpaid leave',
                'status' => 'Approved',
            ]);

            // Salary Advance scheduled for recovery in 2028-11
            $advance = StaffSalaryAdvance::create([
                'staff_profile_id' => $eligibleStaff->id,
                'advance_date' => '2028-11-02',
                'amount' => 10000.00,
                'deduct_in_month' => $month,
                'reason' => 'Festival advance',
                'status' => 'Paid',
            ]);

            // 2. Generate Monthly Payroll
            $run = $payroll->generateMonthlyPayroll($month, $this->director);
            $this->assertSame('PAY-2028-11', $run->run_code);

            $eligibleItem = $run->items()->where('staff_profile_id', $eligibleStaff->id)->firstOrFail();
            // Liable basic = 52,000 - 4,000 = 48,000
            // Emp EPF 8% = 3,840; Emplr EPF 12% = 5,760; Emplr ETF 3% = 1,440
            // Gross = 52,000 + 8,000 = 60,000; Net = 60,000 - 4,000 (no-pay) - 10,000 (advance) - 3,840 (EPF) = 42,160
            $this->assertEquals(4000.0, (float) $eligibleItem->no_pay_deduction);
            $this->assertEquals(10000.0, (float) $eligibleItem->salary_advance_deduction);
            $this->assertEquals(3840.0, (float) $eligibleItem->employee_epf_amount);
            $this->assertEquals(5760.0, (float) $eligibleItem->employer_epf_amount);
            $this->assertEquals(1440.0, (float) $eligibleItem->employer_etf_amount);
            $this->assertEquals(42160.0, (float) $eligibleItem->net_salary);

            $nonEligibleItem = $run->items()->where('staff_profile_id', $nonEligibleStaff->id)->firstOrFail();
            $this->assertEquals(0.0, (float) $nonEligibleItem->employee_epf_amount);
            $this->assertEquals(0.0, (float) $nonEligibleItem->employer_epf_amount);
            $this->assertEquals(0.0, (float) $nonEligibleItem->employer_etf_amount);

            // Payslip PDF & EPF/ETF CSV export
            $pdf = PayslipPdfService::generate($eligibleItem)->output();
            $this->assertStringStartsWith('%PDF', $pdf);
            $csv = $payroll->buildEpfEtfCsv($run);
            $this->assertStringContainsString($eligibleStaff->nic_number, $csv);
            $this->assertStringNotContainsString($nonEligibleStaff->nic_number, $csv);

            // 3. Approve & Post to Accounts
            $voucher = $payroll->approveAndPostPayroll($run, $this->director);
            $this->assertSame('Paid', $run->fresh()->status);
            $this->assertSame('Recovered', $advance->fresh()->status);
            $this->assertSame($voucher->id, $run->fresh()->expense_voucher_id);
            $this->assertTrue(
                Activity::where('subject_type', PayrollRun::class)->where('subject_id', $run->id)->exists()
            );

            // Filament HR UI checks
            Livewire::test(ListStaffLeaves::class)->assertSuccessful();
            Livewire::test(ManageStaffSalaryAdvances::class)->assertSuccessful();
            Livewire::test(ListPayrollRuns::class)->assertSuccessful();
            Livewire::test(ManageStaffSalesTargets::class)->assertSuccessful();
            Livewire::test(SalesTeamPerformanceWidget::class)->assertSuccessful();
        } finally {
            if ($run) {
                Activity::where('subject_type', PayrollRun::class)->where('subject_id', $run->id)->delete();
                PayrollItem::where('payroll_run_id', $run->id)->delete();
                $run->delete();
            }
            $voucher?->forceDelete();
            StaffSalaryAdvance::where('staff_profile_id', $eligibleStaff->id)->delete();
            StaffLeave::where('staff_profile_id', $eligibleStaff->id)->delete();
            Activity::where('subject_type', StaffProfile::class)->whereIn('subject_id', [$eligibleStaff->id, $nonEligibleStaff->id])->delete();
            $eligibleStaff->forceDelete();
            $nonEligibleStaff->forceDelete();
        }
    }

    public function test_public_apis_never_leak_staff_pii_or_salaries(): void
    {
        $seededStaff = StaffProfile::where('employee_code', 'EMP-0001')->firstOrFail();

        $responses = [
            $this->getJson('/api/v1/home')->assertOk(),
            $this->getJson('/api/v1/public-config')->assertOk(),
            $this->getJson('/api/v1/properties')->assertOk(),
            $this->getJson('/api/v1/projects')->assertOk(),
        ];

        foreach ($responses as $resp) {
            $json = json_encode($resp->json());
            $this->assertStringNotContainsString($seededStaff->nic_number, (string) $json);
            $this->assertStringNotContainsString('EPF-0001', (string) $json);
            $this->assertStringNotContainsString('basic_salary', (string) $json);
        }
    }
}
