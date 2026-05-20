<?php

namespace App\Services;

use App\Models\Monitor;
use App\Models\MonitorCheck;
use Illuminate\Support\Facades\Http;

class MonitorChecksService
{
    /**
     * Check the status of a given monitor and update its records accordingly.
     *
     * @param Monitor $monitor The monitor to check.
     * @return void
     */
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
        } else {
            $monitor->consecutive_failures = ($monitor->consecutive_failures ?? 0) + 1;

            // Note: We only mark it as down if the threshold is reached, not on every failure, to allow for transient issues
            if ($monitor->consecutive_failures >= $monitor->threshold) {
                $monitor->status = 'down';
            }
        }

        $monitor->uptime_percentage = $monitor->checks()
            ->selectRaw('ROUND((SUM(is_up = 1) / COUNT(*)) * 100, 2) as uptime')
            ->value('uptime') ?? 0;
        $monitor->last_checked_at = now();
        
        $monitor->save();
    }
}