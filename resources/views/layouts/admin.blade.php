<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','Admin — CONCERTIFY')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('concertify-mark.svg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-blue-light text-zinc-900" style="font-family:'Manrope',sans-serif">
<div class="flex min-h-screen">
    <aside class="fixed inset-y-0 left-0 z-40 w-64 border-r border-blue-light bg-white p-5 max-md:hidden">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            <img src="{{ asset('concertify-mark.svg') }}" alt="" class="h-10 w-10">
            <span class="flex flex-col">
                <span class="text-sm font-extrabold tracking-[.13em] text-zinc-900">CONCERTIFY</span>
                <span class="mt-0.5 text-[9px] font-bold tracking-[.18em] text-bright-blue">EVENT MANAGER</span>
            </span>
        </a>
        <nav class="mt-10 space-y-2 text-sm text-zinc-400">
            <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-4 py-3 transition hover:bg-blue-light {{ request()->routeIs('admin.dashboard') ? 'bg-blue-light text-bright-blue' : '' }}">⌂ Dashboard</a>
            <a href="{{ route('admin.events') }}" class="block rounded-lg px-4 py-3 transition hover:bg-blue-light {{ request()->routeIs('admin.events*') ? 'bg-blue-light text-bright-blue' : '' }}">◫ Kelola Event</a>
            <a href="{{ route('admin.categories.index') }}" class="block rounded-lg px-4 py-3 transition hover:bg-blue-light {{ request()->routeIs('admin.categories*') ? 'bg-blue-light text-bright-blue' : '' }}">▤ Kelola Kategori Tiket</a>
            <a href="{{ route('admin.registrations') }}" class="block rounded-lg px-4 py-3 transition hover:bg-blue-light {{ request()->routeIs('admin.registrations*') ? 'bg-blue-light text-bright-blue' : '' }}">♙ Data Registrasi</a>
            <a href="{{ route('admin.tickets') }}" class="block rounded-lg px-4 py-3 transition hover:bg-blue-light {{ request()->routeIs('admin.tickets*') ? 'bg-blue-light text-bright-blue' : '' }}">▣ Data E-Ticket</a>
            <a href="{{ route('admin.scanners') }}" class="block rounded-lg px-4 py-3 transition hover:bg-blue-light {{ request()->routeIs('admin.scanners*') ? 'bg-blue-light text-bright-blue' : '' }}">◉ Kelola Scanner</a>
            <a href="{{ route('admin.check-ins') }}" class="block rounded-lg px-4 py-3 transition hover:bg-blue-light {{ request()->routeIs('admin.check-ins*') ? 'bg-blue-light text-bright-blue' : '' }}">✓ Laporan Check-in</a>
            <a href="{{ route('admin.attendees') }}" class="block rounded-lg px-4 py-3 transition hover:bg-blue-light {{ request()->routeIs('admin.attendees*') ? 'bg-blue-light text-bright-blue' : '' }}">♧ Pengunjung</a>
            <a href="{{ route('admin.settings') }}" class="block rounded-lg px-4 py-3 transition hover:bg-blue-light {{ request()->routeIs('admin.settings*') ? 'bg-blue-light text-bright-blue' : '' }}">⚙ Pengaturan</a>
        </nav>
    </aside>
    <main class="w-full md:ml-64">
        <header class="flex h-20 items-center justify-between border-b border-blue-light bg-white px-5 md:px-8">
            <h1 class="font-bold">@yield('heading','Dashboard')</h1>
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-sm text-zinc-500">Lihat Website</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-lg border border-blue-light px-4 py-2 text-sm transition hover:bg-blue-light">Keluar</button></form>
            </div>
        </header>
        <div class="p-5 md:p-8">
            @if(session('success'))<div class="mb-5 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="mb-5 rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-300">{{ $errors->first() }}</div>@endif
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>
</div>
</body>
</html>
