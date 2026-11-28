<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class SolarInstallation extends Model
{
    use HasFactory, LogsActivity;

    public const SCHEMES = [
        'Net_Metering' => 'Net Metering',
        'Net_Accounting' => 'Net Accounting',
        'Net_Plus' => 'Net Plus',
        'Off_Grid' => 'Off Grid / Hybrid',
    ];

    public const PROVIDERS = [
        'CEB' => 'Ceylon Electricity Board (CEB)',
        'LECO' => 'Lanka Electricity Company (LECO)',
    ];

    public const STATUSES = [
        'Clearance_Pending' => 'Utility Clearance Pending',
        'Clearance_Approved' => 'Utility Clearance Approved',
        'Installing' => 'On-Site Installation',
        'Inspection_Pending' => 'CEB/LECO Inspection Pending',
        'Grid_Synchronized' => 'Grid Synchronized (Live)',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'capacity_kw' => 'decimal:2',
            'panel_serial_numbers_json' => 'array',
            'warranty_expiry_date' => 'date',
            'clearance_applied_date' => 'date',
            'clearance_approved_date' => 'date',
            'installation_date' => 'date',
            'grid_sync_date' => 'date',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll()->logOnlyDirty()->dontSubmitEmptyLogs();
    }

    public function serviceContract(): BelongsTo
    {
        return $this->belongsTo(ServiceContract::class);
    }
}
