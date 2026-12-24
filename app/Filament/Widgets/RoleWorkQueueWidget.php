<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\RecoveryWorkbenchPage;
use App\Filament\Pages\TakePaymentPage;
use App\Filament\Resources\ChequeRegisterResource;
use App\Filament\Resources\ExpenseVoucherResource;
use App\Filament\Resources\ProjectReservationResource;
use App\Filament\Resources\ProjectResource;
use App\Models\ChequeRegister;
use App\Models\ExpenseVoucher;
use App\Models\Project;
use App\Models\ProjectReservation;
use Filament\Widgets\Widget;

class RoleWorkQueueWidget extends Widget
{
    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected static string $view = 'filament.widgets.role-work-queue-widget';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $user = auth()->user();
        $roleMode = 'sales';

        if ($user?->hasAnyRole(['Super Admin', 'Director', 'Branch Manager'])) {
            $roleMode = 'management';
        } elseif ($user?->hasAnyRole(['Manager Accounts', 'Accounts Manager', 'Cashier'])) {
            $roleMode = 'cashier';
        } elseif ($user?->hasRole('Project Officer')) {
            $roleMode = 'projects';
        }

        return [
            'roleMode' => $roleMode,
            'projectsAwaitingApproval' => Project::where('lifecycle_stage', 'Approval')->latest('id')->limit(5)->get(),
            'pendingDiscounts' => ProjectReservation::salesContracts()
                ->where('discount_approval_status', 'Pending')
                ->latest('id')
                ->limit(5)
                ->get(),
            'pendingExpenses' => ExpenseVoucher::where('status', 'Pending_Approval')->latest('id')->limit(5)->get(),
            'pendingAdvanceBookings' => ProjectReservation::salesContracts()
                ->with(['project', 'lot'])
                ->whereIn('status', ['Booked_Pending_Advance', 'Pending'])
                ->orderBy('down_payment_due_date')
                ->limit(6)
                ->get(),
            'pendingCheques' => ChequeRegister::with('paymentReceipt')
                ->whereIn('status', ['Received', 'Deposited'])
                ->orderBy('cheque_date')
                ->limit(6)
                ->get(),
            'activeProjects' => Project::where('lifecycle_stage', '!=', 'Closed')
                ->latest('updated_at')
                ->limit(6)
                ->get(),
            'canTakePayment' => TakePaymentPage::canAccess(),
            'canNewSale' => ProjectReservationResource::canCreate(),
            'canViewProjects' => ProjectResource::canViewAny(),
            'canViewCheques' => ChequeRegisterResource::canViewAny(),
            'canViewExpenses' => ExpenseVoucherResource::canViewAny(),
            'canViewRecovery' => RecoveryWorkbenchPage::canAccess(),
        ];
    }
}
