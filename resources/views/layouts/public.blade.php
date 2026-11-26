<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','CONCERTIFY')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="public-site min-h-screen bg-blue-light text-zinc-900" style="font-family:'Manrope',sans-serif">
<nav class="sticky top-0 z-50 border-b border-blue-light bg-white/90 backdrop-blur-2xl">
    <div class="mx-auto max-w-7xl px-5">
        <div class="flex h-[4.5rem] items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-extrabold tracking-tight transition hover:text-bright-blue sm:text-xl">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-violet-500 text-sm text-white shadow-lg shadow-violet-500/25">C</span>
                CONCERTIFY
            </a>
            <div class="hidden items-center gap-8 text-sm font-medium text-zinc-300 md:flex">
                <a href="{{ route('home') }}" class="transition hover:text-violet-300 {{ request()->routeIs('home') ? 'text-violet-300' : '' }}">Beranda</a>
                <a href="{{ route('events.index') }}" class="transition hover:text-violet-300 {{ request()->routeIs('events.*') ? 'text-violet-300' : '' }}">Event</a>
                <a href="{{ route('about') }}" class="transition hover:text-violet-300 {{ request()->routeIs('about') ? 'text-violet-300' : '' }}">Tentang Kami</a>
                <a href="#kontak" class="transition hover:text-violet-300">Kontak</a>
            </div>
            <a href="{{ route('login') }}" class="rounded-full border border-violet-400/25 bg-violet-400/[.07] px-4 py-2 text-xs font-bold text-violet-200 transition hover:border-violet-300/50 hover:bg-violet-400/15 sm:px-5 sm:text-sm">Admin</a>
        </div>
        <div class="grid grid-cols-4 border-t border-blue-light py-2 text-center text-[11px] font-semibold text-zinc-400 md:hidden">
            <a href="{{ route('home') }}" class="rounded-lg py-2 transition hover:bg-white/[.04] hover:text-violet-200 {{ request()->routeIs('home') ? 'text-violet-300' : '' }}">Beranda</a>
            <a href="{{ route('events.index') }}" class="rounded-lg py-2 transition hover:bg-white/[.04] hover:text-violet-200 {{ request()->routeIs('events.*') ? 'text-violet-300' : '' }}">Event</a>
            <a href="{{ route('about') }}" class="rounded-lg py-2 transition hover:bg-white/[.04] hover:text-violet-200 {{ request()->routeIs('about') ? 'text-violet-300' : '' }}">Tentang</a>
            <a href="#kontak" class="rounded-lg py-2 transition hover:bg-white/[.04] hover:text-violet-200">Kontak</a>
        </div>
    </div>
</nav>
@yield('content')
<footer id="kontak" class="mt-20 border-t border-blue-light bg-white py-10">
    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-5 text-sm sm:flex-row sm:items-end sm:justify-between">
        <div>
            <a href="{{ route('home') }}" class="font-extrabold tracking-wide text-zinc-900"><span class="text-violet-400">●</span> CONCERTIFY</a>
            <p class="mt-2 text-zinc-500">Temukan pengalaman live berikutnya.</p>
        </div>
        <div class="text-zinc-500 sm:text-right">
            <p>© {{ date('Y') }} CONCERTIFY</p>
            <p class="mt-1">hello@concertify.local · +62 812 0000 2026</p>
        </div>
    </div>
</footer>
</body>
</html>
