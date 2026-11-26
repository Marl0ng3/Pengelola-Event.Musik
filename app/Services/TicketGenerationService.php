<?php

namespace App\Services;

use App\Models\Registration;
use App\Models\Ticket;
use App\Models\TicketCategory;
use Illuminate\Support\Str;

class TicketGenerationService
{
    public function __construct(private readonly QRCodeService $qr) {}

    public function generate(Registration $registration, TicketCategory $category): void
    {
        if ($registration->tickets()->exists()) {
            return;
        }

        $occupiedSeats = Ticket::where('ticket_category_id', $category->id)
            ->whereIn('status', ['active', 'used'])
            ->pluck('seat_number')
            ->all();
        $occupiedSeats = array_fill_keys($occupiedSeats, true);
        $nextSeat = 1;

        for ($i = 0; $i < $registration->quantity; $i++) {
            while (isset($occupiedSeats[$category->seat_prefix.sprintf('%03d', $nextSeat)])) {
                $nextSeat++;
            }

            if ($nextSeat > $category->quota) {
                throw new \RuntimeException('Kuota seat kategori telah habis.');
            }

            $seatNumber = $category->seat_prefix.sprintf('%03d', $nextSeat++);
            $occupiedSeats[$seatNumber] = true;
            $code = 'TKT-'.strtoupper(Str::random(10));
            $token = bin2hex(random_bytes(32));
            $qrPath = $this->qr->generate($token);
            Ticket::create([
                'code' => $code,
                'qr_token' => $token,
                'registration_id' => $registration->id,
                'attendee_id' => $registration->attendee_id,
                'event_id' => $registration->event_id,
                'ticket_category_id' => $category->id,
                'seat_number' => $seatNumber,
                'status' => 'active',
                'qr_path' => $qrPath,
            ]);
        }
    }
}
