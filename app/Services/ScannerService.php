<?php

namespace App\Services;

use App\Models\CheckIn;
use App\Models\ScannerLink;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;

class ScannerService
{
    public function validate(string $token, ScannerLink $link, array $meta = []): array
    {
        return DB::transaction(function () use ($token, $link, $meta) {
            if (! $link->is_active || ($link->expires_at && $link->expires_at->isPast())) {
                return ['code' => 'INVALID', 'message' => 'Link scanner tidak aktif atau sudah kedaluwarsa'];
            }

            $normalized = strtoupper(trim($token));
            $ticket = Ticket::where('qr_token', $normalized)
                ->orWhere('qr_token', trim($token))
                ->orWhere('code', $normalized)
                ->with(['event', 'registration', 'attendee', 'ticketCategory', 'checkIn'])
                ->lockForUpdate()
                ->first();
            if (! $ticket) {
                return ['code' => 'INVALID', 'message' => 'Tiket tidak ditemukan'];
            }
            if ((int) $ticket->event_id !== (int) $link->event_id) {
                $ticketEvent = $ticket->event?->name ?? 'event lain';
                $scannerEvent = $link->event?->name ?? 'event ini';

                return ['code' => 'INVALID', 'message' => "Tiket untuk {$ticketEvent}, tidak berlaku pada scanner {$scannerEvent}"];
            }
            if ($ticket->registration && (int) $ticket->registration->event_id !== (int) $link->event_id) {
                return ['code' => 'INVALID', 'message' => 'Tiket tidak sesuai dengan registrasi event ini'];
            }
            if ($ticket->status === 'cancelled') {
                return ['code' => 'CANCELLED', 'message' => 'Tiket telah dibatalkan'];
            }
            if ($ticket->status === 'expired' || $ticket->event->ends_at?->isPast()) {
                return ['code' => 'EXPIRED', 'message' => 'Tiket sudah kedaluwarsa'];
            }
            if ($ticket->registration?->status !== 'active') {
                return ['code' => 'CANCELLED', 'message' => 'Registrasi tiket telah dibatalkan'];
            }
            if ($ticket->status === 'used') {
                return ['code' => 'ALREADY_USED', 'message' => 'Tiket sudah pernah digunakan', 'ticket' => $ticket];
            }

            $ticket->update(['status' => 'used', 'used_at' => now()]);
            CheckIn::create([
                'ticket_id' => $ticket->id,
                'scanner_link_id' => $link->id,
                'checked_in_at' => now(),
                'device' => $meta['device'] ?? null,
                'ip_address' => $meta['ip'] ?? null,
            ]);
            $link->update(['last_used_at' => now()]);

            return ['code' => 'VALID', 'message' => 'Tiket valid', 'ticket' => $ticket->load(['attendee', 'ticketCategory', 'checkIn'])];
        });
    }
}
