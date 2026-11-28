<?php

namespace App\Models;

use App\Services\SystemSettingsService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ContractMilestone extends Model
{
    use HasFactory, LogsActivity;

    public const STATUSES = [
        'Pending' => 'Pending',
        'Invoiced' => 'Invoiced',
        'Partially_Paid' => 'Partially Paid',
        'Paid' => 'Paid',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'weight_pct' => 'decimal:2',
            'gross_amount' => 'decimal:2',
            'retention_deducted' => 'decimal:2',
            'net_payable' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'due_date' => 'date',
            'invoiced_at' => 'datetime',
            'sort_order' => 'integer',
        ];
    }

    public static function generateNextInvoiceNo(): string
    {
        $prefix = (string) app(SystemSettingsService::class)->get('prefix_invoice', 'INV-');
        $seq = (int) self::whereNotNull('invoice_no')->count() + 1;

        do {
            $candidate = sprintf('%s%05d', $prefix, $seq);
            $seq++;
        } while (self::where('invoice_no', $candidate)->exists());

        return $candidate;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll()->logOnlyDirty()->dontSubmitEmptyLogs();
    }

    public function serviceContract(): BelongsTo
    {
        return $this->belongsTo(ServiceContract::class);
    }

    public function paymentReceipts(): HasMany
    {
        return $this->hasMany(PaymentReceipt::class, 'contract_milestone_id');
    }
}
