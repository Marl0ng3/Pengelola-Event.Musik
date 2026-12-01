@extends('layouts.admin')
@section('heading','Laporan Check-in')
@section('content')
<h1 class="mb-6 text-2xl font-extrabold">Laporan Check-in</h1>
<div class="overflow-x-auto rounded-2xl border border-blue-light bg-white">
    <table class="w-full text-left text-sm">
        <thead class="text-xs text-zinc-500"><tr><th class="p-5">Waktu</th><th>Pengunjung</th><th>Event</th><th>Kategori</th><th>Seat</th><th>Kode Tiket</th></tr></thead>
        <tbody>
            @foreach($checkIns as $checkIn)
                <tr class="border-t border-blue-light">
                    <td class="p-5">{{ $checkIn->checked_in_at->format('d M Y · H:i:s') }} WIB</td>
                    <td>{{ $checkIn->ticket->attendee->name }}</td>
                    <td>{{ $checkIn->ticket->event->name }}</td>
                    <td>{{ $checkIn->ticket->ticketCategory->name }}</td>
                    <td>{{ $checkIn->ticket->seat_number }}</td>
                    <td class="font-mono">{{ $checkIn->ticket->code }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $checkIns->links() }}</div>
@endsection
