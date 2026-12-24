<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\RecoveryWorkbenchPage;
use App\Models\BrokerageLead;
use App\Models\ChequeRegister;
use App\Models\ExpenseVoucher;
use App\Models\PaymentReceipt;
use App\Models\Project;
use App\Models\ProjectLot;
use App\Models\ProjectOwnerPayment;
use App\Models\ProjectReservation;
use App\Models\RegulatoryApproval;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RoleKpiStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        $user = auth()->user();

        if (! $user) {
            return [];
        }

        // 1. Director / Branch Manager view
        if ($user->hasAnyRole(['Super Admin', 'Director', 'Branch Manager'])) {
            $pendingProjects = Project::where('lifecycle_stage', 'Approval')->count();
            $pendingDiscounts = ProjectReservation::where('discount_approval_status', 'Pending')->count();
            $pendingVouchers = ExpenseVoucher::where('status', 'Pending_Approval')->count();
            $totalPendingApprovals = $pendingProjects + $pendingDiscounts + $pendingVouchers;

            $cashToday = (float) PaymentReceipt::where('status', 'Posted')
                ->whereDate('receipt_date', today())
                ->sum('amount');
            $cashMonth = (float) PaymentReceipt::where('status', 'Posted')
                ->whereMonth('receipt_date', now()->month)
                ->whereYear('receipt_date', now()->year)
                ->sum('amount');

            $salesMonth = ProjectReservation::salesContracts()
                ->whereNotIn('status', ['Cancelled', 'Resold'])
                ->whereMonth('reservation_date', now()->month)
                ->whereYear('reservation_date', now()->year)
                ->count();

            $buckets = RecoveryWorkbenchPage::summarizeOverdueBuckets();
            $overdueTotal = (float) collect($buckets)->sum('amount');
            $overdueCount = (int) collect($buckets)->sum('count');

            return [
                Stat::make('Approvals Waiting', (string) $totalPendingApprovals)
                    ->description("{$pendingProjects} projects • {$pendingDiscounts} discounts • {$pendingVouchers} expenses")
                    ->descriptionIcon('heroicon-m-clipboard-document-check')
                    ->color($totalPendingApprovals > 0 ? 'warning' : 'success'),

                Stat::make('Cash Collected (Month)', 'Rs. ' . number_format($cashMonth, 0))
                    ->description('Today: Rs. ' . number_format($cashToday, 0))
                    ->descriptionIcon('heroicon-m-banknotes')
                    ->color('success'),

                Stat::make('Sales This Month', "{$salesMonth} Lots")
                    ->description(ProjectLot::where('status', 'Available')->count() . ' lots currently available')
                    ->descriptionIcon('heroicon-m-document-check')
                    ->color('primary'),

                Stat::make('Overdue Arrears', 'Rs. ' . number_format($overdueTotal, 0))
                    ->description("{$overdueCount} overdue loan account(s)")
                    ->descriptionIcon('heroicon-m-exclamation-triangle')
                    ->color($overdueCount > 0 ? 'danger' : 'success'),
            ];
        }

        // 2. Cashier / Manager Accounts view
        if ($user->hasAnyRole(['Manager Accounts', 'Accounts Manager', 'Cashier'])) {
            $todayReceiptsCount = PaymentReceipt::whereDate('receipt_date', today())->count();
            $todayReceiptsSum = (float) PaymentReceipt::where('status', 'Posted')
                ->whereDate('receipt_date', today())
                ->sum('amount');
            $pendingCheques = ChequeRegister::whereIn('status', ['Received', 'Deposited'])->count();
            $vouchersToPay = ExpenseVoucher::where('status', 'Approved')->count();
            $buckets = RecoveryWorkbenchPage::summarizeOverdueBuckets();
            $overdueCount = (int) collect($buckets)->sum('count');

            return [
                Stat::make("Today's Receipts", "{$todayReceiptsCount} • Rs. " . number_format($todayReceiptsSum, 0))
                    ->description('Official posted receipts today')
                    ->descriptionIcon('heroicon-m-receipt-percent')
                    ->color('success'),

                Stat::make('Cheques Pending', (string) $pendingCheques)
                    ->description('Received or waiting bank clearance')
                    ->descriptionIcon('heroicon-m-credit-card')
                    ->color($pendingCheques > 0 ? 'warning' : 'success'),

                Stat::make('Overdue Accounts', (string) $overdueCount)
                    ->description('In-house loan instalments overdue')
                    ->descriptionIcon('heroicon-m-phone')
                    ->color($overdueCount > 0 ? 'danger' : 'success'),

                Stat::make('Vouchers Ready to Pay', (string) $vouchersToPay)
                    ->description('Approved expense vouchers awaiting payment')
                    ->descriptionIcon('heroicon-m-document-currency-dollar')
                    ->color('info'),
            ];
        }

        // 3. Project Officer view
        if ($user->hasRole('Project Officer')) {
            $activeProjects = Project::where('lifecycle_stage', '!=', 'Closed')->count();
            $inDevelopment = Project::where('lifecycle_stage', 'Developing')->count();
            $pendingApprovals = RegulatoryApproval::whereIn('status', ['Not_Started', 'Submitted', 'Query_Raised'])->count();
            $scheduledTranches = ProjectOwnerPayment::where('status', 'Scheduled')->count();

            return [
                Stat::make('Active Projects', (string) $activeProjects)
                    ->description("{$inDevelopment} currently in Development")
                    ->descriptionIcon('heroicon-m-building-office-2')
                    ->color('primary'),

                Stat::make('Pending Authority Approvals', (string) $pendingApprovals)
                    ->description('UDA, Pradeshiya Sabha & survey clearances')
                    ->descriptionIcon('heroicon-m-document-text')
                    ->color($pendingApprovals > 0 ? 'warning' : 'success'),

                Stat::make('Owner Tranches Scheduled', (string) $scheduledTranches)
                    ->description('Land purchase payments pending disbursement')
                    ->descriptionIcon('heroicon-m-banknotes')
                    ->color('info'),

                Stat::make('Available Lots', (string) ProjectLot::where('status', 'Available')->count())
                    ->description('Across all active projects')
                    ->descriptionIcon('heroicon-m-squares-2x2')
                    ->color('success'),
            ];
        }

        // 4. Sales Officer / Brokering Agent view
        $availableLots = ProjectLot::where('status', 'Available')->count();
        $pendingAdvance = ProjectReservation::salesContracts()
            ->whereIn('status', ['Booked_Pending_Advance', 'Pending'])
            ->count();
        $activeLeads = BrokerageLead::whereIn('stage', ['New', 'Inspection Scheduled', 'Negotiation'])->count();
        $mySales = ProjectReservation::salesContracts()
            ->where('sales_officer_id', $user->id)
            ->whereNotIn('status', ['Cancelled', 'Resold'])
            ->count();

        return [
            Stat::make('Available Lots', (string) $availableLots)
                ->description('Ready to sell right now')
                ->descriptionIcon('heroicon-m-squares-2x2')
                ->color('success'),

            Stat::make('Pending Advance Bookings', (string) $pendingAdvance)
                ->description('14-day booking holds waiting for advance')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pendingAdvance > 0 ? 'warning' : 'success'),

            Stat::make('Active Leads', (string) $activeLeads)
                ->description('Open buyer inquiries to follow up')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),

            Stat::make('My Active Sales', (string) $mySales)
                ->description('Assigned to you')
                ->descriptionIcon('heroicon-m-document-check')
                ->color('primary'),
        ];
    }
}
