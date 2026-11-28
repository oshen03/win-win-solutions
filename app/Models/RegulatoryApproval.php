<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class RegulatoryApproval extends Model
{
    use HasFactory, LogsActivity;

    public const APPROVAL_TYPES = [
        'Survey_Plan_Approval' => 'Survey Plan Approval',
        'UDA_Development_Permit' => 'UDA Development Permit',
        'Pradeshiya_Sabha_Approval' => 'Pradeshiya Sabha / UC Approval',
        'Street_Line_Certificate' => 'Street Line Certificate',
        'Non_Vesting_Certificate' => 'Non-Vesting Certificate',
        'CEB_Electricity_Extension' => 'CEB Electricity Extension',
        'NWSDB_Water_Main' => 'NWSDB Water Main Connection',
        'CEA_Environmental_Clearance' => 'CEA Environmental Clearance',
        'Demolition_Permit' => 'Demolition Permit',
        'Other' => 'Other Regulatory Permit',
    ];

    public const STATUSES = [
        'Not_Started' => 'Not Started',
        'Submitted' => 'Submitted to Authority',
        'Query_Raised' => 'Query Raised / Resubmission',
        'Approved' => 'Approved / Cleared',
        'Rejected' => 'Rejected',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'submitted_date' => 'date',
            'expected_clearance_date' => 'date',
            'cleared_date' => 'date',
            'expiry_date' => 'date',
            'fee_paid' => 'decimal:2',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll()->logOnlyDirty()->dontSubmitEmptyLogs();
    }

    public function approvable(): MorphTo
    {
        return $this->morphTo();
    }

    public function localAuthority(): BelongsTo
    {
        return $this->belongsTo(LocalAuthority::class);
    }

    public function assignedOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_officer_id');
    }
}
