<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Stage Invoice - {{ $milestone->invoice_no ?? $milestone->id }}</title>
    <style>
        @page { margin: 28px 34px; }
        body { font-family: Helvetica, Arial, sans-serif; color: #1f2937; font-size: 11px; line-height: 1.5; }
        .header { border-bottom: 3px solid #b71c1c; padding-bottom: 10px; margin-bottom: 16px; }
        .brand { font-size: 19px; font-weight: bold; color: #b71c1c; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        th, td { border: 1px solid #d1d5db; padding: 7px 9px; text-align: left; }
        th { background: #f3f4f6; font-size: 9.5px; text-transform: uppercase; }
        .num { text-align: right; }
        .net-box { background: #111827; color: #ffffff; font-weight: bold; font-size: 13px; }
    </style>
</head>
<body>
    @include('pdf.partials.letterhead', [
        'subtitle' => 'Construction & Engineering Milestone Tax/Commercial Invoice',
        'rightContent' => '<div style="font-size: 12px; font-weight: bold; color: #111827;">STAGE INVOICE</div>'
            . '<div><strong>Invoice No:</strong> ' . e($milestone->invoice_no) . '</div>'
            . '<div><strong>Date:</strong> ' . e(($milestone->invoiced_at ?? now())->format('d M Y')) . '</div>'
            . '<div><strong>Job Ref:</strong> ' . e($contract?->contract_no) . '</div>',
    ])

    <table>
        <tr>
            <th>Bill To (Client)</th>
            <td>{{ $customer?->full_name }} ({{ $customer?->nic_or_passport }})</td>
            <th>Site Location</th>
            <td>{{ $contract?->site_location ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Contract Title</th>
            <td>{{ $contract?->title }}</td>
            <th>Payment Due Date</th>
            <td>{{ $milestone->due_date?->format('d M Y') ?? 'Upon Presentation' }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Milestone Stage Description</th>
                <th class="num">Weight (%)</th>
                <th class="num">Gross Stage Value (LKR)</th>
                <th class="num">Retention Held (LKR)</th>
                <th class="num">Net Payable (LKR)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>{{ $milestone->stage_name }}</strong></td>
                <td class="num">{{ number_format((float) $milestone->weight_pct, 2) }}%</td>
                <td class="num">{{ number_format((float) $milestone->gross_amount, 2) }}</td>
                <td class="num">- {{ number_format((float) $milestone->retention_deducted, 2) }}</td>
                <td class="num"><strong>Rs. {{ number_format((float) $milestone->net_payable, 2) }}</strong></td>
            </tr>
        </tbody>
    </table>

    <table>
        <tr class="net-box">
            <td>NET AMOUNT PAYABLE FOR THIS STAGE</td>
            <td class="num">LKR {{ number_format((float) $milestone->net_payable, 2) }}</td>
        </tr>
    </table>

    @if(!empty($bankAccounts))
        <div style="font-size: 9.5px; color: #374151;">
            <strong>Remittance Bank Accounts:</strong><br>
            @foreach($bankAccounts as $bank)
                &bull; {{ $bank['bank_name'] ?? '' }} ({{ $bank['branch'] ?? '' }}) &mdash; A/C {{ $bank['account_number'] ?? '' }} ({{ $bank['account_name'] ?? 'Win Win Solutions' }})<br>
            @endforeach
        </div>
    @endif
</body>
</html>
