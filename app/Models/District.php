<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class District extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function localAuthorities(): HasMany
    {
        return $this->hasMany(LocalAuthority::class);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }
}
