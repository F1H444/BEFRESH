<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use App\Models\Checkout;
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
        $schedule->call(function () {
           Checkout::where('payment_status', '2')->where('status', '3')->update([
                'status' => '4'
           ]);
        })->cron('0 0 */3 * *');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
