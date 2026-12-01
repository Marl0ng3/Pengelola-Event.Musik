<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','CONCERTIFY')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('concertify-mark.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="public-site min-h-screen bg-blue-light text-zinc-900" style="font-family:'Manrope',sans-serif">
<nav class="sticky top-0 z-50 border-b border-blue-light bg-white/90 backdrop-blur-2xl">
    <div class="mx-auto max-w-7xl px-5">
        <div class="flex h-[4.5rem] items-center justify-between">
            <a href="{{ route('home') }}" class="group flex items-center gap-3 transition hover:opacity-80">
                <img src="{{ asset('concertify-mark.svg') }}" alt="" class="h-10 w-10 transition duration-300 group-hover:-rotate-3 group-hover:scale-105">
                <span class="flex flex-col">
                    <span class="text-base font-extrabold tracking-[.13em] text-zinc-900 sm:text-lg">CONCERTIFY</span>
                    <span class="mt-0.5 text-[9px] font-bold tracking-[.22em] text-bright-blue">LIVE · FEEL · REPEAT</span>
                </span>
            </a>
            <div class="hidden items-center gap-8 text-sm font-medium text-zinc-300 md:flex">
                <a href="{{ route('home') }}" class="transition hover:text-violet-300 {{ request()->routeIs('home') ? 'text-violet-300' : '' }}">Beranda</a>
                <a href="{{ route('events.index') }}" class="transition hover:text-violet-300 {{ request()->routeIs('events.*') ? 'text-violet-300' : '' }}">Event</a>
                <a href="{{ route('about') }}" class="transition hover:text-violet-300 {{ request()->routeIs('about') ? 'text-violet-300' : '' }}">Tentang Kami</a>
                <details class="category-nav-menu relative">
                    <summary class="flex cursor-pointer items-center gap-1 text-sm font-medium text-zinc-300 transition hover:text-violet-300 {{ request()->routeIs('events.index') && request()->filled('category') ? 'text-violet-300' : '' }}">
                        Kategori
                        <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                    </summary>
                    <div class="absolute left-0 top-full z-[60] mt-3 max-h-72 min-w-48 overflow-y-auto rounded-xl border border-blue-light bg-white p-2 text-left shadow-xl">
                        @forelse($navCategories as $category)
                            <a href="{{ route('events.index', ['category' => $category]) }}" class="block rounded-lg px-3 py-2 text-sm text-zinc-700 transition hover:bg-blue-light hover:text-bright-blue">{{ $category }}</a>
                        @empty
                            <span class="block px-3 py-2 text-sm text-zinc-500">Belum ada kategori</span>
                        @endforelse
                    </div>
                </details>
            </div>
            <a href="{{ route('login') }}" class="rounded-full border border-violet-400/25 bg-violet-400/[.07] px-4 py-2 text-xs font-bold text-violet-200 transition hover:border-violet-300/50 hover:bg-violet-400/15 sm:px-5 sm:text-sm">Admin</a>
        </div>
        <div class="grid grid-cols-4 border-t border-blue-light py-2 text-center text-[11px] font-semibold text-zinc-400 md:hidden">
            <a href="{{ route('home') }}" class="rounded-lg py-2 transition hover:bg-white/[.04] hover:text-violet-200 {{ request()->routeIs('home') ? 'text-violet-300' : '' }}">Beranda</a>
            <a href="{{ route('events.index') }}" class="rounded-lg py-2 transition hover:bg-white/[.04] hover:text-violet-200 {{ request()->routeIs('events.*') ? 'text-violet-300' : '' }}">Event</a>
            <a href="{{ route('about') }}" class="rounded-lg py-2 transition hover:bg-white/[.04] hover:text-violet-200 {{ request()->routeIs('about') ? 'text-violet-300' : '' }}">Tentang</a>
            <details class="category-nav-menu relative">
                <summary class="flex cursor-pointer list-none items-center justify-center gap-1 rounded-lg py-2 transition hover:bg-blue-light hover:text-bright-blue {{ request()->routeIs('events.index') && request()->filled('category') ? 'text-bright-blue' : '' }}">
                    Kategori
                    <svg aria-hidden="true" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                </summary>
                <div class="absolute right-0 top-full z-[60] mt-2 max-h-64 min-w-44 overflow-y-auto rounded-xl border border-blue-light bg-white p-2 text-left shadow-xl">
                    @forelse($navCategories as $category)
                        <a href="{{ route('events.index', ['category' => $category]) }}" class="block rounded-lg px-3 py-2 text-sm text-zinc-700 transition hover:bg-blue-light hover:text-bright-blue">{{ $category }}</a>
                    @empty
                        <span class="block px-3 py-2 text-sm text-zinc-500">Belum ada kategori</span>
                    @endforelse
                </div>
            </details>
        </div>
    </div>
</nav>
<style>
.category-nav-menu > summary{list-style:none}
.category-nav-menu > summary::-webkit-details-marker{display:none}
</style>
@yield('content')
<footer id="kontak" class="mt-20 border-t border-blue-light bg-white py-10">
    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-5 text-sm sm:flex-row sm:items-end sm:justify-between">
        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <img src="{{ asset('concertify-mark.svg') }}" alt="" class="h-10 w-10">
                <span class="flex flex-col">
                    <span class="font-extrabold tracking-[.13em] text-zinc-900">CONCERTIFY</span>
                    <span class="mt-0.5 text-[9px] font-bold tracking-[.2em] text-bright-blue">LIVE · FEEL · REPEAT</span>
                </span>
            </a>
            <p class="mt-3 text-zinc-500">Temukan pengalaman live berikutnya.</p>
        </div>
        <div class="text-zinc-500 sm:text-right">
            <p>© {{ date('Y') }} CONCERTIFY</p>
            <p class="mt-1">hello@concertify.local · +62 812 0000 2026</p>
        </div>
    </div>
</footer>
</body>
</html>
