<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Events\NewNotificationEvent;
use App\Models\Transaction\VehicleRent;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CheckRentalDeadline extends Command
{
    // Signature harus sama dengan yang akan dipanggil di scheduler
    protected $signature = 'app:check-rental-deadline';

    protected $description = 'Check rentals that will reach their due date within the next year';

    public function handle()
    {
        Log::info('CheckRentalDeadline executed at ' . Carbon::now());

        $today = Carbon::today();
        $nextYear = $today->copy()->addYear();

        $rentals = VehicleRent::whereBetween('end_rent', [$today, $nextYear])->get();

        if ($rentals->isEmpty()) {
            $this->info('No rentals are due within the next year.');
            Log::info('No rentals are due within the next year.');
            return;
        }

        foreach ($rentals as $rental) {
            $this->info("Rental ID {$rental->id} will be due on {$rental->end_rent}");
            Log::info("Rental ID {$rental->id} will be due on {$rental->end_rent}");
            event(new NewNotificationEvent(
                'Bayar',
                'Tenggat kontrak kendaraan anda sisa 1 tahun',
                $rental->id
            ));
        }
    }
}
