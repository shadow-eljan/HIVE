<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CancelExpiredBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:cancel-expired-bookings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically cancel book requests that were not collected within the 2-day window.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Booking> $expiredBookings */
        $expiredBookings = Booking::where('status', 'handover_pending')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->get();

        if ($expiredBookings->isEmpty()) {
            $this->info('No expired bookings found.');
            return;
        }

        $count = 0;
        foreach ($expiredBookings as $booking) {
            $booking->update(['status' => 'expired']);
            
            \App\Models\ActivityLog::log('booking_expired', 'Booking auto-expired: user did not collect in time', [
                'booking_id' => $booking->id,
                'member_name' => $booking->user->name ?? 'Unknown',
                'expired_at' => now()->toDateTimeString(),
            ]);

            $count++;
        }

        $this->info("Successfully cancelled {$count} expired booking(s).");
    }
}
