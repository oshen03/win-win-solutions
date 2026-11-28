<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoqRateItem extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Surveying_Demolition' => 'Surveying & Demolition',
        'Civil_Construction' => 'Civil Construction',
        'Road_Drainage' => 'Road & Drainage',
        'Solar_Engineering' => 'Solar & Electrical Engineering',
        'Utility_Approvals' => 'Utility & Regulatory Approvals',
        'Digital_Services' => 'Digital & Growth Services',
    ];

    public const UNITS = [
        'Sq.ft' => 'Sq.ft',
        'Cube' => 'Cube',
        'Perch' => 'Perch',
        'Linear_Ft' => 'Linear Ft',
        'Lump_Sum' => 'Lump Sum',
        'kW' => 'kW',
        'Nos' => 'Nos',
        'Days' => 'Days',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'material_rate' => 'decimal:2',
            'labour_rate' => 'decimal:2',
            'default_unit_rate' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (BoqRateItem $item): void {
            if ((float) $item->default_unit_rate <= 0 && ((float) $item->material_rate > 0 || (float) $item->labour_rate > 0)) {
                $item->default_unit_rate = round((float) $item->material_rate + (float) $item->labour_rate, 2);
            }
        });
    }
}
