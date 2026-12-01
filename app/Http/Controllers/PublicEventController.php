<?php

namespace App\Http\Controllers;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Services\EmailTicketService;
use App\Services\TicketGenerationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class PublicEventController extends Controller
{
    public function home()
    {
        $events = Event::where('status', 'published')->with('ticketCategories')->where('starts_at', '>', now())->orderBy('starts_at')->get();

        return view('public.home', compact('events'));
    }

    public function about()
    {
        return view('public.about');
    }

    public function index(Request $request)
    {
        $query = Event::where('status', 'published')->with('ticketCategories');
        if ($request->filled('q')) {
            $query->where('name', 'like', '%'.$request->q.'%');
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('date')) {
            $query->whereDate('starts_at', $request->date);
        }
        $events = $query->orderBy('starts_at')->paginate(9)->withQueryString();
        $categories = Event::where('status', 'published')->distinct()->pluck('category');

        return view('public.events', compact('events', 'categories'));
    }

    public function show(Event $event)
    {
        if (! in_array($event->status, ['published', 'ongoing'])) {
            abort(404);
        }
        $event->load(['ticketCategories' => fn ($q) => $q->where('is_active', true)]);

        return view('public.event-detail', compact('event'));
    }

    public function seatAvailability(Event $event)
    {
        abort_unless(in_array($event->status, ['published', 'ongoing']), 404);

        $categories = $event->ticketCategories()
            ->orderBy('seat_prefix')
            ->get()
            ->map(function (TicketCategory $category) use ($event) {
                $quota = (int) $category->quota;
                $available = $category->remaining;

                return [
                    'id' => $category->id,
                    'quota' => $quota,
                    'filled' => (int) $category->sold,
                    'available' => $available,
                    'percent' => $quota > 0 ? (int) round($available / $quota * 100) : 0,
                    'active' => (bool) $category->is_active,
                    'registration_url' => route('registrations.create', [$event->slug, $category->id]),
                ];
            });

        return response()->json(['categories' => $categories])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    public function checkout(Event $event, int $category)
    {
        abort_unless(in_array($event->status, ['published', 'ongoing']), 404);
        $category = $event->ticketCategories()->where('is_active', true)->findOrFail($category);
        abort_if($category->remaining === 0, 404);

        return view('public.checkout', compact('event', 'category'));
    }

    public function storeRegistration(Event $event, Request $request, TicketGenerationService $tickets, EmailTicketService $emailService)
    {
        abort_unless(in_array($event->status, ['published', 'ongoing']), 404);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email:rfc|max:150',
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9\s().-]{7,18}$/'],
            'ticket_category_id' => 'required|integer',
            'quantity' => 'required|integer|min:1|max:10',
        ], [
            'quantity.max' => 'Maksimal pembelian adalah 10 tiket per event.',
        ]);

        if (strlen(preg_replace('/\D/', '', $validated['phone'])) < 8 || strlen(preg_replace('/\D/', '', $validated['phone'])) > 15) {
            return back()->withErrors(['phone' => 'Nomor WhatsApp harus berisi 8 sampai 15 digit.'])->withInput();
        }

        $registration = DB::transaction(function () use ($event, $validated, $tickets) {
            Event::whereKey($event->id)->lockForUpdate()->firstOrFail();
            $category = TicketCategory::whereKey($validated['ticket_category_id'])->where('event_id', $event->id)->where('is_active', true)->lockForUpdate()->firstOrFail();
            $alreadyPurchased = Ticket::where('event_id', $event->id)
                ->whereIn('status', ['active', 'used'])
                ->whereHas('attendee', fn ($query) => $query->whereRaw('LOWER(email) = ?', [strtolower($validated['email'])]))
                ->whereHas('registration', fn ($query) => $query->where('status', 'active'))
                ->count();

            if ($alreadyPurchased + $validated['quantity'] > 10) {
                throw ValidationException::withMessages([
                    'quantity' => "Maksimal 10 tiket per email untuk satu event. Email ini sudah menggunakan {$alreadyPurchased} tiket.",
                ]);
            }

            if ($category->remaining < $validated['quantity']) {
                throw ValidationException::withMessages(['quantity' => 'Seat tersedia tidak mencukupi.']);
            }
            if ($category->sales_start && now()->lt($category->sales_start)) {
                throw ValidationException::withMessages(['quantity' => 'Pendaftaran belum dibuka.']);
            }
            if ($category->sales_end && now()->gt($category->sales_end)) {
                throw ValidationException::withMessages(['quantity' => 'Pendaftaran sudah ditutup.']);
            }

            $attendee = Attendee::create(['name' => $validated['name'], 'email' => $validated['email'], 'phone' => $validated['phone']]);
            $registration = Registration::create([
                'code' => 'REG-'.strtoupper(Str::random(10)),
                'attendee_id' => $attendee->id,
                'event_id' => $event->id,
                'ticket_category_id' => $category->id,
                'quantity' => $validated['quantity'],
                'status' => 'active',
            ]);

            $tickets->generate($registration, $category);
            $category->increment('sold', $validated['quantity']);

            return $registration;
        });

        $registration->load(['attendee', 'event', 'ticketCategory', 'tickets']);
        try {
            $emailService->send($registration);
        } catch (TransportExceptionInterface $exception) {
            Log::error('E-ticket email delivery failed after successful registration.', [
                'registration_code' => $registration->code,
                'exception' => $exception->getMessage(),
            ]);

            return redirect()->route('tickets.show', $registration)
                ->with('warning', 'Registrasi berhasil, tetapi email belum terkirim. E-ticket tetap dapat diunduh dari halaman ini.');
        }

        return redirect()->route('tickets.show', $registration)->with('success', 'Pendaftaran berhasil. E-ticket telah dikirim ke email Anda.');
    }

    public function tickets(Registration $registration)
    {
        $registration->load(['attendee', 'event', 'tickets.ticketCategory']);
        if ($registration->status !== 'active' || $registration->tickets->isEmpty()) {
            abort(404);
        }
        $qrCodes = $registration->tickets->mapWithKeys(function (Ticket $ticket) {
            abort_unless($ticket->qr_path && Storage::disk('public')->exists($ticket->qr_path), 404);

            return [$ticket->id => 'data:image/png;base64,'.base64_encode(Storage::disk('public')->get($ticket->qr_path))];
        });

        return view('public.tickets', compact('registration', 'qrCodes'));
    }

    public function downloadTicket(Registration $registration, Ticket $ticket)
    {
        abort_unless($registration->status === 'active' && $ticket->registration_id === $registration->id, 404);
        abort_unless($ticket->qr_path && Storage::disk('public')->exists($ticket->qr_path), 404);

        $ticket->load(['event', 'attendee', 'ticketCategory']);
        $qrCode = 'data:image/png;base64,'.base64_encode(Storage::disk('public')->get($ticket->qr_path));

        return response()->streamDownload(function () use ($ticket, $qrCode) {
            echo view('public.ticket-download', compact('ticket', 'qrCode'))->render();
        }, $ticket->code.'-e-ticket.html', ['Content-Type' => 'text/html; charset=UTF-8']);
    }
}
