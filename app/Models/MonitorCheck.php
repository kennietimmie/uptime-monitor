<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('monitor_checks')]
class MonitorCheck extends Model
{
    protected $fillable = [
        'monitor_id',
        'status_code',
        'response_time_ms',
        'is_up',
        'checked_at',
    ];

    protected $casts = [
        'checked_at' => 'datetime',
    ];

    protected $attributes = [
        'status_code' => 0,
        'response_time_ms' => null,
        'is_up' => false,
    ];

    public function monitor()
    {
        return $this->belongsTo(Monitor::class);
    }
}
