<?php

namespace App\Services;

use App\Models\PayrollItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class PayslipPdfService
{
    public static function generate(PayrollItem $item): \Barryvdh\DomPDF\PDF
    {
        $item->loadMissing(['payrollRun', 'staffProfile.branch']);

        return Pdf::loadView('pdf.staff_payslip', [
            'item' => $item,
            'run' => $item->payrollRun,
            'staff' => $item->staffProfile,
            'netInWords' => PaymentReceiptPdfService::amountToWords((float) $item->net_salary),
        ])
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true)
            ->setOption('defaultFont', 'Helvetica');
    }

    public static function download(PayrollItem $item): Response
    {
        $item->loadMissing(['payrollRun', 'staffProfile']);
        $code = preg_replace('/[^A-Za-z0-9_-]/', '_', ($item->staffProfile?->employee_code ?? 'EMP') . '_' . ($item->payrollRun?->payroll_month ?? 'PAY'));

        return self::generate($item)->download("WinWin_Payslip_{$code}.pdf");
    }
}
