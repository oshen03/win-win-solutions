<?php

namespace App\Services;

use App\Models\ContractMilestone;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class ContractMilestoneInvoicePdfService
{
    public static function generate(ContractMilestone $milestone): \Barryvdh\DomPDF\PDF
    {
        $milestone->loadMissing(['serviceContract.customer', 'serviceContract.branch']);

        return Pdf::loadView('pdf.milestone_invoice', [
            'milestone' => $milestone,
            'contract' => $milestone->serviceContract,
            'customer' => $milestone->serviceContract?->customer,
            'bankAccounts' => app(SystemSettingsService::class)->getArray('company_bank_accounts_json', []),
        ])
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true)
            ->setOption('defaultFont', 'Helvetica');
    }

    public static function download(ContractMilestone $milestone): Response
    {
        app(ConstructionCostingService::class)->issueMilestoneInvoice($milestone);
        $safeNo = preg_replace('/[^A-Za-z0-9_-]/', '_', $milestone->fresh()->invoice_no ?: (string) $milestone->id);

        return self::generate($milestone->fresh())->download("WinWin_Stage_Invoice_{$safeNo}.pdf");
    }
}
