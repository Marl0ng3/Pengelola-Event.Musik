<?php

namespace App\Http\Controllers;

use App\Models\Attendee;
use App\Models\CheckIn;
use App\Models\Event;
use App\Models\Registration;
use App\Models\ScannerLink;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Services\EmailTicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function dashboard()
    {
        $categories = TicketCategory::all(['quota', 'sold']);
        $stats = [
            'events' => Event::count(),
            'registrations' => Registration::where('status', 'active')->count(),
            'tickets' => Ticket::whereIn('status', ['active', 'used'])->count(),
            'seats_available' => $categories->sum(fn ($category) => max(0, $category->quota - $category->sold)),
            'seats_filled' => $categories->sum('sold'),
            'checkins' => CheckIn::count(),
        ];
        $categoryStats = TicketCategory::with('event')->orderBy('event_id')->orderBy('id')->get();
        $recentEvents = Event::latest()->take(5)->get();
        $recentRegistrations = Registration::with(['attendee', 'event', 'ticketCategory'])->latest()->take(5)->get();
        $today = now();
        $weekdays = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $weeklyRegistrationChart = collect(range(6, 0))->map(function ($days) use ($today, $weekdays) {
            $date = $today->copy()->subDays($days)->startOfDay();

            return [
                'label' => $weekdays[$date->dayOfWeek].' '.$date->format('d/m'),
                'total' => Registration::where('status', 'active')->whereDate('created_at', $date->toDateString())->count(),
            ];
        });
        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyRegistrationChart = collect(range(11, 0))->map(function ($months) use ($today, $monthNames) {
            $month = $today->copy()->startOfMonth()->subMonths($months);
            $nextMonth = $month->copy()->addMonth();

            return [
                'label' => $monthNames[$month->month - 1].' '.$month->format('Y'),
                'total' => Registration::where('status', 'active')
                    ->where('created_at', '>=', $month)
                    ->where('created_at', '<', $nextMonth)
                    ->count(),
            ];
        });

        return view('admin.dashboard', compact('stats', 'categoryStats', 'recentEvents', 'recentRegistrations', 'weeklyRegistrationChart', 'monthlyRegistrationChart'));
    }

    public function events()
    {
        $events = Event::withCount('tickets')->latest()->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    public function eventCreate()
    {
        return view('admin.events.form', ['event' => new Event, 'categories' => collect()]);
    }

    public function eventStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:150',
            'description' => 'required',
            'organizer' => 'required|max:150',
            'location' => 'required|max:150',
            'category' => 'required|max:50',
            'starts_at' => 'required|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'status' => 'required|in:draft,published,ongoing,completed,cancelled',
            'poster' => 'nullable|image|max:2048',
        ]);
        $data['admin_id'] = Auth::guard('admin')->id();
        $data['slug'] = Str::slug($data['name']).'-'.Str::random(5);
        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $event = Event::create($data);
        foreach ([
            ['Category 1', 'A', 100],
            ['Category 2', 'B', 150],
            ['Category 3', 'C', 200],
        ] as [$name, $prefix, $quota]) {
            $event->ticketCategories()->create([
                'name' => $name,
                'seat_prefix' => $prefix,
                'quota' => $quota,
                'sold' => 0,
                'is_active' => true,
            ]);
        }

        return redirect()->route('admin.events')->with('success', 'Event berhasil ditambahkan.');
    }

    public function eventEdit(Event $event)
    {
        $event->load('ticketCategories');

        return view('admin.events.form', compact('event'));
    }

    public function eventUpdate(Event $event, Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:150',
            'description' => 'required',
            'organizer' => 'required|max:150',
            'location' => 'required|max:150',
            'category' => 'required|max:50',
            'starts_at' => 'required|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'status' => 'required|in:draft,published,ongoing,completed,cancelled',
            'poster' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('poster')) {
            if ($event->poster) {
                Storage::disk('public')->delete($event->poster);
            }
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }
        $event->update($data);

        return redirect()->route('admin.events')->with('success', 'Event berhasil diperbarui.');
    }

    public function eventDestroy(Event $event)
    {
        if ($event->poster) {
            Storage::disk('public')->delete($event->poster);
        }
        $event->delete();

        return back()->with('success', 'Event dihapus.');
    }

    public function categories(Event $event)
    {
        $categories = $event->ticketCategories()->orderBy('seat_prefix')->paginate(20);

        return view('admin.categories.index', compact('event', 'categories'));
    }

    public function categoryEvents()
    {
        $events = Event::withCount('ticketCategories')->latest()->paginate(12);

        return view('admin.categories.events', compact('events'));
    }

    public function categoryUpdate(TicketCategory $category, Request $request)
    {
        $data = $request->validate([
            'quota' => 'required|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);

        DB::transaction(function () use ($category, $data, $request) {
            $category = TicketCategory::whereKey($category->id)->lockForUpdate()->firstOrFail();
            if ($data['quota'] < $category->sold) {
                throw ValidationException::withMessages([
                    'quota' => 'Kapasitas tidak boleh lebih kecil dari seat yang sudah terisi.',
                ]);
            }

            $category->update([
                'quota' => $data['quota'],
                'is_active' => $request->boolean('is_active'),
            ]);
        });

        return back()->with('success', 'Kapasitas kategori diperbarui.');
    }

    public function categoryToggle(TicketCategory $category)
    {
        $category->update(['is_active' => ! $category->is_active]);

        return back()->with('success', 'Status kategori diperbarui.');
    }

    public function attendees(Request $request)
    {
        $attendees = Attendee::with(['registrations.event', 'tickets'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('name', 'like', '%'.$request->q.'%')
                        ->orWhere('email', 'like', '%'.$request->q.'%');
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.attendees.index', compact('attendees'));
    }

    public function registrations(Request $request)
    {
        $registrations = Registration::with(['attendee', 'event', 'ticketCategory', 'tickets'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->whereHas('attendee', fn ($query) => $query->where('name', 'like', '%'.$request->q.'%')
                        ->orWhere('email', 'like', '%'.$request->q.'%'))
                        ->orWhereHas('ticketCategory', fn ($query) => $query->where('name', 'like', '%'.$request->q.'%'))
                        ->orWhereHas('tickets', fn ($query) => $query->where('seat_number', 'like', '%'.$request->q.'%'));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.registrations.index', compact('registrations'));
    }

    public function registrationCancel(Registration $registration)
    {
        DB::transaction(function () use ($registration) {
            $registration = Registration::whereKey($registration->id)->lockForUpdate()->firstOrFail();
            if ($registration->status !== 'active') {
                throw ValidationException::withMessages([
                    'registration' => 'Registrasi ini sudah dibatalkan.',
                ]);
            }

            $category = TicketCategory::whereKey($registration->ticket_category_id)->lockForUpdate()->firstOrFail();
            $tickets = Ticket::where('registration_id', $registration->id)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();
            if ($tickets->contains('status', 'used')) {
                throw ValidationException::withMessages([
                    'registration' => 'Registrasi tidak dapat dibatalkan setelah tiket digunakan untuk check-in.',
                ]);
            }

            $activeTickets = $tickets->where('status', 'active');
            foreach ($activeTickets as $ticket) {
                $ticket->update(['status' => 'cancelled', 'seat_number' => null]);
            }
            if ($activeTickets->isNotEmpty()) {
                $category->decrement('sold', $activeTickets->count());
            }

            $registration->update(['status' => 'cancelled']);
        });

        return back()->with('success', 'Registrasi dibatalkan dan seat tersedia kembali.');
    }

    public function attendeeDestroy(Attendee $attendee)
    {
        DB::transaction(function () use ($attendee) {
            $attendee = Attendee::whereKey($attendee->id)->lockForUpdate()->firstOrFail();
            $registrations = Registration::where('attendee_id', $attendee->id)
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id', 'ticket_category_id']);
            $categories = TicketCategory::whereIn('id', $registrations->pluck('ticket_category_id')->unique())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $tickets = Ticket::where('attendee_id', $attendee->id)
                ->orderBy('ticket_category_id')
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['ticket_category_id', 'status']);
            $soldByCategory = $tickets->whereIn('status', ['active', 'used'])->countBy('ticket_category_id');

            foreach ($categories as $category) {
                $sold = $soldByCategory->get($category->id, 0);
                if ($sold > 0) {
                    $category->decrement('sold', $sold);
                }
            }

            $attendee->delete();
        });

        return back()->with('success', 'Pengunjung, seluruh registrasi, e-ticket, dan riwayat check-in terkait berhasil dihapus.');
    }

    public function tickets(Request $request)
    {
        $tickets = Ticket::with(['attendee', 'registration', 'event', 'ticketCategory', 'checkIn'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('code', 'like', '%'.$request->q.'%')
                        ->orWhere('seat_number', 'like', '%'.$request->q.'%')
                        ->orWhereHas('attendee', fn ($query) => $query->where('name', 'like', '%'.$request->q.'%'))
                        ->orWhereHas('ticketCategory', fn ($query) => $query->where('name', 'like', '%'.$request->q.'%'));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.tickets.index', compact('tickets'));
    }

    public function ticketCancel(Ticket $ticket)
    {
        DB::transaction(function () use ($ticket) {
            $registration = Registration::whereKey($ticket->registration_id)->lockForUpdate()->firstOrFail();
            $category = TicketCategory::whereKey($ticket->ticket_category_id)->lockForUpdate()->firstOrFail();
            $ticket = Ticket::whereKey($ticket->id)->lockForUpdate()->firstOrFail();
            if ($registration->status !== 'active') {
                throw ValidationException::withMessages([
                    'registration' => 'Registrasi ini sudah dibatalkan.',
                ]);
            }
            if ($ticket->status !== 'active') {
                throw ValidationException::withMessages([
                    'ticket' => 'Hanya tiket yang belum digunakan dan belum dibatalkan yang dapat dibatalkan.',
                ]);
            }

            $ticket->update(['status' => 'cancelled', 'seat_number' => null]);
            $category->decrement('sold');
            if (! $registration->tickets()->whereIn('status', ['active', 'used'])->exists()) {
                $registration->update(['status' => 'cancelled']);
            }
        });

        return back()->with('success', 'Tiket dibatalkan dan seat tersedia kembali.');
    }

    public function ticketResend(Ticket $ticket, EmailTicketService $email)
    {
        abort_unless($ticket->status === 'active' && $ticket->registration?->status === 'active', 404);
        $email->send($ticket->registration);

        return back()->with('success', 'E-ticket dikirim ulang.');
    }

    public function checkIns()
    {
        $checkIns = CheckIn::with(['ticket.attendee', 'ticket.event', 'ticket.ticketCategory'])
            ->latest('checked_in_at')
            ->paginate(25);

        return view('admin.check-ins.index', compact('checkIns'));
    }

    public function settings()
    {
        return view('admin.settings', ['mailDriver' => config('mail.default')]);
    }

    public function scanners()
    {
        $events = Event::whereIn('status', ['published', 'ongoing'])
            ->with(['scannerLinks' => fn ($query) => $query->latest()])
            ->get();

        return view('admin.scanners.index', compact('events'));
    }

    public function generateScanner(Event $event, Request $request)
    {
        $request->validate(['expires_at' => 'nullable|date|after:now']);
        $token = bin2hex(random_bytes(32));
        ScannerLink::create([
            'event_id' => $event->id,
            'admin_id' => Auth::guard('admin')->id(),
            'token_hash' => hash('sha256', $token),
            'expires_at' => $request->filled('expires_at') ? now()->parse($request->expires_at) : null,
            'is_active' => true,
        ]);

        return redirect()->route('scanner.show', $token);
    }

    public function scannerToggle(ScannerLink $link)
    {
        $link->update(['is_active' => ! $link->is_active]);

        return back();
    }
}
