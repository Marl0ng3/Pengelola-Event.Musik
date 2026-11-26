<?php

namespace App\Http\Controllers;

use App\Models\CheckIn;
use App\Models\ScannerLink;
use App\Services\ScannerService;
use Illuminate\Http\Request;

class ScannerController extends Controller
{
    public function show(string $token)
    {
        $hash = hash('sha256', $token);
        $link = ScannerLink::where('token_hash', $hash)->with('event')->firstOrFail();
        if (! $link->is_active || ($link->expires_at && $link->expires_at->isPast())) {
            abort(403, 'Link scanner tidak aktif');
        }
        $checkedIn = CheckIn::where('scanner_link_id', $link->id)->count();

        return view('scanner.show', compact('link', 'checkedIn', 'token'));
    }

    public function validateTicket(string $token, Request $request, ScannerService $service)
    {
        $request->validate(['code' => 'required|string|max:100']);
        $hash = hash('sha256', $token);
        $link = ScannerLink::where('token_hash', $hash)->firstOrFail();
        $result = $service->validate($request->code, $link, ['device' => $request->userAgent(), 'ip' => $request->ip()]);
        $response = ['code' => $result['code'], 'message' => $result['message']];
        if (isset($result['ticket'])) {
            $ticket = $result['ticket'];
            $response['data'] = [
                'name' => $ticket->attendee->name,
                'email' => $ticket->attendee->email,
                'category' => $ticket->ticketCategory->name,
                'code' => $ticket->code,
                'seat' => $ticket->seat_number,
                'checked_in_at' => $ticket->checkIn?->checked_in_at?->format('d M Y H:i:s'),
            ];
        }

        return response()->json($response);
    }
}
