<?php

namespace App\Models;

use App\Services\SystemSettingsService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ExpenseVoucher extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    public const PAYMENT_METHODS = [
        'Cash' => 'Cash',
        'Bank_Transfer' => 'Bank Transfer',
        'Cheque' => 'Cheque',
        'Petty_Cash' => 'Petty Cash',
    ];

    public const MARKETING_CHANNELS = [
        'Facebook' => 'Facebook / Meta Ads',
        'TikTok' => 'TikTok Ads',
        'ikman_lk' => 'ikman.lk',
        'Banners' => 'Banners',
        'Hoardings' => 'Hoardings / Billboards',
        'Hand_Bills' => 'Hand Bills / Leaflets',
        'Press' => 'Newspaper / Press',
        'Radio_TV' => 'Radio / TV',
        'Google_Ads' => 'Google Ads',
        'Other' => 'Other Channel',
    ];

    public const STATUSES = [
        'Draft' => 'Draft',
        'Pending_Approval' => 'Pending Approval',
        'Approved' => 'Approved',
        'Paid' => 'Paid',
        'Rejected' => 'Rejected',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'expense_date' => 'date',
            'amount' => 'decimal:2',
            'approved_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ExpenseVoucher $voucher): void {
            if (empty($voucher->voucher_no)) {
                $voucher->voucher_no = self::generateNextNo();
            }
            if (empty($voucher->expense_date)) {
                $voucher->expense_date = now()->toDateString();
            }
        });
    }

    public static function generateNextNo(): string
    {
        $prefix = (string) app(SystemSettingsService::class)->get('prefix_voucher', 'EXP-');
        $seq = (int) self::withTrashed()->count() + 1;

        do {
            $candidate = sprintf('%s%05d', $prefix, $seq);
            $seq++;
        } while (self::withTrashed()->where('voucher_no', $candidate)->exists());

        return $candidate;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function serviceContract(): BelongsTo
    {
        return $this->belongsTo(ServiceContract::class);
    }

    public function costCategory(): BelongsTo
    {
        return $this->belongsTo(ProjectCostCategory::class, 'cost_category_id');
    }

    public function costItem(): BelongsTo
    {
        return $this->belongsTo(ProjectCostItem::class, 'cost_item_id');
    }

    public function brokerageProperty(): BelongsTo
    {
        return $this->belongsTo(BrokerageProperty::class, 'brokerage_property_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_id');
    }

    public function paidBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by_id');
    }
}
