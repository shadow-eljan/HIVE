<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingStatusMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $booking;
    public $statusAction;

    /**
     * Create a new message instance.
     */
    public function __construct(Booking $booking, string $statusAction)
    {
        $this->booking = $booking;
        $this->statusAction = $statusAction; // 'approved', 'rejected', 'handover'
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = 'Booking Request ' . ucfirst($this->statusAction);
        if ($this->statusAction === 'handover') {
            $subject = 'Book Handover Confirmed';
        }

        return new Envelope(
            subject: 'HMS: ' . $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.bookings.status',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
