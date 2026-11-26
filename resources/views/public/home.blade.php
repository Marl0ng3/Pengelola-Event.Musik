@extends('layouts.public')
@section('title','CONCERTIFY — Live The Experience')
@section('content')
<section class="relative isolate overflow-hidden border-b border-white/[.06]">
    <div aria-hidden="true" class="pointer-events-none absolute -left-40 -top-20 h-96 w-96 rounded-full bg-violet-600/15 blur-3xl"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -bottom-48 right-0 h-96 w-96 rounded-full bg-moss/10 blur-3xl"></div>
    <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-5 py-14 sm:py-20 md:grid-cols-[1.05fr_.95fr] md:py-28">
        <div class="relative z-10">
            <div class="inline-flex items-center gap-2 rounded-full border border-bright-blue/30 bg-white px-4 py-2 text-xs font-extrabold tracking-[.14em] text-bright-blue shadow-sm">
                <span class="h-1.5 w-1.5 rounded-full bg-bright-blue"></span>
                MUSIK · LIVE · TANPA BATAS
            </div>
            <h1 class="mt-6 max-w-2xl text-5xl font-extrabold leading-[1.04] tracking-tight sm:text-6xl md:text-7xl">
                Malam yang terasa
                <span class="mt-1 block bg-gradient-to-r from-ivory via-sage to-moss bg-clip-text text-transparent">lebih hidup.</span>
            </h1>
            <p class="mt-6 max-w-xl text-base leading-7 text-zinc-400 sm:text-lg sm:leading-8">
                Temukan event pilihan, amankan tiket digital, dan nikmati momen live yang ingin kamu ulang lagi.
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('events.index') }}" class="group inline-flex items-center justify-center gap-3 rounded-full bg-violet-500 px-7 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-violet-950/40 transition duration-300 hover:-translate-y-0.5 hover:bg-violet-400 hover:shadow-violet-500/20">
                    Jelajahi Event
                    <span class="transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">→</span>
                </a>
                <a href="{{ route('about') }}" class="inline-flex items-center justify-center rounded-full border border-blue-light bg-white px-7 py-3.5 text-sm font-bold text-zinc-900 transition hover:border-violet-300/30 hover:bg-blue-light hover:text-bright-blue">
                    Kenali CONCERTIFY
                </a>
            </div>
            <div class="mt-10 flex flex-wrap gap-x-8 gap-y-4 border-t border-white/[.08] pt-6">
                <div><p class="text-lg font-extrabold">Mudah</p><p class="mt-1 text-xs text-zinc-500">Daftar dalam hitungan menit</p></div>
                <div><p class="text-lg font-extrabold">Digital</p><p class="mt-1 text-xs text-zinc-500">E-ticket langsung ke email</p></div>
                <div><p class="text-lg font-extrabold">Aman</p><p class="mt-1 text-xs text-zinc-500">QR unik untuk check-in</p></div>
            </div>
        </div>

        @if($featured)
            <a href="{{ route('events.show',$featured->slug) }}" class="ui-card-enter group relative mx-auto block aspect-[4/5] w-full max-w-md overflow-hidden rounded-[2rem] border border-violet-200/15 bg-gradient-to-br from-violet-700 via-violet-950 to-ink p-6 shadow-2xl shadow-violet-950/30 transition duration-500 hover:-translate-y-1 hover:border-violet-200/35 sm:p-8">
                @if($featured->poster)
                    <img src="{{ asset('storage/'.$featured->poster) }}" alt="" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                @else
                    <div aria-hidden="true" class="absolute inset-0 overflow-hidden">
                        <div class="absolute -right-10 top-12 h-64 w-64 rounded-full border border-violet-200/15"></div>
                        <div class="absolute -right-1 top-20 h-48 w-48 rounded-full border border-violet-200/10"></div>
                        <div class="absolute bottom-16 left-1/4 h-40 w-40 rounded-full bg-violet-400/20 blur-3xl"></div>
                    </div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/35 to-violet-950/10"></div>
                <div class="relative z-10 flex h-full flex-col justify-between">
                    <div class="flex items-center justify-between gap-3">
                        <span class="rounded-full border border-white/15 bg-black/25 px-4 py-2 text-[10px] font-extrabold tracking-[.2em] text-white backdrop-blur-md">PILIHAN PEKAN INI</span>
                        <span class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 bg-black/20 text-lg text-white backdrop-blur-md transition duration-300 group-hover:translate-x-1">↗</span>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[.2em] text-violet-200">{{ $featured->category }} <span class="px-1 text-white/50">·</span> {{ $featured->starts_at->format('d M Y') }}</p>
                        <h2 class="mt-3 text-3xl font-extrabold leading-tight text-white sm:text-4xl">{{ $featured->name }}</h2>
                        <p class="mt-3 flex items-center gap-2 text-sm text-zinc-200"><span class="text-violet-300">⌖</span>{{ $featured->location }}</p>
                        <div class="mt-6 h-px bg-gradient-to-r from-violet-300/60 to-transparent"></div>
                        <p class="mt-4 text-sm font-bold text-white">Lihat detail event <span class="ml-1 text-violet-300">→</span></p>
                    </div>
                </div>
            </a>
        @else
            <div class="relative mx-auto flex aspect-[4/5] w-full max-w-md flex-col justify-between overflow-hidden rounded-[2rem] border border-violet-200/15 bg-gradient-to-br from-violet-800/50 via-violet-950/70 to-ink p-8">
                <div aria-hidden="true" class="absolute -right-12 top-16 h-64 w-64 rounded-full border border-violet-200/10"></div>
                <span class="relative w-fit rounded-full border border-white/15 bg-black/20 px-4 py-2 text-[10px] font-extrabold tracking-[.2em]">YOUR NEXT LIVE MOMENT</span>
                <div class="relative">
                    <p class="text-sm text-violet-200">Panggung berikutnya menunggumu</p>
                    <h2 class="mt-3 text-4xl font-extrabold">Temukan event favoritmu.</h2>
                    <a href="{{ route('events.index') }}" class="mt-6 inline-flex rounded-full bg-violet-500 px-5 py-3 text-sm font-bold transition hover:bg-violet-400">Lihat semua event →</a>
                </div>
            </div>
        @endif
    </div>
