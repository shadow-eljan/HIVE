<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Booking;

class BookingExtensionApproved extends Notification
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
            'message' => 'Your extension request was approved. New due date: ' . $this->booking->end_time->toDateString(),
            'type' => 'Book',
            'url' => route('user.books'),
        ];
    }
}
