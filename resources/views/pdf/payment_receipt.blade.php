<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Official Receipt - {{ $receipt->receipt_no }}</title>
    <style>
        @page { margin: 28px 36px; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #1f2937; font-size: 11.5px; line-height: 1.5; }
        .letterhead { border-bottom: 3px solid #b71c1c; padding-bottom: 12px; margin-bottom: 18px; }
        .letterhead table { width: 100%; border-collapse: collapse; }
        .brand { font-size: 20px; font-weight: bold; color: #b71c1c; letter-spacing: 0.5px; text-transform: uppercase; }
        .sub { font-size: 9px; color: #4b5563; text-transform: uppercase; letter-spacing: 0.8px; }
        .address { font-size: 9px; color: #4b5563; margin-top: 3px; }
        .title-bar { background: #111827; color: #ffffff; padding: 6px 12px; font-weight: bold; font-size: 12px; letter-spacing: 0.8px; text-transform: uppercase; margin-bottom: 14px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 3px; font-size: 9.5px; font-weight: bold; background: #fef2f2; color: #b71c1c; border: 1px solid #fecaca; }
        .grid-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .grid-table th, .grid-table td { border: 1px solid #d1d5db; padding: 6px 9px; text-align: left; }
        .grid-table th { background: #f3f4f6; color: #374151; width: 24%; font-size: 10px; text-transform: uppercase; }
        .amount-box { border: 2px solid #b71c1c; background: #fff5f5; padding: 10px 14px; margin: 14px 0; }
        .amount-figures { font-size: 18px; font-weight: bold; color: #b71c1c; }
        .stamp-box { width: 92px; height: 92px; border: 1.5px dashed #374151; text-align: center; vertical-align: middle; font-size: 8.5px; color: #374151; padding: 6px; background: #f9fafb; }
        .footer-row { width: 100%; margin-top: 28px; border-collapse: collapse; }
        .sig-line { width: 200px; border-top: 1px solid #374151; padding-top: 5px; font-size: 10px; font-weight: bold; text-align: center; }
        .status-void { color: #b91c1c; font-weight: bold; }
    </style>
</head>
<body>
    <div class="letterhead">
        <table>
            <tr>
                <td style="width: 65%;">
                    <div class="brand">WIN WIN SOLUTIONS (PVT) LTD</div>
                    <div class="sub">Real Estate, Land Development &amp; Construction Engineering &bull; Reg. No: PV 00357665</div>
                    <div class="address">
                        Jubilee Building / NO 08, Jubilee Shopping Mall, Kandy Road, Kegalle 71000, Sri Lanka<br>
                        Tel: +94 74 258 6690 / 077 732 8472 &bull; Email: info@winwinsolutions.lk
                    </div>
                </td>
                <td style="width: 35%; text-align: right; font-size: 10px;">
                    <div class="badge">{{ \App\Models\PaymentReceipt::RECEIPT_TYPES[$receipt->receipt_type] ?? $receipt->receipt_type }}</div>
                    <div style="margin-top: 6px;"><strong>Receipt No:</strong> {{ $receipt->receipt_no }}</div>
                    <div><strong>Date:</strong> {{ $receipt->receipt_date?->format('d F Y') }}</div>
                    <div><strong>Status:</strong> <span class="{{ $receipt->status === 'Reversed' ? 'status-void' : '' }}">{{ $receipt->status }}</span></div>
                </td>
            </tr>
        </table>
    </div>

    <div class="title-bar">Official Payment Receipt</div>

    <table class="grid-table">
        <tr>
            <th>Received From</th>
            <td><strong>{{ $receipt->payer_name }}</strong> @if($receipt->customer) ({{ $receipt->customer->customer_code }}) @endif</td>
            <th>NIC / Passport</th>
            <td>{{ $receipt->payer_nic ?: ($receipt->customer?->nic_or_passport ?? 'N/A') }}</td>
        </tr>
        <tr>
            <th>Contact Tel</th>
            <td>{{ $receipt->payer_phone ?: ($receipt->customer?->phone_primary ?? 'N/A') }}</td>
            <th>Branch</th>
            <td>{{ $receipt->branch?->name ?? 'Kegalle Head Office' }}</td>
        </tr>
        <tr>
            <th>Project / Asset</th>
            <td>{{ $receipt->project?->name ?? 'General / Brokerage' }}</td>
            <th>Reservation / Lot</th>
            <td>
                @if($receipt->reservation)
                    {{ $receipt->reservation->reservation_code }}
                    @if($receipt->reservation->lot) ({{ $receipt->reservation->lot->lot_number }}) @endif
                @else
                    N/A
                @endif
            </td>
        </tr>
        <tr>
            <th>Payment Method</th>
            <td>{{ \App\Models\PaymentReceipt::PAYMENT_METHODS[$receipt->payment_method] ?? $receipt->payment_method }}</td>
            <th>Bank / Reference</th>
            <td>{{ trim(($receipt->bank_account_label ? $receipt->bank_account_label . ' — ' : '') . ($receipt->bank_reference ?? 'Counter')) }}</td>
        </tr>
    </table>

    @if($receipt->cheques->isNotEmpty())
        <table class="grid-table">
            <tr>
                <th>Cheque Number</th>
                <th>Bank &amp; Branch</th>
                <th>Cheque Date</th>
                <th>Cheque Status</th>
            </tr>
            @foreach($receipt->cheques as $chq)
                <tr>
                    <td><strong>{{ $chq->cheque_no }}</strong></td>
                    <td>{{ $chq->bank_name }} {{ $chq->branch_name ? '(' . $chq->branch_name . ')' : '' }}</td>
                    <td>{{ $chq->cheque_date?->format('d M Y') }}</td>
                    <td>{{ $chq->status }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    <div class="amount-box">
        <div><strong>Amount Received in Figures:</strong> <span class="amount-figures">LKR {{ number_format((float) $receipt->amount, 2) }}</span></div>
        <div style="margin-top: 4px;"><strong>Amount in Words:</strong> {{ $amountInWords }}</div>
        @if($receipt->notes)
            <div style="margin-top: 4px; font-size: 10px; color: #4b5563;"><strong>Narration:</strong> {{ $receipt->notes }}</div>
        @endif
    </div>

    <table class="footer-row">
        <tr>
            <td style="width: 35%; vertical-align: bottom;">
                <div class="sig-line">Customer / Payer Signature</div>
            </td>
            <td style="width: 35%; vertical-align: bottom;">
                <div class="sig-line">
                    Authorized Cashier<br>
                    <span style="font-weight: normal; font-size: 9px; color: #6b7280;">{{ $receipt->receivedBy?->name ?? 'Accounts Division' }}</span>
                </div>
            </td>
            <td style="width: 30%; text-align: right; vertical-align: middle;">
                @if($receipt->stamp_duty_applicable)
                    <table style="margin-left: auto; border-collapse: collapse;">
                        <tr>
                            <td class="stamp-box">
                                <strong>REVENUE STAMP</strong><br>
                                Rs. {{ number_format((float) $receipt->stamp_duty_fee, 0) }}/=<br>
                                <span style="font-size: 7.5px;">Affix &amp; Cancel<br>Herewith</span>
                            </td>
                        </tr>
                    </table>
                @else
                    <div style="font-size: 8.5px; color: #6b7280;">Stamp Exempt (&lt; Threshold)</div>
                @endif
            </td>
        </tr>
    </table>
</body>
</html>
