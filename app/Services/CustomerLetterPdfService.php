<?php

namespace App\Services;

use App\Models\CustomerLetter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class CustomerLetterPdfService
{
    /**
     * Build structured default content payload for any REBS customer letter type.
     *
     * @return array<string, mixed>
     */
    public static function buildDefaultPayload(CustomerLetter $letter): array
    {
        $letter->loadMissing(['reservation.project', 'reservation.lot', 'issuedBy']);
        $res = $letter->reservation;
        $project = $res?->project;
        $lot = $res?->lot;

        $customerName = $res?->customer_name ?: 'Valued Customer';
        $projectName = $project?->name ?: 'Land Development Project';
        $lotNumber = $lot?->lot_number ?: 'Assigned Lot';
        $resCode = $res?->reservation_code ?: 'N/A';
        $netPrice = number_format((float) ($res?->net_selling_price ?? 0), 2);
        $downPayment = number_format((float) ($res?->minimum_down_payment ?? 0), 2);
        $dpDue = $res?->down_payment_due_date?->format('d M Y') ?? 'upon agreement';
        $fullDue = $res?->full_payment_due_date?->format('d M Y') ?? 'as scheduled';

        $templates = [
            'Advance_1st' => [
                'subject' => "Receipt & Confirmation of Advance Deposit — {$resCode} ({$projectName}, {$lotNumber})",
                'body' => "Dear {$customerName},\n\nWe acknowledge receipt of your reservation advance for {$lotNumber} at {$projectName} under Reservation Reference {$resCode}. The net agreed consideration is Rs. {$netPrice}. Kindly remit the remaining minimum down payment of Rs. {$downPayment} on or before {$dpDue} to proceed with formal contract execution.",
            ],
            'EP_1st' => [
                'subject' => "Welcome & Easy Payment Facility Confirmation — {$resCode} ({$projectName}, {$lotNumber})",
                'body' => "Dear {$customerName},\n\nThank you for enrolling in the Win Win Solutions Easy Payment facility for {$lotNumber} at {$projectName} (Reservation {$resCode}). Please find your agreed instalment schedule and ensure monthly rentals are remitted on or before each scheduled due date at our Kegalle Head Office or designated branches.",
            ],
            'Fence_Letter' => [
                'subject' => "Site Demarcation & Boundary Fence Clearance Notice — {$projectName} ({$lotNumber})",
                'body' => "Dear {$customerName},\n\nThis is to confirm that boundary pegs and survey demarcation for {$lotNumber} at {$projectName} (Reservation {$resCode}) have been completed by our licensed survey team. You are hereby authorized to erect temporary/permanent perimeter fencing strictly in accordance with the approved Block-Out Survey Plan.",
            ],
            '1st_Reminder' => [
                'subject' => "First Payment Reminder — Reservation {$resCode} ({$projectName}, {$lotNumber})",
                'body' => "Dear {$customerName},\n\nOur records indicate an overdue balance on your account for {$lotNumber} at {$projectName} (Reservation {$resCode}). We kindly request you to settle the outstanding instalment/down payment at your earliest convenience to avoid late delay interest penalties.",
            ],
            '2nd_Reminder' => [
                'subject' => "Second & Urgent Payment Reminder — Reservation {$resCode} ({$projectName}, {$lotNumber})",
                'body' => "Dear {$customerName},\n\nFurther to our First Reminder regarding {$lotNumber} at {$projectName} (Reservation {$resCode}), the overdue amount remains unsettled. Please treat this notice as urgent and contact our Accounts & Cashier Department within seven (7) days.",
            ],
            'Notice_Of_Termination' => [
                'subject' => "NOTICE OF TERMINATION (NOT) — Reservation {$resCode} ({$projectName}, {$lotNumber})",
                'body' => "Dear {$customerName},\n\nTAKE NOTICE that due to continued non-settlement of dues under Reservation {$resCode} for {$lotNumber} at {$projectName} beyond the stipulated due date ({$fullDue}), Win Win Solutions (Pvt) Ltd intends to terminate the said reservation agreement unless full arrears and accrued delay charges are settled within fourteen (14) days of this notice.",
            ],
            'Termination_Letter' => [
                'subject' => "FORMAL TERMINATION OF RESERVATION — {$resCode} ({$projectName}, {$lotNumber})",
                'body' => "Dear {$customerName},\n\nConsequent to the Notice of Termination issued earlier and the continued default in settlement for {$lotNumber} at {$projectName}, please be informed that Reservation {$resCode} stands formally terminated with immediate effect in accordance with the terms of the agreement.",
            ],
            'Resale_Letter' => [
                'subject' => "Approval & Processing of Lot Resale / Assignment — {$resCode} ({$projectName}, {$lotNumber})",
                'body' => "Dear {$customerName},\n\nWe acknowledge your formal request regarding the resale/re-allocation of {$lotNumber} at {$projectName} under Reservation {$resCode}. Subject to settlement of administrative charges and verification of clear account standing, our Legal & Sales Divisions will process the transfer documentation.",
            ],
        ];

        $selected = $templates[$letter->letter_type] ?? [
            'subject' => "Official Customer Notice — {$resCode} ({$projectName}, {$lotNumber})",
            'body' => "Dear {$customerName},\n\nPlease contact Win Win Solutions (Pvt) Ltd regarding your reservation {$resCode} for {$lotNumber} at {$projectName}.",
        ];

        return array_merge([
            'subject' => $selected['subject'],
            'body' => $selected['body'],
            'customer_name' => $customerName,
            'customer_nic' => $res?->customer_nic,
            'customer_address' => $res?->customer_address,
            'customer_phone' => $res?->customer_phone,
            'reservation_code' => $resCode,
            'project_name' => $projectName,
            'lot_number' => $lotNumber,
        ], is_array($letter->content_payload) ? $letter->content_payload : []);
    }

    public static function generate(CustomerLetter $letter): \Barryvdh\DomPDF\PDF
    {
        $letter->loadMissing(['reservation.project', 'reservation.lot', 'issuedBy']);
        $payload = self::buildDefaultPayload($letter);

        return Pdf::loadView('pdf.customer_letter', [
            'letter' => $letter,
            'payload' => $payload,
        ])
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true)
            ->setOption('defaultFont', 'Helvetica');
    }

    /**
     * Render, store PDF to public disk, stamp printed_at, and return download response.
     */
    public static function generateAndDownload(CustomerLetter $letter, bool $markPrinted = true): Response
    {
        $payload = self::buildDefaultPayload($letter);
        $pdf = self::generate($letter);

        $safeRef = preg_replace('/[^A-Za-z0-9_-]/', '_', $letter->reference_no);
        $relativePath = "customer-letters/{$safeRef}.pdf";
        Storage::disk('public')->put($relativePath, $pdf->output());

        $updates = [
            'content_payload' => $payload,
            'pdf_path' => $relativePath,
            'generated_at' => $letter->generated_at ?? now(),
        ];

        if ($markPrinted) {
            $updates['printed_at'] = now();
        }

        $letter->update($updates);

        return $pdf->download("WinWin_Letter_{$safeRef}.pdf");
    }

    /**
     * Livewire/Filament-compatible StreamedResponse PDF download.
     */
    public static function streamDownload(CustomerLetter $letter, bool $markPrinted = true): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $payload = self::buildDefaultPayload($letter);
        $pdf = self::generate($letter);

        $safeRef = preg_replace('/[^A-Za-z0-9_-]/', '_', $letter->reference_no);
        $relativePath = "customer-letters/{$safeRef}.pdf";
        Storage::disk('public')->put($relativePath, $pdf->output());

        $updates = [
            'content_payload' => $payload,
            'pdf_path' => $relativePath,
            'generated_at' => $letter->generated_at ?? now(),
        ];

        if ($markPrinted) {
            $updates['printed_at'] = now();
        }

        $letter->update($updates);

        return response()->streamDownload(static function () use ($pdf): void {
            echo $pdf->output();
        }, "WinWin_Letter_{$safeRef}.pdf", ['Content-Type' => 'application/pdf']);
    }
}
