<?php

namespace App\Services;

use App\Models\ProjectReservation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class AgreementOfSalePdfService
{
    public static function generate(ProjectReservation $reservation): \Barryvdh\DomPDF\PDF
    {
        $reservation->loadMissing([
            'project',
            'lot',
            'customer',
            'salesOfficer',
        ]);

        if (empty($reservation->agreement_no)) {
            $reservation->agreement_no = 'AGR-' . ($reservation->reservation_code ?: $reservation->id);
            $reservation->saveQuietly();
        }

        return Pdf::loadView('pdf.agreement_of_sale', [
            'reservation' => $reservation,
            'project' => $reservation->project,
            'lot' => $reservation->lot,
            'customer' => $reservation->customer,
        ])
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true)
            ->setOption('defaultFont', 'Helvetica');
    }

    public static function download(ProjectReservation $reservation): Response
    {
        $safeCode = preg_replace('/[^A-Za-z0-9_-]/', '_', $reservation->reservation_code ?: (string) $reservation->id);

        return self::generate($reservation)->download("Agreement_Of_Sale_{$safeCode}.pdf");
    }
}
