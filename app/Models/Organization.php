<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    protected $fillable = [
        'name',
        'business_sector',
        'employee_count',
        'system_type',
        'exposure_level',
    ];
}