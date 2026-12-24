<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Monthly Payslip - {{ $staff?->employee_code }} ({{ $run?->payroll_month }})</title>
    <style>
        @page { margin: 28px 34px; }
        body { font-family: Helvetica, Arial, sans-serif; color: #1f2937; font-size: 10.5px; line-height: 1.45; }
        .header { border-bottom: 3px solid #b71c1c; padding-bottom: 10px; margin-bottom: 14px; }
        .brand { font-size: 19px; font-weight: bold; color: #b71c1c; text-transform: uppercase; }
        .sub { font-size: 8.5px; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; }
        th { background: #f3f4f6; font-size: 9px; text-transform: uppercase; color: #374151; }
        .num { text-align: right; }
        .net-row { background: #111827; color: #ffffff; font-weight: bold; font-size: 12px; }
    </style>
</head>
<body>
    @include('pdf.partials.letterhead', [
        'subtitle' => 'Official Monthly Salary & Statutory EPF/ETF Payslip',
        'rightContent' => '<div style="font-size: 12px; font-weight: bold; color: #111827;">PAYSLIP: ' . e($run?->payroll_month) . '</div>'
            . '<div><strong>Run Code:</strong> ' . e($run?->run_code) . '</div>'
            . '<div><strong>Status:</strong> ' . e($item->payment_status) . '</div>',
    ])

    <table>
        <tr>
            <th>Employee Name</th>
            <td><strong>{{ $staff?->full_name }}</strong> ({{ $staff?->employee_code }})</td>
            <th>NIC Number</th>
            <td>{{ $staff?->nic_number }}</td>
        </tr>
        <tr>
            <th>Department &amp; Role</th>
            <td>{{ $staff?->designation }} ({{ $staff?->department }})</td>
            <th>Branch</th>
            <td>{{ $staff?->branch?->name ?? 'Head Office' }}</td>
        </tr>
        <tr>
            <th>EPF Number</th>
            <td>{{ $staff?->epf_number ?: 'N/A' }}</td>
            <th>ETF Number</th>
            <td>{{ $staff?->etf_number ?: 'N/A' }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Earnings</th>
                <th class="num">Amount (LKR)</th>
                <th>Deductions</th>
                <th class="num">Amount (LKR)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Basic Salary</td>
                <td class="num">{{ number_format((float) $item->basic_salary, 2) }}</td>
                <td>Employee EPF (8%)</td>
                <td class="num">{{ number_format((float) $item->employee_epf_amount, 2) }}</td>
            </tr>
            <tr>
                <td>Fixed Allowances (Fuel / Travel / Phone / Other)</td>
                <td class="num">{{ number_format((float) $item->fixed_allowances, 2) }}</td>
                <td>No-Pay Deduction ({{ $item->no_pay_days }} days)</td>
                <td class="num">{{ number_format((float) $item->no_pay_deduction, 2) }}</td>
            </tr>
            <tr>
                <td>Commission Bonus &amp; Incentives</td>
                <td class="num">{{ number_format((float) $item->commission_bonus, 2) }}</td>
                <td>Salary Advance Recovery</td>
                <td class="num">{{ number_format((float) $item->salary_advance_deduction, 2) }}</td>
            </tr>
            <tr>
                <td>Overtime &amp; Extras</td>
                <td class="num">{{ number_format((float) $item->overtime_amount, 2) }}</td>
                <td>Other Deductions</td>
                <td class="num">{{ number_format((float) $item->other_deductions, 2) }}</td>
            </tr>
            <tr style="font-weight: bold; background: #f9fafb;">
                <td>Gross Earnings</td>
                <td class="num">{{ number_format((float) $item->gross_earnings, 2) }}</td>
                <td>Total Deductions</td>
                <td class="num">{{ number_format((float) $item->employee_epf_amount + (float) $item->no_pay_deduction + (float) $item->salary_advance_deduction + (float) $item->other_deductions, 2) }}</td>
            </tr>
            <tr class="net-row">
                <td colspan="3">NET SALARY PAYABLE (TAKE-HOME)</td>
                <td class="num">LKR {{ number_format((float) $item->net_salary, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div style="margin-bottom: 10px;"><strong>Net Pay in Words:</strong> {{ $netInWords }}</div>

    <table>
        <tr>
            <th>Employer EPF (12%) Contribution</th>
            <td class="num">LKR {{ number_format((float) $item->employer_epf_amount, 2) }}</td>
            <th>Employer ETF (3%) Contribution</th>
            <td class="num">LKR {{ number_format((float) $item->employer_etf_amount, 2) }}</td>
        </tr>
        <tr>
            <th>Remittance Bank &amp; Branch</th>
            <td>{{ $staff?->bank_name ?: 'Cash / Cheque' }} {{ $staff?->bank_branch ? '(' . $staff->bank_branch . ')' : '' }}</td>
            <th>Account No</th>
            <td>{{ $staff?->bank_account_no ?: 'N/A' }}</td>
        </tr>
    </table>
</body>
</html>
