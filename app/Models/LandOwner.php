<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LandOwner extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function projectLandOwners(): HasMany
    {
        return $this->hasMany(ProjectLandOwner::class, 'land_owner_id');
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_land_owners')
            ->withPivot('ownership_share_pct')
            ->withTimestamps();
    }
}
