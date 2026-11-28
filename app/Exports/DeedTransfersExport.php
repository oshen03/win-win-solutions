<?php

namespace App\Exports;

use App\Models\DeedTransfer;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DeedTransfersExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(
        private readonly ?int $projectId = null
    ) {}

    public function collection(): Collection
    {
        $query = DeedTransfer::query()
            ->with(['project', 'lot', 'reservation', 'registeredByStaff', 'issuedByStaff'])
            ->latest('id');

        if ($this->projectId) {
            $query->where('project_id', $this->projectId);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Project',
            'Lot Number',
            'Reservation Code',
            'Customer Name',
            'Instruction Received Date',
            'Stamp Payable (Rs.)',
            'Stamp Paid (Rs.)',
            'Stamp Request Date',
            'Stamp Paid Date',
            'Assigned Lawyer',
            'Deed No',
            'Deed Date',
            'Daybook No',
            'LR Submission Date',
            'LR Registered Date',
            'Registered Folio No',
            'Handover Method',
            'Handover Date',
            'Issued By',
            'Received By',
            'Remarks',
        ];
    }

    /**
     * @param  DeedTransfer  $row
     */
    public function map($row): array
    {
        return [
            $row->project?->name ?? 'N/A',
            $row->lot?->lot_number ?? 'N/A',
            $row->reservation?->reservation_code ?? 'N/A',
            $row->reservation?->customer_name ?? $row->received_by_name ?? 'N/A',
            $row->instruction_received_date?->format('Y-m-d') ?? '',
            number_format((float) $row->stamp_payable_amount, 2, '.', ''),
            number_format((float) $row->stamp_paid_amount, 2, '.', ''),
            $row->stamp_request_date?->format('Y-m-d') ?? '',
            $row->stamp_paid_date?->format('Y-m-d') ?? '',
            $row->assigned_lawyer ?? '',
            $row->deed_no ?? '',
            $row->deed_date?->format('Y-m-d') ?? '',
            $row->daybook_no ?? '',
            $row->lr_submission_date?->format('Y-m-d') ?? '',
            $row->lr_registered_date?->format('Y-m-d') ?? '',
            $row->registered_folio_no ?? '',
            DeedTransfer::HANDOVER_METHODS[$row->handover_method] ?? ($row->handover_method ?? ''),
            $row->handover_date?->format('Y-m-d') ?? '',
            $row->issuedByStaff?->name ?? '',
            $row->received_by_name ?? '',
            $row->remarks ?? '',
        ];
    }
}
