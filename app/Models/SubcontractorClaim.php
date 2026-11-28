<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class SubcontractorClaim extends Model
{
    use HasFactory, LogsActivity;

    public const STATUSES = [
        'Submitted' => 'Submitted',
        'Certified' => 'Certified by Engineer',
        'Paid' => 'Paid',
        'Rejected' => 'Rejected',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'claim_date' => 'date',
            'claimed_amount' => 'decimal:2',
            'certified_amount' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (SubcontractorClaim $claim): void {
            if (empty($claim->claim_no)) {
                $seq = (int) self::count() + 1;
                do {
                    $candidate = sprintf('SUB-%05d', $seq);
                    $seq++;
                } while (self::where('claim_no', $candidate)->exists());
                $claim->claim_no = $candidate;
            }
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll()->logOnlyDirty()->dontSubmitEmptyLogs();
    }

    public function serviceContract(): BelongsTo
    {
        return $this->belongsTo(ServiceContract::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function certifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'certified_by_id');
    }

    public function expenseVoucher(): BelongsTo
    {
        return $this->belongsTo(ExpenseVoucher::class);
    }
}
