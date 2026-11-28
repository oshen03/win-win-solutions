<?php

namespace App\Services;

use App\Models\Quotation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class QuotationPdfService
{
    public static function generate(Quotation $quotation): \Barryvdh\DomPDF\PDF
    {
        $quotation->loadMissing(['customer', 'branch', 'preparedBy', 'district', 'items']);

        return Pdf::loadView('pdf.boq_quotation', [
            'quotation' => $quotation,
            'sections' => $quotation->items->groupBy('section_name'),
            'bankAccounts' => app(SystemSettingsService::class)->getArray('company_bank_accounts_json', []),
        ])
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true)
            ->setOption('defaultFont', 'Helvetica');
    }

    public static function download(Quotation $quotation): Response
    {
        $safeNo = preg_replace('/[^A-Za-z0-9_-]/', '_', $quotation->quotation_no);

        return self::generate($quotation)->download("WinWin_BOQ_Quotation_{$safeNo}.pdf");
    }
}
