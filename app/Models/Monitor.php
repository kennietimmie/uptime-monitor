<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('monitors')]
class Monitor extends Model
{
    protected $fillable = [
        'url',
        'check_interval',
        'threshold',
        'consecutive_failures',
        'status',
        'uptime_percentage',
        'last_checked_at',
    ];

    protected $casts = [
        'last_checked_at' => 'datetime',
        'uptime_percentage' => 'decimal:2',
    ];

    protected $attributes = [
        'check_interval' => 5,
        'threshold' => 3,
        'consecutive_failures' => 0,
        'status' => 'pending',
    ];

    public function checks()
    {
        return $this->hasMany(MonitorCheck::class);
    }
}
