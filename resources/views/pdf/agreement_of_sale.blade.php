<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Agreement of Sale - {{ $reservation->agreement_no ?? $reservation->reservation_code }}</title>
    <style>
        @page { margin: 34px 42px; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #1f2937; font-size: 11px; line-height: 1.55; }
        .header { border-bottom: 3px solid #b71c1c; padding-bottom: 10px; margin-bottom: 18px; text-align: center; }
        .brand { font-size: 20px; font-weight: bold; color: #b71c1c; text-transform: uppercase; letter-spacing: 0.6px; }
        .sub { font-size: 9px; color: #4b5563; text-transform: uppercase; }
        .doc-title { font-size: 15px; font-weight: bold; text-transform: uppercase; text-decoration: underline; text-align: center; margin: 14px 0; color: #111827; }
        .box { border: 1px solid #d1d5db; background: #f9fafb; padding: 10px 12px; margin-bottom: 14px; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .info-table th, .info-table td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; font-size: 10.5px; }
        .info-table th { background: #f3f4f6; width: 26%; }
        .clause { margin-bottom: 10px; text-align: justify; }
        .signatures { width: 100%; border-collapse: collapse; margin-top: 38px; }
        .sig-cell { width: 46%; vertical-align: bottom; padding-top: 30px; }
        .sig-line { border-top: 1px solid #374151; padding-top: 5px; font-weight: bold; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">WIN WIN SOLUTIONS COM (PVT) LTD</div>
        <div class="sub">Reg. No: PV 00357665 &bull; Jubilee Building, Kandy Road, Kegalle 71000, Sri Lanka</div>
    </div>

    <div class="doc-title">MEMORANDUM OF AGREEMENT OF SALE</div>
    <p style="text-align: center; font-size: 10px; color: #4b5563; margin-top: -8px;">
        <strong>Agreement No:</strong> {{ $reservation->agreement_no ?? ('AGR-' . $reservation->reservation_code) }} &nbsp;|&nbsp;
        <strong>Reservation Ref:</strong> {{ $reservation->reservation_code }} &nbsp;|&nbsp;
        <strong>Date:</strong> {{ ($reservation->agreement_signed_at ?? $reservation->reservation_date ?? now())->format('d F Y') }}
    </p>

    <div class="box">
        <strong>THIS AGREEMENT OF SALE</strong> is made and entered into at Kegalle on this {{ ($reservation->agreement_signed_at ?? now())->format('jS') }} day of {{ ($reservation->agreement_signed_at ?? now())->format('F, Y') }}
        BETWEEN <strong>WIN WIN SOLUTIONS COM (PVT) LTD</strong> (hereinafter called the <strong>"VENDOR"</strong>) of the ONE PART
        AND <strong>{{ $customer?->full_name ?? $reservation->customer_name }}</strong> bearing NIC / Passport No. <strong>{{ $customer?->nic_or_passport ?? $reservation->customer_nic }}</strong>
        residing at {{ $customer?->permanent_address ?? ($reservation->customer_address ?: 'Sri Lanka') }} (hereinafter called the <strong>"PURCHASER"</strong>) of the OTHER PART.
    </div>

    <table class="info-table">
        <tr>
            <th>Project Name</th>
            <td>{{ $project?->name ?? 'N/A' }} ({{ $project?->code ?? 'N/A' }})</td>
            <th>Survey Plan &amp; Lot</th>
            <td>Plan No: {{ $project?->plan_number ?? 'Per Block-Out' }} &mdash; <strong>{{ $lot?->lot_number ?? 'Assigned Lot' }}</strong></td>
        </tr>
        <tr>
            <th>Lot Extent</th>
            <td>{{ number_format((float) $reservation->land_extent, 2) }} Perches</td>
            <th>Price Per Perch</th>
            <td>LKR {{ number_format((float) $reservation->perch_price, 2) }}</td>
        </tr>
        <tr>
            <th>Gross Consideration</th>
            <td>LKR {{ number_format((float) $reservation->gross_selling_price, 2) }}</td>
            <th>Approved Discount</th>
            <td>LKR {{ number_format((float) $reservation->discount_amount, 2) }} ({{ $reservation->discount_approval_status }})</td>
        </tr>
        <tr>
            <th>Net Selling Price</th>
            <td><strong>LKR {{ number_format((float) $reservation->net_selling_price, 2) }}</strong></td>
            <th>Purchase Mode</th>
            <td>{{ \App\Models\ProjectReservation::PURCHASE_MODES[$reservation->purchase_mode] ?? $reservation->purchase_mode }}</td>
        </tr>
        <tr>
            <th>Minimum Down Payment</th>
            <td>LKR {{ number_format((float) $reservation->minimum_down_payment, 2) }} ({{ number_format((float) $reservation->down_payment_pct, 1) }}%)</td>
            <th>Total Paid To Date</th>
            <td>LKR {{ number_format((float) ($reservation->current_payment ?: $reservation->down_payment_paid), 2) }}</td>
        </tr>
        @if($customer?->co_buyer_name)
        <tr>
            <th>Joint Buyer / Nominee</th>
            <td>{{ $customer->co_buyer_name }} ({{ $customer->co_buyer_relationship ?? 'Co-Buyer' }})</td>
            <th>Joint Buyer NIC / Tel</th>
            <td>{{ $customer->co_buyer_nic }} / {{ $customer->co_buyer_phone }}</td>
        </tr>
        @endif
    </table>

    <div class="clause">
        <strong>1. Consideration &amp; Payment Schedule:</strong> The Vendor hereby agrees to sell and the Purchaser agrees to purchase the subdivided allotment described above for the agreed Net Selling Price of LKR {{ number_format((float) $reservation->net_selling_price, 2) }}, inclusive of statutory local authority and VAT levies where applicable. The non-refundable earnest reservation deposit of LKR {{ number_format((float) $reservation->non_refundable_deposit, 2) }} shall stand forfeited in the event of voluntary cancellation or default by the Purchaser.
    </div>
    <div class="clause">
        <strong>2. Settlement &amp; Default Terms:</strong> The Purchaser shall remit the minimum down payment on or before {{ $reservation->down_payment_due_date?->format('d F Y') ?? 'contract execution' }} and settle the balance purchase price strictly in accordance with the agreed {{ \App\Models\ProjectReservation::PURCHASE_MODES[$reservation->purchase_mode] ?? $reservation->purchase_mode }} schedule on or before {{ $reservation->full_payment_due_date?->format('d F Y') ?? 'final maturity' }}. Overdue Easy Payment rentals shall attract late delay interest at the prevailing company rate.
    </div>
    <div class="clause">
        <strong>3. Title &amp; Deed Execution:</strong> Upon receipt of 100% of the Net Selling Price together with accrued charges and legal/stamp duty fees payable by the Purchaser, the Vendor shall execute a clear Deed of Transfer through the Vendor's Notary Public conveying valid freehold title.
    </div>

    <table class="signatures">
        <tr>
            <td class="sig-cell">
                <div class="sig-line">
                    For WIN WIN SOLUTIONS COM (PVT) LTD (Vendor)<br>
                    Authorized Director / Branch Manager
                </div>
            </td>
            <td style="width: 8%;"></td>
            <td class="sig-cell">
                <div class="sig-line">
                    {{ $customer?->full_name ?? $reservation->customer_name }} (Purchaser)<br>
                    NIC: {{ $customer?->nic_or_passport ?? $reservation->customer_nic }}
                </div>
            </td>
        </tr>
        <tr>
            <td class="sig-cell">
                <div class="sig-line">Witness 1 (Sales Officer: {{ $reservation->salesOfficer?->name ?? '________________' }})</div>
            </td>
            <td></td>
            <td class="sig-cell">
                <div class="sig-line">Witness 2 (Name &amp; NIC): ________________________</div>
            </td>
        </tr>
    </table>
</body>
</html>
