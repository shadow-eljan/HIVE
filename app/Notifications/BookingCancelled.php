<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Booking;

class BookingCancelled extends Notification
{
    use Queueable;

    protected $booking;

    /**
     * Create a new notification instance.
     */
    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $bookable = $this->booking->bookable;
        $title = 'Unknown Item';
        
        if ($this->booking->bookable_type === 'App\Models\Seat') {
            $title = 'Station S' . ($bookable->seat_number ?? '?');
        } elseif ($this->booking->bookable_type === 'App\Models\CoworkingTable') {
            $title = 'Cluster Hub ' . ($bookable->table_number ?? '?');
        } elseif ($this->booking->bookable_type === 'App\Models\Book') {
            $title = $bookable->title ?? 'Book';
        }

        return [
            'booking_id' => $this->booking->id,
            'user_id' => $this->booking->user_id,
            'user_name' => $this->booking->user->name,
            'message' => 'Request cancelled for ' . $title,
            'type' => class_basename($this->booking->bookable_type),
            'url' => route('admin.bookings', ['search' => $this->booking->user->name]),
        ];
    }
}
