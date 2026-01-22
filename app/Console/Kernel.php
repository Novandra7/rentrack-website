<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array<int, class-string>
     */
    protected $commands = [
        // Daftarkan semua command custom di sini
        \App\Console\Commands\CheckRentalDeadline::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Contoh: Jalankan command setiap hari jam 08:00
        $schedule->command('app:check-rental-deadline')->everyMinute();

        // Contoh lain:
        // $schedule->command('app:check-rental-deadline')->everyMinute(); // untuk testing
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        // Memuat semua command dari folder Commands
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
