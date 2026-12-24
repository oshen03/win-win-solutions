<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class PrivacyConsent extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'privacy_acknowledged' => 'boolean',
            'marketing_consent' => 'boolean',
            'consented_at' => 'datetime',
            'withdrawn_at' => 'datetime',
        ];
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function isMarketingActive(): bool
    {
        return $this->marketing_consent && $this->withdrawn_at === null;
    }

    public function markMarketingWithdrawn(): bool
    {
        if (! $this->marketing_consent || $this->withdrawn_at !== null) {
            return false;
        }

        return $this->forceFill([
            'withdrawn_at' => now(),
        ])->save();
    }
}
