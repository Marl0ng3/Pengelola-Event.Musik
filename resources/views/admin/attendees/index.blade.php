@extends('layouts.admin')
@section('heading','Data Pengunjung')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-2xl font-extrabold">Pengunjung</h1>
    <form><input name="q" value="{{ request('q') }}" placeholder="Cari nama atau email" class="rounded-xl border border-blue-light bg-white px-4 py-3 text-zinc-900"></form>
</div>
<div class="overflow-x-auto rounded-2xl border border-blue-light bg-white">
    <table class="w-full text-left text-sm">
        <thead class="text-xs text-zinc-500"><tr><th class="p-5">Nama</th><th>Email</th><th>WhatsApp</th><th>Event</th><th>Tiket</th><th>Tanggal</th></tr></thead>
        <tbody>
            @foreach($attendees as $attendee)
                <tr class="border-t border-blue-light">
                    <td class="p-5 font-bold">{{ $attendee->name }}</td>
                    <td>{{ $attendee->email }}</td>
                    <td>{{ $attendee->phone }}</td>
                    <td>{{ $attendee->registrations->first()?->event?->name ?? '-' }}</td>
                    <td>{{ $attendee->tickets->count() }}</td>
                    <td>{{ $attendee->created_at->format('d M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $attendees->links() }}</div>
@endsection
