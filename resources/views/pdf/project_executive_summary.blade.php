<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $project->name }} - Executive Feasibility Summary</title>
    <style>
        @page {
            margin: 28px 36px 36px 36px;
            footer: page-footer;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1a1a1a;
            font-size: 11px;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #b71c1c;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .header table {
            width: 100%;
        }
        .company-name {
            font-size: 20px;
            font-weight: bold;
            color: #b71c1c;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .company-sub {
            font-size: 9px;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 2px;
        }
        .report-title {
            text-align: right;
            font-size: 14px;
            font-weight: bold;
            color: #222;
        }
        .report-subtitle {
            text-align: right;
            font-size: 9px;
            color: #666;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-approved {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }
        .badge-draft {
            background-color: #fff3e0;
            color: #e65100;
            border: 1px solid #ffcc80;
        }
        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #b71c1c;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 4px;
            margin-top: 14px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        table.data-table th {
            background-color: #f5f5f5;
            color: #333;
            font-weight: bold;
            padding: 5px 8px;
            text-align: left;
            border: 1px solid #ddd;
            font-size: 10px;
        }
        table.data-table td {
            padding: 4px 8px;
            border: 1px solid #e0e0e0;
            font-size: 10px;
        }
        table.data-table tr.total-row td {
            font-weight: bold;
            background-color: #fbe9e7;
            border-top: 1px solid #b71c1c;
            color: #b71c1c;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .metric-card {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 8px;
            background-color: #fafafa;
            text-align: center;
        }
        .metric-value {
            font-size: 14px;
            font-weight: bold;
            color: #b71c1c;
        }
        .metric-label {
            font-size: 9px;
            color: #666;
            text-transform: uppercase;
        }
        .signatures-table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }
        .signatures-table td {
            width: 25%;
            vertical-align: top;
            text-align: center;
            padding: 8px;
        }
        .sign-line {
            border-top: 1px dashed #777;
            margin-top: 35px;
            padding-top: 4px;
            font-weight: bold;
            font-size: 10px;
        }
        .sign-meta {
            font-size: 8px;
            color: #666;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 20px;
            font-size: 8px;
            color: #888;
            border-top: 1px solid #eee;
            padding-top: 4px;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <table>
            <tr>
                <td style="width: 60%;">
                    <div class="company-name">WIN WIN SOLUTIONS</div>
                    <div class="company-sub">Land Development & Real Estate Financial Feasibility ERP</div>
                    <div style="font-size: 9px; color: #666; margin-top: 3px;">
                        Head Office: No 53, Anagarika Dharmapala Mw, Kandy | Tel: 081 5655564 | https://winwinsolutions.lk/
                    </div>
                </td>
                <td style="width: 40%;" class="text-right">
                    <div class="report-title">EXECUTIVE FEASIBILITY SUMMARY</div>
                    <div class="report-subtitle">Generated: {{ now()->format('d M Y, h:i A') }}</div>
                    <div style="margin-top: 4px;">
                        <span class="badge {{ $project->status === 'Approved' ? 'badge-approved' : 'badge-draft' }}">
                            {{ $project->status }} ({{ $project->approval_stage }})
                        </span>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Project Overview -->
    <div class="section-title">1. Project Profile & Land Ownership</div>
    <table class="data-table">
        <tr>
            <th style="width: 20%;">Project Code</th>
            <td style="width: 30%;"><strong>{{ $project->code }}</strong></td>
            <th style="width: 20%;">Project Name</th>
            <td style="width: 30%;"><strong>{{ $project->name }}</strong></td>
        </tr>
        <tr>
            <th>Location / Branch</th>
            <td>{{ $project->location }} ({{ $project->branch }})</td>
            <th>Date of Purchase</th>
            <td>{{ $project->date_of_purchase ? $project->date_of_purchase->format('d M Y') : 'N/A' }}</td>
        </tr>
        <tr>
            <th>Landowner</th>
            <td>{{ $project->landowner_name }} ({{ $project->landowner_phone }})</td>
            <th>Introducer</th>
            <td>{{ $project->introducer_name }} (Commission: Rs. {{ number_format((float) $project->introducer_commission, 2) }})</td>
        </tr>
        <tr>
            <th>Total Land Extent</th>
            <td><strong>{{ $project->acs }} Acs, {{ $project->rds }} Rds, {{ $project->pcs }} Pcs ({{ number_format((float) $project->total_perches, 2) }} Pcs)</strong></td>
            <th>Saleable Extent</th>
            <td><strong style="color: #b71c1c;">{{ number_format((float) $project->saleable_perches, 2) }} Pcs</strong> (Reservations: {{ number_format((float) $project->total_reservations_perches, 2) }} Pcs)</td>
        </tr>
    </table>

    <!-- Financial Performance Highlights -->
    <div class="section-title">2. Key Financial Feasibility Metrics</div>
    <table style="width: 100%; border-collapse: separate; border-spacing: 6px; margin-bottom: 12px;">
        <tr>
            <td class="metric-card" style="width: 25%;">
                <div class="metric-value">Rs. {{ number_format((float) $project->total_estimated_cost, 0) }}</div>
                <div class="metric-label">Total Estimated Cost</div>
                <div style="font-size: 8px; color: #555; margin-top: 2px;">Cost/Pc: Rs. {{ number_format((float) $project->cost_per_perch, 2) }}</div>
            </td>
            <td class="metric-card" style="width: 25%;">
                <div class="metric-value" style="color: #1565c0;">Rs. {{ number_format((float) $project->total_projected_sales, 0) }}</div>
                <div class="metric-label">Projected Sales Value</div>
                <div style="font-size: 8px; color: #555; margin-top: 2px;">Avg Price/Pc: Rs. {{ number_format((float) $project->avg_selling_price_per_perch, 2) }}</div>
            </td>
            <td class="metric-card" style="width: 25%;">
                <div class="metric-value" style="color: #2e7d32;">Rs. {{ number_format((float) $project->projected_profit, 0) }}</div>
                <div class="metric-label">Projected Net Profit</div>
                <div style="font-size: 8px; color: #555; margin-top: 2px;">Profit/Pc: Rs. {{ number_format((float) $project->avg_profit_per_perch, 2) }}</div>
            </td>
            <td class="metric-card" style="width: 25%;">
                <div class="metric-value" style="color: #e65100;">{{ number_format((float) $project->roi_on_cost, 2) }}%</div>
                <div class="metric-label">Overall ROI on Cost</div>
                <div style="font-size: 8px; color: #555; margin-top: 2px;">Monthly ROI: {{ number_format((float) $project->monthly_roi_on_cost, 2) }}%</div>
            </td>
        </tr>
    </table>

    <!-- Cost Breakdown -->
    <div class="section-title">3. Project Cost Breakdown (BOQ Summary)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 45%;">Cost Category & Description</th>
                <th style="width: 20%;" class="text-right">Budgeted Amount (Rs.)</th>
                <th style="width: 20%;" class="text-right">Cumulative Cost (Rs.)</th>
                <th style="width: 15%;" class="text-right">Cost/Pc (Rs.)</th>
            </tr>
        </thead>
        <tbody>
            @php
                $grouped = $project->costItems->groupBy(fn($i) => $i->category?->name ?? 'General');
            @endphp
            @foreach($grouped as $categoryName => $items)
                <tr style="background-color: #fafafa;">
                    <td colspan="4" style="font-weight: bold; color: #333; font-size: 10px;">{{ $categoryName }}</td>
                </tr>
                @foreach($items as $item)
                    <tr>
                        <td style="padding-left: 16px;">{{ $item->item_name }}</td>
                        <td class="text-right">{{ number_format((float) $item->budgeted_amount, 2) }}</td>
                        <td class="text-right">{{ number_format((float) $item->cumulative_cache, 2) }}</td>
                        <td class="text-right">{{ number_format((float) $item->cost_per_perch_cache, 2) }}</td>
                    </tr>
                @endforeach
            @endforeach
            <tr class="total-row">
                <td>TOTAL ESTIMATED PROJECT COST</td>
                <td class="text-right">Rs. {{ number_format((float) $project->total_estimated_cost, 2) }}</td>
                <td class="text-right">Rs. {{ number_format((float) $project->total_estimated_cost, 2) }}</td>
                <td class="text-right">Rs. {{ number_format((float) $project->cost_per_perch, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Easy Payment (EP) 5-Year Capital & Interest Distribution -->
    @if($project->feasibility)
    <div class="section-title">4. Easy Payment (EP) Financing Projection (5-Year Tenure)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Financing Item</th>
                <th class="text-right">Year 1 (Rs.)</th>
                <th class="text-right">Year 2 (Rs.)</th>
                <th class="text-right">Year 3 (Rs.)</th>
                <th class="text-right">Year 4 (Rs.)</th>
                <th class="text-right">Year 5 (Rs.)</th>
                <th class="text-right">Total (Rs.)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Down Payment (30%)</strong></td>
                <td class="text-right">{{ number_format((float) $project->feasibility->ep_down_payment_amount, 2) }}</td>
                <td class="text-right">-</td>
                <td class="text-right">-</td>
                <td class="text-right">-</td>
                <td class="text-right">-</td>
                <td class="text-right">{{ number_format((float) $project->feasibility->ep_down_payment_amount, 2) }}</td>
            </tr>
            <tr>
                <td><strong>Capital Recovery (Principal)</strong></td>
                <td class="text-right">{{ number_format((float) $project->feasibility->year_1_ep_principal, 2) }}</td>
                <td class="text-right">{{ number_format((float) $project->feasibility->year_2_ep_principal, 2) }}</td>
                <td class="text-right">{{ number_format((float) $project->feasibility->year_3_ep_principal, 2) }}</td>
                <td class="text-right">{{ number_format((float) $project->feasibility->year_4_ep_principal, 2) }}</td>
                <td class="text-right">{{ number_format((float) $project->feasibility->year_5_ep_principal, 2) }}</td>
                <td class="text-right">{{ number_format((float) $project->feasibility->ep_investment_principal, 2) }}</td>
            </tr>
            <tr>
                <td><strong>Financing Income (EP Interest)</strong></td>
                <td class="text-right">{{ number_format((float) $project->feasibility->year_1_ep_interest, 2) }}</td>
                <td class="text-right">{{ number_format((float) $project->feasibility->year_2_ep_interest, 2) }}</td>
                <td class="text-right">{{ number_format((float) $project->feasibility->year_3_ep_interest, 2) }}</td>
                <td class="text-right">{{ number_format((float) $project->feasibility->year_4_ep_interest, 2) }}</td>
                <td class="text-right">{{ number_format((float) $project->feasibility->year_5_ep_interest, 2) }}</td>
                <td class="text-right">{{ number_format((float) $project->feasibility->total_ep_interest, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td>TOTAL ANNUAL INFLOW</td>
                <td class="text-right">{{ number_format((float) ($project->feasibility->ep_down_payment_amount + $project->feasibility->year_1_ep_principal + $project->feasibility->year_1_ep_interest), 2) }}</td>
                <td class="text-right">{{ number_format((float) ($project->feasibility->year_2_ep_principal + $project->feasibility->year_2_ep_interest), 2) }}</td>
                <td class="text-right">{{ number_format((float) ($project->feasibility->year_3_ep_principal + $project->feasibility->year_3_ep_interest), 2) }}</td>
                <td class="text-right">{{ number_format((float) ($project->feasibility->year_4_ep_principal + $project->feasibility->year_4_ep_interest), 2) }}</td>
                <td class="text-right">{{ number_format((float) ($project->feasibility->year_5_ep_principal + $project->feasibility->year_5_ep_interest), 2) }}</td>
                <td class="text-right">{{ number_format((float) ($project->feasibility->ep_down_payment_amount + $project->feasibility->total_ep_rentals), 2) }}</td>
            </tr>
        </tbody>
    </table>
    @endif

    <!-- Signatures Workflow Approval -->
    <div class="section-title">5. Multi-Tier Authorization & Sign-Off Workflow</div>
    <table class="signatures-table">
        <tr>
            <td>
                <div class="sign-line">Assistant Manager</div>
                <div class="sign-meta">
                    {{ $project->assistantManager?->name ?? 'Verified & Checked' }}<br>
                    {{ $project->assistant_manager_approved_at ? $project->assistant_manager_approved_at->format('d/m/Y H:i') : 'Pending Sign-off' }}
                </div>
            </td>
            <td>
                <div class="sign-line">Manager Accounts</div>
                <div class="sign-meta">
                    {{ $project->accountsManager?->name ?? 'Accounts Audit' }}<br>
                    {{ $project->accounts_manager_approved_at ? $project->accounts_manager_approved_at->format('d/m/Y H:i') : 'Pending Sign-off' }}
                </div>
            </td>
            <td>
                <div class="sign-line">Branch Manager</div>
                <div class="sign-meta">
                    {{ $project->branchManager?->name ?? 'Branch Review' }}<br>
                    {{ $project->branch_manager_approved_at ? $project->branch_manager_approved_at->format('d/m/Y H:i') : 'Pending Sign-off' }}
                </div>
            </td>
            <td>
                <div class="sign-line">Director Approval</div>
                <div class="sign-meta">
                    {{ $project->director?->name ?? 'Board Authorization' }}<br>
                    {{ $project->director_approved_at ? $project->director_approved_at->format('d/m/Y H:i') : 'Pending Sign-off' }}
                </div>
            </td>
        </tr>
    </table>

    <div class="footer">
        Confidential Document &copy; {{ date('Y') }} Win Win Solutions (Pvt) Ltd. All rights reserved. Generated via Win Win ERP Portal.
    </div>

</body>
</html>
