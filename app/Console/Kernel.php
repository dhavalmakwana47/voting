<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        // \App\Console\Commands\VotingCheck::class,
        \App\Console\Commands\sendFinalReportCron::class,
        \App\Console\Commands\sendMailApprovedCron::class,
        \App\Console\Commands\CleanExpiredDownloads::class,

    ];
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('app:send-mail-approved-cron')->everyMinute();
        $schedule->command('app:send-final-report-cron')->everyFiveMinutes();
        $schedule->command('app:clean-expired-downloads')->daily();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
