<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class BrokerageProperty extends Model implements HasMedia
{
    use HasFactory, LogsActivity, SoftDeletes, InteractsWithMedia;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'survey_date' => 'date',
            'features' => 'array',
            'is_featured' => 'boolean',
            'extent_acres' => 'decimal:4',
            'extent_roods' => 'decimal:4',
            'extent_perches' => 'decimal:4',
            'total_extent_perches' => 'decimal:4',
            'asking_price' => 'decimal:2',
            'price_per_perch' => 'decimal:2',
            'expected_net_price' => 'decimal:2',
            'agreed_commission_pct' => 'decimal:2',
            'agreed_commission_fixed' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title) . '-' . Str::random(5);
            }
        });
    }

    public function assignedAgent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_agent_id');
    }

    public function leads(): HasMany
    {
        return $this->hasMany(BrokerageLead::class, 'property_id');
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(BrokerageInspection::class, 'property_id');
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(BrokerageCommission::class, 'property_id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('property_photos');
        $this->addMediaCollection('deeds');
        $this->addMediaCollection('survey_plans');
        $this->addMediaCollection('drone_footage');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
