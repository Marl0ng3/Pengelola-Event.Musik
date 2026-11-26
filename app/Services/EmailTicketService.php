<?php

namespace App\Services;

use App\Mail\RegistrationConfirmationMail;
use App\Models\Registration;
use Illuminate\Support\Facades\Mail;

class EmailTicketService
{
    public function send(Registration $registration): void
    {
        $registration->load(['attendee', 'event', 'ticketCategory', 'tickets.ticketCategory']);
        if (empty($registration->attendee?->email)) {
            throw new \InvalidArgumentException('Email pendaftar tidak tersedia untuk pengiriman e-ticket.');
        }
        $registration->setRelation('tickets', $registration->tickets->where('status', 'active')->values());
        Mail::to($registration->attendee->email)->send(new RegistrationConfirmationMail($registration));
    }
}
