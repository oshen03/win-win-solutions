<?php

namespace App\Models;

use App\Services\SystemSettingsService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PayrollRun extends Model
{
    use HasFactory, LogsActivity;

    public const STATUSES = [
        'Draft' => 'Draft',
        'Reviewed' => 'Reviewed',
        'Approved' => 'Approved',
        'Paid' => 'Paid & Posted',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'total_gross_salary' => 'decimal:2',
            'total_employee_epf' => 'decimal:2',
            'total_employer_epf' => 'decimal:2',
            'total_employer_etf' => 'decimal:2',
            'total_net_salary' => 'decimal:2',
            'approved_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (PayrollRun $run): void {
            if (empty($run->run_code)) {
                $prefix = (string) app(SystemSettingsService::class)->get('prefix_payroll', 'PAY-');
                $month = $run->payroll_month ?: now()->format('Y-m');
                $candidate = $prefix . $month;
                $suffix = 1;
                while (self::where('run_code', $candidate)->exists()) {
                    $candidate = "{$prefix}{$month}-{$suffix}";
                    $suffix++;
                }
                $run->run_code = $candidate;
            }
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll()->logOnlyDirty()->dontSubmitEmptyLogs();
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function preparedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'prepared_by_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_id');
    }

    public function expenseVoucher(): BelongsTo
    {
        return $this->belongsTo(ExpenseVoucher::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PayrollItem::class);
    }
}