</section>

<section class="mx-auto max-w-7xl px-5 py-16 sm:py-20">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-extrabold tracking-[.25em] text-violet-300">PILIHAN UNTUKMU</p>
            <h2 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Event Mendatang</h2>
            <p class="mt-2 text-sm text-zinc-400">Cari suasana baru. Temukan pengalaman live berikutnya.</p>
        </div>
        <a href="{{ route('events.index') }}" class="group inline-flex items-center gap-2 text-sm font-bold text-zinc-300 transition hover:text-violet-200">
            Lihat semua event <span class="transition-transform group-hover:translate-x-1">→</span>
        </a>
    </div>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($events->take(6) as $event)
            <a href="{{ route('events.show',$event->slug) }}" style="animation-delay: {{ min($loop->index * 70, 350) }}ms" class="ui-card-enter group overflow-hidden rounded-2xl border border-white/[.08] bg-ink transition duration-300 hover:-translate-y-1 hover:border-violet-400/30 hover:shadow-xl hover:shadow-violet-950/20">
                <div class="relative aspect-[16/10] overflow-hidden bg-gradient-to-br from-violet-700/80 via-violet-950 to-ink">
                    @if($event->poster)
                        <img src="{{ asset('storage/'.$event->poster) }}" alt="" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    @else
                        <div aria-hidden="true" class="absolute inset-0 bg-[radial-gradient(circle_at_70%_30%,rgba(0,171,228,.22),transparent_35%)]"></div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-ink/85 via-transparent to-transparent"></div>
                    <span class="absolute bottom-4 left-4 rounded-full border border-white/15 bg-black/35 px-3 py-1.5 text-xs font-bold text-white backdrop-blur">{{ $event->category }}</span>
                    <span class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full bg-black/30 text-white opacity-0 backdrop-blur transition duration-300 group-hover:opacity-100">↗</span>
                </div>
                <div class="p-5">
                    <p class="text-xs font-bold tracking-wide text-violet-300">{{ $event->starts_at->format('d M Y · H:i') }}</p>
                    <h3 class="mt-2 text-lg font-extrabold leading-snug text-white transition group-hover:text-violet-100">{{ $event->name }}</h3>
                    <p class="mt-2 text-sm text-zinc-400">{{ $event->location }}</p>
                    <div class="mt-5 flex items-center justify-between border-t border-white/[.08] pt-4 text-sm">
                        <span class="text-zinc-500">Lihat detail event</span>
                        <span class="text-violet-300 transition-transform group-hover:translate-x-1">→</span>
                    </div>
                </div>
            </a>
        @empty
            <div class="rounded-2xl border border-dashed border-violet-400/20 bg-violet-400/[.03] p-8 text-sm text-zinc-400 sm:col-span-2 lg:col-span-3">
                Belum ada event mendatang. Silakan kembali lagi nanti.
            </div>
        @endforelse
    </div>
</section>

<section class="mx-auto max-w-7xl px-5 pb-20">
    <div class="grid gap-4 md:grid-cols-3">
        <article class="rounded-2xl border border-blue-light bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-violet-400/25">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-400/10 text-xl text-violet-200">⚡</div>
            <h3 class="mt-5 font-extrabold">Pendaftaran praktis</h3>
            <p class="mt-2 text-sm leading-6 text-zinc-400">Daftar event pilihan dengan proses yang cepat dan sederhana.</p>
        </article>
        <article class="rounded-2xl border border-blue-light bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-violet-400/25">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-400/10 text-xl text-violet-200">▤</div>
            <h3 class="mt-5 font-extrabold">E-ticket digital</h3>
            <p class="mt-2 text-sm leading-6 text-zinc-400">QR unik untuk memudahkan akses masuk ke setiap event.</p>
        </article>
        <article class="rounded-2xl border border-blue-light bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-violet-400/25">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-400/10 text-xl text-violet-200">✦</div>
            <h3 class="mt-5 font-extrabold">Momen pilihan</h3>
            <p class="mt-2 text-sm leading-6 text-zinc-400">Temukan event seru dan buat kenangan yang berkesan.</p>
        </article>
    </div>
</section>
@endsection
