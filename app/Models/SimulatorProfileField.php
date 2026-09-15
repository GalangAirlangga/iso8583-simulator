<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SimulatorProfileField extends Model
{
    protected $fillable = ['profile_id', 'bit', 'value', 'enabled'];

    protected $casts = [
        'enabled' => 'boolean',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(SimulatorProfile::class, 'profile_id');
    }
}