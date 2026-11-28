<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BOQ Quotation - {{ $quotation->quotation_no }}</title>
    <style>
        @page { margin: 28px 34px; }
        body { font-family: Helvetica, Arial, sans-serif; color: #1f2937; font-size: 10.5px; line-height: 1.45; }
        .header { border-bottom: 3px solid #b71c1c; padding-bottom: 10px; margin-bottom: 14px; }
        .brand { font-size: 19px; font-weight: bold; color: #b71c1c; text-transform: uppercase; }
        .sub { font-size: 8.5px; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 1px solid #d1d5db; padding: 5px 7px; }
        th { background: #f3f4f6; text-align: left; font-size: 9.5px; text-transform: uppercase; }
        .num { text-align: right; }
        .section-row { background: #fee2e2; color: #991b1b; font-weight: bold; }
        .totals-table { width: 46%; margin-left: auto; }
        .grand { background: #111827; color: #ffffff; font-weight: bold; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <table style="border: none; margin: 0;">
            <tr>
                <td style="border: none; padding: 0; width: 65%;">
                    <div class="brand">WIN WIN SOLUTIONS (PVT) LTD</div>
                    <div class="sub">Construction, Land Contracting &amp; Engineering &bull; Reg No: PV 00357665</div>
                    <div class="sub">NO 08, Jubilee Shopping Mall, Kandy Road, Kegalle 71000 &bull; Tel: +94 74 258 6690</div>
                </td>
                <td style="border: none; padding: 0; width: 35%; text-align: right;">
                    <div style="font-size: 14px; font-weight: bold; color: #111827;">BOQ QUOTATION</div>
                    <div><strong>No:</strong> {{ $quotation->quotation_no }}</div>
                    <div><strong>Date:</strong> {{ $quotation->quotation_date?->format('d M Y') }}</div>
                    <div><strong>Valid Until:</strong> {{ $quotation->valid_until_date?->format('d M Y') ?? '30 Days' }}</div>
                </td>
            </tr>
        </table>
    </div>

    <table>
        <tr>
            <th>Client</th>
            <td>{{ $quotation->customer?->full_name }} ({{ $quotation->customer?->customer_code }})</td>
            <th>Vertical</th>
            <td>{{ \App\Models\Quotation::VERTICALS[$quotation->vertical] ?? $quotation->vertical }}</td>
        </tr>
        <tr>
            <th>Project / Site</th>
            <td>{{ $quotation->title }} — {{ $quotation->site_location }}</td>
            <th>Prepared By</th>
            <td>{{ $quotation->preparedBy?->name ?? 'Engineering Division' }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th style="width: 8%;">#</th>
                <th>Description of Work</th>
                <th style="width: 10%;">Unit</th>
                <th style="width: 10%;" class="num">Qty</th>
                <th style="width: 15%;" class="num">Rate (LKR)</th>
                <th style="width: 17%;" class="num">Amount (LKR)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sections as $sectionName => $rows)
                <tr>
                    <td colspan="6" class="section-row">{{ $sectionName }}</td>
                </tr>
                @foreach($rows as $idx => $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->description }}</td>
                        <td>{{ $item->unit }}</td>
                        <td class="num">{{ number_format((float) $item->quantity, 2) }}</td>
                        <td class="num">{{ number_format((float) $item->unit_rate, 2) }}</td>
                        <td class="num">{{ number_format((float) $item->line_total, 2) }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <table class="totals-table">
        <tr><th>BOQ Subtotal</th><td class="num">Rs. {{ number_format((float) $quotation->subtotal, 2) }}</td></tr>
        <tr><th>Contractor Margin ({{ number_format((float) $quotation->margin_pct, 1) }}%)</th><td class="num">Rs. {{ number_format((float) $quotation->margin_amount, 2) }}</td></tr>
        @if((float) $quotation->discount_amount > 0)
            <tr><th>Discount</th><td class="num">- Rs. {{ number_format((float) $quotation->discount_amount, 2) }}</td></tr>
        @endif
        @if($quotation->apply_sscl)
            <tr><th>SSCL ({{ number_format((float) $quotation->sscl_pct, 2) }}%)</th><td class="num">Rs. {{ number_format((float) $quotation->sscl_amount, 2) }}</td></tr>
        @endif
        @if($quotation->apply_vat)
            <tr><th>VAT ({{ number_format((float) $quotation->vat_pct, 2) }}%)</th><td class="num">Rs. {{ number_format((float) $quotation->vat_amount, 2) }}</td></tr>
        @endif
        <tr class="grand"><td>GRAND TOTAL</td><td class="num">Rs. {{ number_format((float) $quotation->grand_total, 2) }}</td></tr>
    </table>

    @if(!empty($bankAccounts))
        <div style="font-size: 9.5px; color: #374151; margin-top: 8px;">
            <strong>Company Bank Details:</strong>
            @foreach($bankAccounts as $bank)
                {{ $bank['bank_name'] ?? '' }} ({{ $bank['branch'] ?? '' }}) A/C: {{ $bank['account_number'] ?? '' }} &nbsp;|&nbsp;
            @endforeach
        </div>
    @endif
    @if($quotation->terms_and_conditions)
        <div style="margin-top: 8px; font-size: 9.5px;"><strong>Terms:</strong> {{ $quotation->terms_and_conditions }}</div>
    @endif
</body>
</html>
