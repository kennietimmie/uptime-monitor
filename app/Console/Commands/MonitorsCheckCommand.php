<?php

namespace App\Console\Commands;

use App\Models\Monitor;
use App\Services\MonitorChecksService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('monitors:check')]
#[Description('Check the status of all monitors and update their records accordingly.')]
class MonitorsCheckCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(MonitorChecksService $monitorChecksService): void
    {
        Monitor::query()
            ->chunkById(100, function ($monitors) use ($monitorChecksService) {
                foreach ($monitors as $monitor) {
                    $monitorChecksService->check($monitor);
                }
            });
    }
}
