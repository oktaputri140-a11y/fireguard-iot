<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SensorLog extends Model
{
    protected $fillable = [
        'status',
        'mq2_value',
        'flame_value',
        'detected_at',
    ];

    protected $casts = [
        'detected_at' => 'datetime',
    ];
}
