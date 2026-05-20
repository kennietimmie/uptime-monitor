<?php

namespace App\Services;

use App\Models\Monitor;
use App\Models\MonitorCheck;
use Illuminate\Support\Facades\Http;

class MonitorChecksService
{
    public function check(Monitor $monitor): void
    {
        try {
            $started_at = microtime(true);
            $response = Http::timeout(10)->get($monitor->url);
            $responded_at = (int) ((microtime(true) - $started_at) * 1000); // Convert to milliseconds

            $status = $response->status();
            $isUp = $status >= 200 && $status < 400;

        } catch (\Exception $e) {
            $isUp = false;
            $status = 0;
            $responded_at = null;
        }

        // Create a new MonitorCheck record
        MonitorCheck::create([
            'monitor_id' => $monitor->id,
            'status_code' => $status,
            'response_time_ms' => $responded_at,
            'is_up' => $isUp,
            'checked_at' => now(),
        ]);

        // Update the Monitor's status and consecutive failures
        if ($isUp) {
            $monitor->status = 'up';
            $monitor->consecutive_failures = 0;
            $monitor->last_checked_at = now();
        } else {
            $monitor->consecutive_failures = ($monitor->consecutive_failures ?? 0) + 1;
            $monitor->last_checked_at = now();
            $monitor->status = ($monitor->consecutive_failures >= $monitor->threshold) ? 'down' : 'up';
        }

        $monitor->save();
    }
}