<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class MaterialRequisition extends Model
{
    use HasFactory, LogsActivity;

    public const STATUSES = [
        'Requested' => 'Requested',
        'Approved' => 'Approved',
        'Ordered' => 'PO Ordered',
        'Delivered_GRN' => 'Delivered (GRN Posted)',
        'Rejected' => 'Rejected',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'required_date' => 'date',
            'items_json' => 'array',
            'total_amount' => 'decimal:2',
            'grn_received_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (MaterialRequisition $req): void {
            if (empty($req->requisition_no)) {
                $seq = (int) self::count() + 1;
                do {
                    $candidate = sprintf('MRQ-%05d', $seq);
                    $seq++;
                } while (self::where('requisition_no', $candidate)->exists());
                $req->requisition_no = $candidate;
            }
        });

        static::saving(function (MaterialRequisition $req): void {
            if (is_array($req->items_json) && ! empty($req->items_json)) {
                $total = 0.0;
                $normalized = [];
                foreach ($req->items_json as $row) {
                    $qty = (float) ($row['qty'] ?? 0);
                    $rate = (float) ($row['estimated_unit_cost'] ?? 0);
                    $lineTotal = round($qty * $rate, 2);
                    $row['line_total'] = $lineTotal;
                    $normalized[] = $row;
                    $total += $lineTotal;
                }
                $req->items_json = $normalized;
                $req->total_amount = round($total, 2);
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

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_id');
    }

    public function expenseVoucher(): BelongsTo
    {
        return $this->belongsTo(ExpenseVoucher::class);
    }
}
