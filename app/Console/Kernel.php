<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
	
    protected function schedule(Schedule $schedule)
    {
		$schedule->command('workorder:expiry-notifications')->dailyAt('11:00');
		//$schedule->command('forwardprebid:forward-prebid-query')->everyMinute();
		$schedule->command('forwardprebid:forward-prebid-query')->dailyAt('18:00');
		$schedule->command('noprebid:prebid-not-received')->everyMinute();
		$schedule->command('prebidresponse:reminder')->dailyAt('10:00');
		
	}

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
    }
}
