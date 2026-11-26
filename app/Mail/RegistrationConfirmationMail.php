<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class RegistrationConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Registration $registration) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'E-Ticket CONCERTIFY — '.$this->registration->event->name);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.registration-confirmation');
    }

    public function attachments(): array
    {
        $attachments = [];

        foreach ($this->registration->tickets as $ticket) {
            if ($ticket->qr_path && Storage::disk('public')->exists($ticket->qr_path)) {
                $attachments[] = Attachment::fromStorageDisk('public', $ticket->qr_path)
                    ->as($ticket->code.'.png')
                    ->withMime('image/png');
            }
        }

        return $attachments;
    }
}
