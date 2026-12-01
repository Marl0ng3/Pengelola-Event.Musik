@extends('layouts.public')
@section('title','E-Ticket — CONCERTIFY')
@section('content')
<section class="mx-auto max-w-5xl px-5 py-12">
    @if(session('success'))
        <div class="mb-6 rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-300">{{ session('success') }}</div>
    @endif
    @if(session('warning'))
        <div class="mb-6 rounded-xl border border-amber-500/20 bg-amber-500/10 p-4 text-sm text-amber-200">{{ session('warning') }}</div>
    @endif
    <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="inline-flex rounded-full border border-violet-400/20 bg-violet-400/[.07] px-3 py-1.5 text-[10px] font-extrabold tracking-[.16em] text-violet-200">REGISTRASI BERHASIL</p>
            <h1 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $registration->event->name }}</h1>
            <p class="mt-2 text-xs font-mono text-zinc-500">{{ $registration->code }}</p>
            <p class="mt-2 text-sm text-zinc-400">E-Ticket dikirim ke {{ $registration->attendee->email }}</p>
        </div>
        <button type="button" onclick="window.print()" class="inline-flex items-center justify-center gap-2 rounded-xl border border-violet-300/20 bg-violet-400/[.07] px-5 py-3 text-sm font-bold text-violet-100 transition hover:border-violet-300/40 hover:bg-violet-400/[.12]"><span aria-hidden="true">▧</span> Cetak / Simpan PDF</button>
    </div>
    <div class="grid gap-5 lg:grid-cols-2">
        @foreach($registration->tickets as $ticket)
            <article style="animation-delay: {{ min($loop->index * 70, 350) }}ms" class="ticket-card ui-card-enter overflow-hidden rounded-3xl border border-violet-300/15 bg-white text-ink shadow-xl shadow-black/20 transition duration-300 hover:-translate-y-1 hover:shadow-violet-950/20 motion-reduce:transform-none motion-reduce:transition-none">
                <div class="border-b border-dashed border-zinc-300 bg-gradient-to-r from-violet-50 to-white p-5 sm:p-6">
                    <div class="inline-flex items-center gap-2">
                        <img src="{{ asset('concertify-mark.svg') }}" alt="" class="h-8 w-8">
                        <span class="text-xs font-extrabold tracking-[.16em] text-violet-700">CONCERTIFY <span class="text-zinc-500">— E-TICKET</span></span>
                    </div>
                    <h2 class="mt-3 text-2xl font-extrabold">{{ $registration->event->name }}</h2>
                    <p class="mt-2 text-sm text-zinc-600">{{ $registration->event->starts_at->format('d F Y · H:i') }} WIB · {{ $registration->event->location }}</p>
                </div>
                <div class="flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:p-6">
                    <div class="flex h-28 w-28 shrink-0 self-center items-center justify-center overflow-hidden rounded-xl border border-violet-100 bg-white sm:h-32 sm:w-32">
                        @if($ticket->qr_path)
                            <img src="{{ $qrCodes[$ticket->id] }}" alt="QR E-Ticket {{ $ticket->code }}" class="h-24 w-24 sm:h-28 sm:w-28">
                        @endif
                    </div>
                    <div class="min-w-0 text-sm">
                        <p class="text-xs font-semibold uppercase tracking-wide text-zinc-500">Pemilik</p>
                        <p class="mt-1 break-words font-bold">{{ $ticket->attendee->name }}</p>
                        <p class="mt-1 break-all text-xs text-zinc-500">{{ $ticket->attendee->email }}</p>
                        <p class="mt-3 text-xs font-semibold uppercase tracking-wide text-zinc-500">Kode Tiket</p>
                        <p class="mt-1 break-all font-mono text-xs font-bold sm:text-sm">{{ $ticket->code }}</p>
                        <p class="mt-3 inline-flex rounded-lg bg-violet-50 px-3 py-1.5 text-xs font-extrabold text-violet-800">{{ $ticket->ticketCategory->name }} · Seat {{ $ticket->seat_number }}</p>
                    </div>
                </div>
                <div class="border-t border-zinc-200 px-6 py-4 text-xs text-zinc-500">
                    <span>Registrasi {{ $registration->code }}</span>
                    <a href="{{ route('tickets.download', [$registration, $ticket]) }}" class="download-link float-right font-bold text-violet-700">Unduh E-Ticket</a>
                </div>
            </article>
        @endforeach
    </div>
    <p class="mt-6 text-sm text-zinc-500">Setiap QR hanya berlaku untuk satu kali check-in. Tunjukkan QR tiket masing-masing kepada petugas.</p>
</section>
<style>
@media print {
    nav, footer, button, .download-link { display: none !important; }
    body { background: white !important; }
    .ticket-card { break-inside: avoid; border: 1px solid #00ABE4 !important; box-shadow: none !important; transform: none !important; animation: none !important; opacity: 1 !important; }
}
</style>
@endsection
