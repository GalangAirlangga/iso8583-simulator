<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SimulatorLog extends Model
{
    protected $fillable = [
        'profile_id', 'client_addr', 'mti',
        'request_raw', 'request_parsed',
        'response_raw', 'response_parsed',
        'status', 'error',
    ];

    protected $casts = [
        'request_parsed' => 'array',
        'response_parsed' => 'array',
    ];
}