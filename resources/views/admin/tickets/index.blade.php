@extends('layouts.admin')
@section('heading','Data E-Ticket')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-2xl font-extrabold">Semua E-Ticket</h1>
    <form><input name="q" value="{{ request('q') }}" placeholder="Cari nama, kategori, seat, atau kode" class="w-full rounded-xl border border-blue-light bg-white px-4 py-3 text-zinc-900 md:w-80"></form>
</div>
<div class="overflow-x-auto rounded-2xl border border-blue-light bg-white">
    <table class="w-full text-left text-sm">
        <thead class="text-xs text-zinc-500"><tr><th class="p-5">Kode</th><th>Pemilik</th><th>Event</th><th>Kategori</th><th>Seat</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($tickets as $ticket)
                <tr class="border-t border-blue-light">
                    <td class="p-5 font-mono">{{ $ticket->code }}</td>
                    <td>{{ $ticket->attendee->name }}</td>
                    <td>{{ $ticket->event->name }}</td>
                    <td>{{ $ticket->ticketCategory->name }}</td>
                    <td>{{ $ticket->seat_number ?? '—' }}</td>
                    <td>{{ $ticket->status === 'used' ? 'Check-in' : ucfirst($ticket->status) }}</td>
                    <td class="whitespace-nowrap py-4">
                        @if($ticket->status === 'active' && $ticket->registration->status === 'active')
                            <form method="POST" action="{{ route('admin.tickets.resend',$ticket) }}" class="inline">@csrf<button class="mr-3 text-violet-300">Kirim Ulang</button></form>
                            <form method="POST" action="{{ route('admin.tickets.cancel',$ticket) }}" class="inline" onsubmit="return confirm('Batalkan tiket ini?')">@csrf<button class="text-red-400">Batalkan</button></form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $tickets->links() }}</div>
@endsection
