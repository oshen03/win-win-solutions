<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class CustomerLetter extends Model
{
    use HasFactory;

    public const LETTER_TYPES = [
        'Advance_1st' => 'Advance 1st Letter',
        'EP_1st' => 'EP 1st Letter',
        'Fence_Letter' => 'Fence Letter',
        '1st_Reminder' => '1st Reminder Letter',
        '2nd_Reminder' => '2nd Reminder Letter',
        'Notice_Of_Termination' => 'Notice of Termination (NOT)',
        'Termination_Letter' => 'Termination Letter',
        'Resale_Letter' => 'Resale Letter',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'generated_at' => 'datetime',
            'printed_at' => 'datetime',
            'content_payload' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (CustomerLetter $letter): void {
            if (empty($letter->reference_no)) {
                $letter->reference_no = self::generateReferenceNo($letter->letter_type);
            }
            if (empty($letter->generated_at)) {
                $letter->generated_at = now();
            }
        });

        static::saving(function (CustomerLetter $letter): void {
            if (empty($letter->customer_id) && $letter->reservation_id) {
                $letter->customer_id = ProjectReservation::query()
                    ->whereKey($letter->reservation_id)
                    ->value('customer_id');
            }
        });
    }

    public static function generateReferenceNo(?string $letterType = null): string
    {
        $prefix = match ($letterType) {
            'Advance_1st' => 'ADV',
            'EP_1st' => 'EP1',
            'Fence_Letter' => 'FNC',
            '1st_Reminder' => 'RM1',
            '2nd_Reminder' => 'RM2',
            'Notice_Of_Termination' => 'NOT',
            'Termination_Letter' => 'TRM',
            'Resale_Letter' => 'RSL',
            default => 'LTR',
        };

        $seq = (self::max('id') ?? 0) + 1;

        return sprintf('WW/%s/%s/%04d-%s', $prefix, now()->format('Y'), $seq, strtoupper(Str::random(3)));
    }

    public function getLetterTypeLabelAttribute(): string
    {
        return self::LETTER_TYPES[$this->letter_type] ?? (string) $this->letter_type;
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(ProjectReservation::class, 'reservation_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by_id');
    }
}
