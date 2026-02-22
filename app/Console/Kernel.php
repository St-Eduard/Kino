

protected function schedule(Schedule $schedule)
{
    $schedule->command('bookings:clean-expired')->everyMinute();
    $schedule->command('tickets:reset-daily-limit')->dailyAt('00:00');
}