@extends('layouts.public')
@section('title','Semua Event — CONCERTIFY')
@section('content')
<main class="mx-auto max-w-7xl px-5 pb-16 pt-12 sm:pb-20 sm:pt-16">
    <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-xs font-extrabold tracking-[.25em] text-violet-300">TEMUKAN PANGGUNG BERIKUTNYA</p>
            <h1 class="mt-3 text-4xl font-extrabold tracking-tight sm:text-5xl">Semua Event</h1>
            <p class="mt-3 max-w-xl text-sm leading-6 text-zinc-400">Jelajahi event pilihan dan temukan pengalaman live yang paling cocok untukmu.</p>
        </div>
        <p class="text-sm text-zinc-500"><span class="font-bold text-white">{{ number_format($events->total()) }}</span> event tersedia</p>
    </div>

    <form method="GET" class="mt-8 grid gap-3 rounded-2xl border border-blue-light bg-white p-3 shadow-xl shadow-black/10 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_auto] lg:p-4">
        <label class="relative">
            <span class="sr-only">Cari event</span>
            <svg aria-hidden="true" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="11" cy="11" r="7"></circle>
                <path d="m20 20-4-4"></path>
            </svg>
            <input name="q" value="{{ request('q') }}" placeholder="Cari nama event..." class="w-full rounded-xl border border-blue-light bg-blue-light py-3 pl-11 pr-4 text-sm text-zinc-900 outline-none transition focus:border-violet-400/50 focus:ring-4 focus:ring-violet-500/10">
        </label>
        <label>
            <span class="sr-only">Filter kategori</span>
            <select name="category" class="w-full rounded-xl border border-blue-light bg-blue-light px-4 py-3 text-sm text-zinc-900 outline-none transition focus:border-violet-400/50 focus:ring-4 focus:ring-violet-500/10">
                <option value="">Semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" @selected(request('category') == $category)>{{ $category }}</option>
                @endforeach
            </select>
        </label>
        <label>
            <span class="sr-only">Filter tanggal</span>
            <input type="date" name="date" value="{{ request('date') }}" class="w-full rounded-xl border border-blue-light bg-blue-light px-4 py-3 text-sm text-zinc-900 outline-none transition focus:border-violet-400/50 focus:ring-4 focus:ring-violet-500/10">
        </label>
        <button class="rounded-xl bg-violet-500 px-6 py-3 text-sm font-extrabold text-white transition duration-200 hover:-translate-y-0.5 hover:bg-violet-400 sm:col-span-2 lg:col-span-1">Cari Event</button>
    </form>

    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($events as $event)
            <a href="{{ route('events.show',$event->slug) }}" style="animation-delay: {{ min($loop->index * 65, 390) }}ms" class="ui-card-enter group overflow-hidden rounded-2xl border border-white/[.08] bg-ink transition duration-300 hover:-translate-y-1 hover:border-violet-400/30 hover:shadow-xl hover:shadow-violet-950/20">
                <div class="relative aspect-[16/10] overflow-hidden bg-gradient-to-br from-violet-700/80 via-violet-950 to-ink">
                    @if($event->poster)
                        <img src="{{ asset('storage/'.$event->poster) }}" alt="" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    @else
                        <div aria-hidden="true" class="absolute inset-0 bg-[radial-gradient(circle_at_70%_30%,rgba(0,171,228,.22),transparent_35%)]"></div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-ink/85 via-transparent to-transparent"></div>
                    <span class="absolute bottom-4 left-4 rounded-full border border-white/15 bg-black/35 px-3 py-1.5 text-xs font-bold text-white backdrop-blur">{{ $event->category }}</span>
                    <span class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full bg-black/30 text-white opacity-0 backdrop-blur transition duration-300 group-hover:opacity-100" aria-hidden="true">↗</span>
                </div>
                <div class="p-5">
                    <p class="text-xs font-bold tracking-wide text-violet-300">{{ $event->starts_at->format('d M Y · H:i') }}</p>
                    <h2 class="mt-2 text-lg font-extrabold leading-snug text-white transition group-hover:text-violet-100">{{ $event->name }}</h2>
                    <p class="mt-2 text-sm text-zinc-400">{{ $event->location }}</p>
                    <div class="mt-5 flex items-center justify-between border-t border-white/[.08] pt-4 text-sm">
                        <span class="text-zinc-500">Lihat detail event</span>
                        <span class="text-violet-300 transition-transform group-hover:translate-x-1" aria-hidden="true">→</span>
                    </div>
                </div>
            </a>
        @empty
            <div class="rounded-2xl border border-dashed border-violet-400/20 bg-violet-400/[.03] p-10 text-center sm:col-span-2 lg:col-span-3">
                <p class="font-bold text-white">Event tidak ditemukan</p>
                <p class="mt-2 text-sm text-zinc-400">Coba kata kunci, kategori, atau tanggal yang berbeda.</p>
            </div>
        @endforelse
    </div>
    <div class="mt-8">{{ $events->links() }}</div>
</main>
@endsection
