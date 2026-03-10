<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Booking;

class BookingHandoverReady extends Notification
{
    use Queueable;

    protected $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $bookable = $this->booking->bookable;
        $title = $bookable->title ?? 'Book';

        return [
            'booking_id' => $this->booking->id,
            'title' => $title,
            'message' => 'Your book is ready for collection. Please collect within 2 days.',
            'type' => 'Book',
            'url' => route('user.books'),
        ];
    }
}
