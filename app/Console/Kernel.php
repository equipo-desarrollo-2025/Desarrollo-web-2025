<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;
use App\Console\Commands\CheckActivityNotifications;

class Kernel extends ConsoleKernel
{
    protected $commands = [
    \App\Console\Commands\CheckActivityNotifications::class,
];

  protected function schedule(Schedule $schedule)
{
    $schedule->command('activities:check-notifications')
             ->everyMinute()
             ->withoutOverlapping(); // Evita ejecuciones simultáneas
}
}
