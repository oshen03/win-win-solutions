<?php

namespace Tests\Feature\Filament;

use App\Filament\Pages\CashierRentalPage;
use App\Filament\Pages\FieldLandFeasibilityIntakePage;
use App\Filament\Pages\RecoveryWorkbenchPage;
use App\Filament\Pages\SystemSettingsPage;
use App\Filament\Resources\CustomerResource;
use App\Filament\Resources\PaymentReceiptResource;
use App\Filament\Resources\ProjectReservationResource;
use App\Filament\Resources\ProjectResource;
use App\Models\Customer;
use App\Models\PaymentReceipt;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Phase1NavigationAndRolePoliciesTest extends TestCase
{
    public function test_cashier_can_only_access_collect_and_customer_screens_and_is_blocked_via_direct_url(): void
    {
        $cashier = User::create([
            'name' => 'Test Cashier User',
            'email' => 'phase1.cashier.' . random_int(1000, 9999) . '@winwinsolutions.lk',
            'password' => Hash::make('Password@123'),
            'branch' => 'Kegalle',
            'is_active' => true,
        ]);
        $cashier->assignRole('Cashier');

        try {
            $this->actingAs($cashier);

            // Allowed screens
            $this->get('/admin/payment-receipts')->assertOk();
            $this->get('/admin/payment-receipts/create')->assertOk();
            $this->get('/admin/cheque-registers')->assertOk();
            $this->get('/admin/recovery-workbench')->assertOk();
            $this->get('/admin/accounts/loan-accounts')->assertOk();
            $this->get('/admin/customers')->assertOk();
            $this->get('/admin/expense-vouchers')->assertOk();

            // Forbidden screens via direct URL
            $this->get('/admin/projects')->assertForbidden();
            $this->get('/admin/block-out-plans')->assertForbidden();
            $this->get('/admin/land-leads')->assertForbidden();
            $this->get('/admin/project-reservations/create')->assertForbidden();
            $this->get('/admin/brokerage-properties')->assertForbidden();
            $this->get('/admin/users')->assertForbidden();
            $this->get('/admin/configurations/system-settings')->assertForbidden();
            $this->get('/admin/h-r/payroll-runs')->assertForbidden();

            // Policy checks
            $this->assertTrue(PaymentReceiptResource::canCreate());
            $this->assertFalse(ProjectReservationResource::canCreate());
            $this->assertFalse(ProjectResource::canViewAny());
            $this->assertTrue(CashierRentalPage::canAccess());
            $this->assertTrue(RecoveryWorkbenchPage::canAccess());
            $this->assertFalse(FieldLandFeasibilityIntakePage::canAccess());
            $this->assertFalse(SystemSettingsPage::canAccess());
        } finally {
            $cashier->syncRoles([]);
            $cashier->delete();
        }
    }

    public function test_sales_officer_can_sell_but_cannot_access_cashier_projects_hr_or_settings(): void
    {
        $sales = User::create([
            'name' => 'Test Sales Officer',
            'email' => 'phase1.sales.' . random_int(1000, 9999) . '@winwinsolutions.lk',
            'password' => Hash::make('Password@123'),
            'branch' => 'Kegalle',
            'is_active' => true,
        ]);
        $sales->assignRole('Sales Officer');

        try {
            $this->actingAs($sales);

            // Allowed
            $this->get('/admin/customers')->assertOk();
            $this->get('/admin/project-reservations')->assertOk();
            $this->get('/admin/project-reservations/create')->assertOk();
            $this->get('/admin/brokerage-properties')->assertOk();

            // Forbidden via direct URL
            $this->get('/admin/payment-receipts')->assertForbidden();
            $this->get('/admin/payment-receipts/create')->assertForbidden();
            $this->get('/admin/cheque-registers')->assertForbidden();
            $this->get('/admin/recovery-workbench')->assertForbidden();
            $this->get('/admin/projects')->assertForbidden();
            $this->get('/admin/users')->assertForbidden();
            $this->get('/admin/h-r/payroll-runs')->assertForbidden();
            $this->get('/admin/configurations/system-settings')->assertForbidden();
        } finally {
            $sales->syncRoles([]);
            $sales->delete();
        }
    }

    public function test_project_officer_can_manage_projects_and_land_leads_but_not_sales_cashier_or_settings(): void
    {
        $officer = User::create([
            'name' => 'Test Project Officer',
            'email' => 'phase1.project.' . random_int(1000, 9999) . '@winwinsolutions.lk',
            'password' => Hash::make('Password@123'),
            'branch' => 'Kandy',
            'is_active' => true,
        ]);
        $officer->assignRole('Project Officer');

        try {
            $this->actingAs($officer);

            // Allowed
            $this->get('/admin/projects')->assertOk();
            $this->get('/admin/land-leads')->assertOk();
            $this->get('/admin/block-out-plans')->assertOk();
            $this->get('/admin/expense-vouchers')->assertOk();

            // Forbidden via direct URL
            $this->get('/admin/project-reservations')->assertForbidden();
            $this->get('/admin/payment-receipts')->assertForbidden();
            $this->get('/admin/brokerage-properties')->assertForbidden();
            $this->get('/admin/users')->assertForbidden();
            $this->get('/admin/h-r/payroll-runs')->assertForbidden();
            $this->get('/admin/configurations/system-settings')->assertForbidden();
        } finally {
            $officer->syncRoles([]);
            $officer->delete();
        }
    }

    public function test_director_sees_task_based_sidebar_quick_actions_and_global_search_works(): void
    {
        $director = User::where('email', 'director@winwinsolutions.lk')->firstOrFail();
        $this->actingAs($director);

        $response = $this->get('/admin');
        $response->assertOk();
        $response->assertSee('New Sale');
        $response->assertSee('Take Payment');
        $response->assertSee('Customers');
        $response->assertSee('Overdue &amp; Follow-up', false);
        $response->assertSee('Deeds &amp; Handover', false);

        // Global search verification across Customer (by NIC & phone)
        $uniqueNic = '91' . random_int(10000000, 99999999) . 'V';
        $uniquePhone = '077' . random_int(1000000, 9999999);
        $customer = Customer::create([
            'full_name' => 'Phase1 Search Customer',
            'nic_or_passport' => $uniqueNic,
            'phone_primary' => $uniquePhone,
            'permanent_address' => 'Kegalle Town',
            'status' => 'Prospect',
        ]);

        try {
            $resultsByNic = CustomerResource::getGlobalSearchResults($uniqueNic);
            $this->assertTrue($resultsByNic->isNotEmpty(), 'Global search should match customer by NIC');

            $resultsByPhone = CustomerResource::getGlobalSearchResults($uniquePhone);
            $this->assertTrue($resultsByPhone->isNotEmpty(), 'Global search should match customer by phone');

            $this->assertContains('receipt_no', PaymentReceiptResource::getGloballySearchableAttributes());
            $this->assertContains('reservation_code', ProjectReservationResource::getGloballySearchableAttributes());
            $this->assertContains('easyPaymentSchedule.loan_number', ProjectReservationResource::getGloballySearchableAttributes());
            $this->assertContains('code', ProjectResource::getGloballySearchableAttributes());
        } finally {
            $customer->forceDelete();
        }
    }
}
