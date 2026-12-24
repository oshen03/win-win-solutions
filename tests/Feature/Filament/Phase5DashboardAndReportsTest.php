<?php

namespace Tests\Feature\Filament;

use App\Filament\Pages\LotAvailabilityPage;
use App\Filament\Pages\ReportsPage;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class Phase5DashboardAndReportsTest extends TestCase
{
    public function test_role_dashboards_reports_page_and_lot_availability_board_render_by_role(): void
    {
        $director = User::where('email', 'director@winwinsolutions.lk')->firstOrFail();

        $cashier = User::create([
            'name' => 'P5 Cashier',
            'email' => 'p5.cashier.' . random_int(1000, 9999) . '@winwinsolutions.lk',
            'password' => Hash::make('Password@123'),
            'branch' => 'Kegalle',
            'is_active' => true,
        ]);
        $cashier->assignRole('Cashier');

        $sales = User::create([
            'name' => 'P5 Sales',
            'email' => 'p5.sales.' . random_int(1000, 9999) . '@winwinsolutions.lk',
            'password' => Hash::make('Password@123'),
            'branch' => 'Kegalle',
            'is_active' => true,
        ]);
        $sales->assignRole('Sales Officer');

        try {
            // Director sees management dashboard + Reports page + Lot Availability
            $this->actingAs($director);
            $this->get('/admin')
                ->assertOk()
                ->assertSee('What To Do Today')
                ->assertSee('Approvals Waiting');
            $this->get('/admin/reports')
                ->assertOk()
                ->assertSee('--ww-surface', false)
                ->assertSee('Portfolio Profit &amp; Loss Overview', false)
                ->assertSee('Per-Project Profit &amp; Loss Analysis', false)
                ->assertSee('Project Financial Comparison')
                ->assertSee('Brokerage Leads by Pipeline Stage');

            Livewire::test(\App\Filament\Widgets\ProjectProfitLossWidget::class)
                ->assertSuccessful()
                ->assertSee('Revenue Breakdown')
                ->assertSee('Cost Breakdown');
            $this->get('/admin/lot-availability')->assertOk();
            Livewire::test(ReportsPage::class)->assertSuccessful();
            Livewire::test(LotAvailabilityPage::class)->assertSuccessful();

            // Cashier sees Cashier dashboard, cannot access Reports or Lot Availability
            $this->flushSession();
            $this->actingAs($cashier);
            $this->get('/admin')
                ->assertOk()
                ->assertSee('What To Do Today')
                ->assertSee('Bookings Waiting Advance');
            $this->get('/admin/reports')->assertForbidden();
            $this->get('/admin/lot-availability')->assertForbidden();

            // Sales Officer sees Sales dashboard + Lot Availability, cannot access Reports
            $this->flushSession();
            $this->actingAs($sales);
            $this->get('/admin')
                ->assertOk()
                ->assertSee('What To Do Today')
                ->assertSee('Available Lots');
            $this->get('/admin/lot-availability')->assertOk();
            $this->get('/admin/reports')->assertForbidden();
        } finally {
            $cashier->syncRoles([]);
            $cashier->delete();
            $sales->syncRoles([]);
            $sales->delete();
        }
    }
}
