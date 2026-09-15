<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SimulatorProfile extends Model
{
    protected $fillable = [
        'name', 'mode', 'response_code', 'response_mti', 'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function fields(): HasMany
    {
        return $this->hasMany(SimulatorProfileField::class, 'profile_id');
    }
}