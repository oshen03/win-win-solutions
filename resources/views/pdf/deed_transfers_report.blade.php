<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Legal &amp; Deed Transfer Registry Report</title>
    <style>
        @page { margin: 24px 28px; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #1f2937; font-size: 9px; }
        .header { border-bottom: 2px solid #b71c1c; padding-bottom: 8px; margin-bottom: 14px; }
        .brand { font-size: 16px; font-weight: bold; color: #b71c1c; text-transform: uppercase; }
        .sub { font-size: 8.5px; color: #4b5563; }
        table.report { width: 100%; border-collapse: collapse; }
        table.report th { background: #b71c1c; color: #fff; padding: 5px; border: 1px solid #991b1b; text-align: left; font-size: 8.5px; }
        table.report td { padding: 4px 5px; border: 1px solid #d1d5db; vertical-align: top; }
        table.report tr:nth-child(even) { background: #f9fafb; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    @include('pdf.partials.letterhead', [
        'compact' => true,
        'subtitle' => 'Legal & Deed Transfer Folio Report',
        'rightContent' => '<div style="font-weight: bold; color: #111827; text-transform: uppercase;">Deed Transfer Registry</div>'
            . '<div><strong>Generated:</strong> ' . e(now()->format('d M Y, h:i A')) . '</div>'
            . '<div><strong>Total Records:</strong> ' . e((string) $transfers->count()) . '</div>',
    ])

    <table class="report">
        <thead>
            <tr>
                <th>Project</th>
                <th>Lot #</th>
                <th>Instruction Date</th>
                <th class="text-right">Stamp Payable</th>
                <th class="text-right">Stamp Paid</th>
                <th>Lawyer</th>
                <th>Deed No &amp; Date</th>
                <th>Daybook No</th>
                <th>LR Folio No</th>
                <th>Handover Method &amp; Date</th>
                <th>Issued / Received</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transfers as $transfer)
                <tr>
                    <td>{{ $transfer->project?->name ?? 'N/A' }}</td>
                    <td><strong>{{ $transfer->lot?->lot_number ?? 'N/A' }}</strong></td>
                    <td>{{ $transfer->instruction_received_date?->format('d/m/Y') ?? '-' }}</td>
                    <td class="text-right">Rs. {{ number_format((float) $transfer->stamp_payable_amount, 2) }}</td>
                    <td class="text-right">Rs. {{ number_format((float) $transfer->stamp_paid_amount, 2) }}</td>
                    <td>{{ $transfer->assigned_lawyer ?: '-' }}</td>
                    <td>
                        {{ $transfer->deed_no ?: '-' }}
                        @if($transfer->deed_date)
                            <br><small>{{ $transfer->deed_date->format('d/m/Y') }}</small>
                        @endif
                    </td>
                    <td>{{ $transfer->daybook_no ?: '-' }}</td>
                    <td>{{ $transfer->registered_folio_no ?: '-' }}</td>
                    <td>
                        {{ \App\Models\DeedTransfer::HANDOVER_METHODS[$transfer->handover_method] ?? ($transfer->handover_method ?: '-') }}
                        @if($transfer->handover_date)
                            <br><small>{{ $transfer->handover_date->format('d/m/Y') }}</small>
                        @endif
                    </td>
                    <td>
                        {{ $transfer->issuedByStaff?->name ?? '-' }}
                        @if($transfer->received_by_name)
                            <br><small>To: {{ $transfer->received_by_name }}</small>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" style="text-align: center; padding: 14px;">No deed transfer records match the selected filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
