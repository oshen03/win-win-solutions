<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class NotificationLog extends Model
{
    use HasFactory;

    public const CHANNELS = [
        'sms' => 'SMS Gateway',
        'email' => 'Email',
    ];

    public const STATUSES = [
        'Queued' => 'Queued',
        'Sent' => 'Sent',
        'Failed' => 'Failed',
        'Simulated' => 'Simulated (Log Driver)',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
        ];
    }

    public function notifiable(): MorphTo
    {
        return $this->morphTo();
    }
}
