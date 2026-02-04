<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Book;
use App\Mail\BookDueReminderMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendReturnReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email reminders to users whose book return date is tomorrow';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tomorrow = Carbon::tomorrow()->toDateString();
        
        $bookings = Booking::with('user', 'bookable')
            ->where('bookable_type', Book::class)
            ->where('status', 'out')
            ->whereDate('end_time', $tomorrow)
            ->get();

        $count = 0;
        foreach ($bookings as $booking) {
            if ($booking->user && $booking->user->email_notifications) {
                Mail::to($booking->user->email)->send(new BookDueReminderMail($booking));
                $count++;
            }
        }

        $this->info("Successfully sent {$count} return reminder(s).");
    }
}
