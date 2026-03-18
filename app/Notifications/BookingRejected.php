<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Booking;

class BookingRejected extends Notification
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
        $type = class_basename($this->booking->bookable_type);

        if ($this->booking->bookable_type === 'App\Models\Seat') {
            $title = 'Station S' . ($bookable->seat_number ?? '?');
            $url = route('user.bookings');
        } elseif ($this->booking->bookable_type === 'App\Models\CoworkingTable') {
            $title = 'Cluster Hub ' . ($bookable->table_number ?? '?');
            $url = route('user.bookings');
        } elseif ($this->booking->bookable_type === 'App\Models\Book') {
            $title = $bookable->title ?? 'Book';
            $url = route('user.books');
        } else {
            $title = 'Booking';
            $url = '#';
        }

        return [
            'booking_id' => $this->booking->id,
            'title' => $title,
            'message' => 'Your booking request was rejected',
            'type' => $type,
            'url' => $url,
        ];
    }
}
