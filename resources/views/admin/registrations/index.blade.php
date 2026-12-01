@extends('layouts.admin')
@section('heading','Data Registrasi')
@section('content')
<div class="mb-8 flex flex-col gap-5 xl:flex-row xl:items-end xl:justify-between">
    <div>
        <p class="mb-2 flex items-center gap-2 text-xs font-extrabold uppercase tracking-[.24em] text-violet-300">
            <span class="h-1.5 w-1.5 rounded-full bg-violet-400"></span>
            Administrasi Event
        </p>
        <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">Data Registrasi</h1>
        <p class="mt-2 text-sm text-zinc-400">Pantau pendaftaran, informasi tiket, dan status pengunjung.</p>
    </div>
    <div class="flex w-full flex-col gap-3 sm:flex-row xl:w-auto">
        <div class="flex items-center justify-between gap-4 rounded-xl border border-blue-light bg-white px-4 py-3 sm:min-w-40">
            <span class="text-sm text-zinc-400">Total registrasi</span>
            <span class="text-lg font-extrabold text-zinc-900">{{ number_format($registrations->total()) }}</span>
        </div>
        <form class="relative w-full sm:flex-1 xl:w-80 xl:flex-none">
            <label for="registration-search" class="sr-only">Cari registrasi</label>
            <svg aria-hidden="true" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="11" cy="11" r="7"></circle>
                <path d="m20 20-4-4"></path>
            </svg>
            <input id="registration-search" name="q" value="{{ request('q') }}" placeholder="Cari nama, kategori, seat..." class="w-full rounded-xl border border-blue-light bg-white py-3 pl-11 pr-4 text-sm text-zinc-900 outline-none transition duration-200 placeholder:text-zinc-500 focus:border-violet-400/50 focus:ring-4 focus:ring-violet-500/10">
        </form>
    </div>
</div>
<div class="space-y-4">
    @forelse($registrations as $registration)
        <article
            style="animation-delay: {{ min($loop->index * 65, 390) }}ms"
            class="ui-card-enter group relative isolate min-w-0 overflow-hidden rounded-2xl border border-blue-light bg-white p-4 shadow-lg shadow-black/10 transition duration-300 ease-out hover:-translate-y-1 hover:border-violet-400/30 hover:shadow-xl hover:shadow-violet-950/20 motion-reduce:transform-none motion-reduce:transition-none sm:p-5"
        >
            <div aria-hidden="true" class="pointer-events-none absolute -right-12 -top-20 h-44 w-44 rounded-full bg-violet-500/10 opacity-0 blur-3xl transition-opacity duration-500 group-hover:opacity-100"></div>
            <div class="relative flex flex-wrap items-center justify-between gap-4 border-b border-blue-light pb-4">
                <div class="flex min-w-0 items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-violet-400/20 bg-violet-400/10 text-violet-200">
                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M4 7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v1a2 2 0 0 0 0 4v1a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 13.5v-1a2 2 0 0 0 0-4z"></path>
                            <path d="M9 8v1m0 2v1m0 2v1"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-[.18em] text-zinc-500">Kode Registrasi</p>
                        <p class="mt-1 break-all font-mono text-sm font-bold tracking-wide text-zinc-900">{{ $registration->code }}</p>
                    </div>
                </div>
                <span @class([
                    'inline-flex shrink-0 items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-bold',
                    'border-emerald-400/20 bg-emerald-400/[.08] text-emerald-300' => $registration->status === 'active',
                    'border-zinc-400/15 bg-white/[.04] text-zinc-300' => $registration->status !== 'active',
                ])>
                    <span @class([
                        'h-1.5 w-1.5 rounded-full',
                        'bg-emerald-400' => $registration->status === 'active',
                        'bg-zinc-400' => $registration->status !== 'active',
                    ])></span>
                    {{ ucfirst($registration->status) }}
                </span>
            </div>

            <div class="relative grid min-w-0 grid-cols-1 gap-3 py-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="min-w-0 rounded-xl border border-blue-light bg-blue-light p-3 transition-colors duration-300 group-hover:border-violet-300">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-zinc-500">Pengunjung</p>
                    <p class="mt-2 break-words text-sm font-bold text-zinc-100">{{ $registration->attendee->name }}</p>
                    <p class="mt-1 break-all text-xs text-zinc-400">{{ $registration->attendee->email }}</p>
                </div>
                <div class="min-w-0 rounded-xl border border-blue-light bg-blue-light p-3 transition-colors duration-300 group-hover:border-violet-300">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-zinc-500">Event</p>
                    <p class="mt-2 break-words text-sm font-bold text-zinc-100">{{ $registration->event->name }}</p>
                    <p class="mt-1 text-xs text-zinc-400">{{ $registration->event->starts_at->format('d M Y · H:i') }} WIB</p>
                </div>
                <div class="min-w-0 rounded-xl border border-blue-light bg-blue-light p-3 transition-colors duration-300 group-hover:border-violet-300">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-zinc-500">Kategori Tiket</p>
                    <p class="mt-2 break-words text-sm font-bold text-zinc-100">{{ $registration->ticketCategory->name }}</p>
                </div>
                <div class="min-w-0 rounded-xl border border-blue-light bg-blue-light p-3 transition-colors duration-300 group-hover:border-violet-300">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-zinc-500">Seat</p>
                    <p class="mt-2 break-words text-sm font-bold text-zinc-100">{{ $registration->tickets->pluck('seat_number')->filter()->join(', ') ?: '—' }}</p>
                </div>
            </div>

            <div class="relative flex flex-col gap-2 border-t border-blue-light pt-4 sm:flex-row sm:justify-end sm:gap-3">
                @if($registration->status === 'active')
                    <form method="POST" action="{{ route('admin.registrations.cancel',$registration) }}" onsubmit="return confirm('Batalkan seluruh registrasi dan kembalikan seat?')">
                        @csrf
                        <button class="w-full rounded-xl border border-amber-400/20 bg-amber-400/[.04] px-4 py-2.5 text-sm font-bold text-amber-200 transition duration-200 hover:-translate-y-0.5 hover:border-amber-300/40 hover:bg-amber-400/10 active:translate-y-0 sm:w-auto motion-reduce:transform-none motion-reduce:transition-none">Batalkan</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('admin.registrations.attendees.destroy', $registration->attendee) }}" onsubmit="return confirm('Hapus pengunjung ini beserta semua registrasi, e-ticket, dan riwayat check-in terkait? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf
                    @method('DELETE')
                    <button class="w-full rounded-xl border border-red-400/20 bg-red-400/[.04] px-4 py-2.5 text-sm font-bold text-red-300 transition duration-200 hover:-translate-y-0.5 hover:border-red-300/40 hover:bg-red-400/10 active:translate-y-0 sm:w-auto motion-reduce:transform-none motion-reduce:transition-none">Hapus Pengunjung</button>
                </form>
            </div>
        </article>
    @empty
        <div class="rounded-2xl border border-dashed border-blue-light bg-white px-5 py-14 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-violet-400/20 bg-violet-400/10 text-violet-200">
                <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <path d="M4 7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v1a2 2 0 0 0 0 4v1a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 13.5v-1a2 2 0 0 0 0-4z"></path>
                    <path d="M9 8v1m0 2v1m0 2v1"></path>
                </svg>
            </div>
            <p class="mt-4 font-bold text-zinc-900">Belum ada registrasi</p>
            <p class="mt-1 text-sm text-zinc-400">Coba ubah kata pencarian untuk menemukan data lainnya.</p>
        </div>
    @endforelse
</div>
<div class="mt-6">{{ $registrations->links() }}</div>
@endsection
