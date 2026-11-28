<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $letter->letter_type_label }} - {{ $letter->reference_no }}</title>
    <style>
        @page { margin: 36px 46px; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #1f2937; font-size: 12px; line-height: 1.6; }
        .letterhead { border-bottom: 3px solid #b71c1c; padding-bottom: 14px; margin-bottom: 24px; }
        .letterhead table { width: 100%; border-collapse: collapse; }
        .brand { font-size: 21px; font-weight: bold; color: #b71c1c; letter-spacing: 0.6px; text-transform: uppercase; }
        .sub { font-size: 9px; color: #4b5563; text-transform: uppercase; letter-spacing: 1px; margin-top: 2px; }
        .address { font-size: 9.5px; color: #4b5563; margin-top: 4px; }
        .meta { text-align: right; font-size: 10px; color: #374151; }
        .ref-badge { display: inline-block; background: #fef2f2; color: #b71c1c; border: 1px solid #fecaca; padding: 3px 8px; border-radius: 4px; font-weight: bold; font-size: 10px; }
        .recipient { margin-bottom: 18px; background: #f9fafb; border-left: 3px solid #b71c1c; padding: 10px 14px; }
        .subject { font-size: 13px; font-weight: bold; text-decoration: underline; color: #111827; margin-bottom: 16px; }
        .body-copy { white-space: pre-line; text-align: justify; margin-bottom: 24px; }
        .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 28px; font-size: 10.5px; }
        .summary-table th, .summary-table td { border: 1px solid #d1d5db; padding: 6px 10px; text-align: left; }
        .summary-table th { background: #f3f4f6; color: #374151; width: 28%; }
        .signature { margin-top: 38px; }
        .sig-line { width: 220px; border-top: 1px solid #374151; padding-top: 6px; font-weight: bold; font-size: 11px; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; border-top: 1px solid #e5e7eb; padding-top: 6px; font-size: 8.5px; color: #6b7280; text-align: center; }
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
                        NO 08, Jubilee Shopping Mall, Kandy Road, Kegalle 71000, Sri Lanka<br>
                        Tel: +94 74 258 6690 / 077 732 8472 &bull; Email: info@winwinsolutions.lk &bull; Web: https://winwinsolutions.lk
                    </div>
                </td>
                <td style="width: 35%;" class="meta">
                    <div class="ref-badge">{{ $letter->letter_type_label }}</div>
                    <div style="margin-top: 6px;"><strong>Ref No:</strong> {{ $letter->reference_no }}</div>
                    <div><strong>Date:</strong> {{ ($letter->generated_at ?? now())->format('d F Y') }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="recipient">
        <strong>To:</strong> {{ $payload['customer_name'] ?? 'Valued Customer' }}<br>
        @if(!empty($payload['customer_nic']))
            <strong>NIC:</strong> {{ $payload['customer_nic'] }}<br>
        @endif
        @if(!empty($payload['customer_address']))
            <strong>Address:</strong> {{ $payload['customer_address'] }}<br>
        @endif
        @if(!empty($payload['customer_phone']))
            <strong>Tel:</strong> {{ $payload['customer_phone'] }}
        @endif
    </div>

    <div class="subject">{{ $payload['subject'] ?? $letter->letter_type_label }}</div>

    <div class="body-copy">{{ $payload['body'] ?? '' }}</div>

    <table class="summary-table">
        <tr>
            <th>Reservation Code</th>
            <td>{{ $payload['reservation_code'] ?? 'N/A' }}</td>
            <th>Project Name</th>
            <td>{{ $payload['project_name'] ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Subdivided Lot / Block</th>
            <td>{{ $payload['lot_number'] ?? 'N/A' }}</td>
            <th>Purchase Mode</th>
            <td>{{ $letter->reservation?->purchase_mode ?? 'N/A' }}</td>
        </tr>
    </table>

    <div class="signature">
        <p>Yours faithfully,<br><strong>For Win Win Solutions (Pvt) Ltd</strong></p>
        <div style="height: 36px;"></div>
        <div class="sig-line">
            Authorized Signatory<br>
            <span style="font-weight: normal; font-size: 9.5px; color: #6b7280;">
                Issued by: {{ $letter->issuedBy?->name ?? 'Operations & Customer Relations Desk' }}
            </span>
        </div>
    </div>

    <div class="footer">
        Win Win Solutions (Pvt) Ltd &bull; PV 00357665 &bull; Jubilee Building, Kandy Road, Kegalle &bull; System Generated Official Notice
    </div>
</body>
</html>
