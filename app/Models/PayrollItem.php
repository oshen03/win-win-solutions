<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PayrollItem extends Model
{
    use HasFactory, LogsActivity;

    public const PAYMENT_STATUSES = [
        'Pending' => 'Pending',
        'Paid' => 'Paid',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'basic_salary' => 'decimal:2',
            'fixed_allowances' => 'decimal:2',
            'commission_bonus' => 'decimal:2',
            'overtime_amount' => 'decimal:2',
            'gross_earnings' => 'decimal:2',
            'no_pay_days' => 'decimal:1',
            'no_pay_deduction' => 'decimal:2',
            'salary_advance_deduction' => 'decimal:2',
            'other_deductions' => 'decimal:2',
            'employee_epf_amount' => 'decimal:2',
            'employer_epf_amount' => 'decimal:2',
            'employer_etf_amount' => 'decimal:2',
            'net_salary' => 'decimal:2',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll()->logOnlyDirty()->dontSubmitEmptyLogs();
    }

    public function payrollRun(): BelongsTo
    {
        return $this->belongsTo(PayrollRun::class);
    }

    public function staffProfile(): BelongsTo
    {
        return $this->belongsTo(StaffProfile::class);
    }
}
