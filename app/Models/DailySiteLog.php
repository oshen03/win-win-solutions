<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailySiteLog extends Model
{
    use HasFactory;

    public const WEATHERS = [
        'Clear' => 'Clear / Sunny',
        'Overcast' => 'Overcast / Cloudy',
        'Rainy' => 'Rainy (Partial Delay)',
        'Heavy_Rain' => 'Heavy Rain (Work Halted)',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'log_date' => 'date',
            'skilled_labour_count' => 'integer',
            'unskilled_labour_count' => 'integer',
            'reported_progress_pct' => 'decimal:2',
            'photo_paths' => 'array',
        ];
    }

    public function serviceContract(): BelongsTo
    {
        return $this->belongsTo(ServiceContract::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function loggedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by_id');
    }
}
