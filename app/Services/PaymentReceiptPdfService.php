<?php

namespace App\Services;

use App\Models\PaymentReceipt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class PaymentReceiptPdfService
{
    public static function generate(PaymentReceipt $receipt): \Barryvdh\DomPDF\PDF
    {
        $receipt->loadMissing([
            'customer',
            'project',
            'reservation.lot',
            'branch',
            'receivedBy',
            'cheques',
        ]);

        return Pdf::loadView('pdf.payment_receipt', [
            'receipt' => $receipt,
            'amountInWords' => self::amountToWords((float) $receipt->amount),
            'settings' => app(SystemSettingsService::class),
        ])
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true)
            ->setOption('defaultFont', 'Helvetica');
    }

    public static function download(PaymentReceipt $receipt): Response
    {
        $safeNo = preg_replace('/[^A-Za-z0-9_-]/', '_', $receipt->receipt_no);

        return self::generate($receipt)->download("WinWin_Receipt_{$safeNo}.pdf");
    }

    /**
     * Convert an LKR currency amount into human-readable English words for official receipts.
     */
    public static function amountToWords(float $amount): string
    {
        $whole = (int) floor($amount);
        $cents = (int) round(($amount - $whole) * 100);

        $words = trim(self::numberToWords($whole));
        $result = 'Sri Lanka Rupees ' . ($words !== '' ? $words : 'Zero');

        if ($cents > 0) {
            $result .= ' and Cents ' . trim(self::numberToWords($cents));
        }

        return $result . ' Only';
    }

    protected static function numberToWords(int $number): string
    {
        if ($number === 0) {
            return 'Zero';
        }

        $ones = [
            0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
            5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
            10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen',
            14 => 'Fourteen', 15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen',
            18 => 'Eighteen', 19 => 'Nineteen',
        ];
        $tens = [
            2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty',
            6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety',
        ];
        $scales = [
            1000000000 => 'Billion',
            1000000 => 'Million',
            1000 => 'Thousand',
            100 => 'Hundred',
        ];

        if ($number < 20) {
            return $ones[$number];
        }

        if ($number < 100) {
            $rem = $number % 10;

            return $tens[(int) floor($number / 10)] . ($rem > 0 ? ' ' . $ones[$rem] : '');
        }

        foreach ($scales as $divisor => $label) {
            if ($number >= $divisor) {
                $quotient = (int) floor($number / $divisor);
                $remainder = $number % $divisor;

                $str = self::numberToWords($quotient) . ' ' . $label;
                if ($remainder > 0) {
                    $str .= ($divisor === 100 ? ' and ' : ' ') . self::numberToWords($remainder);
                }

                return $str;
            }
        }

        return (string) $number;
    }
}
