@extends('layouts.admin')
@section('heading','Kelola Kategori Tiket')
@section('content')
<div class="mb-8">
    <p class="text-xs font-extrabold uppercase tracking-[.25em] text-violet-300">Pengaturan Tiket</p>
    <h1 class="mt-2 text-3xl font-extrabold">Kelola Kategori Tiket</h1>
    <p class="mt-2 max-w-2xl text-sm text-zinc-400">Pilih event untuk mengatur kapasitas dan status pendaftaran setiap kategori tiket.</p>
</div>

<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
    @forelse($events as $event)
        <a href="{{ route('admin.categories', $event) }}" class="group rounded-2xl border border-blue-light bg-white p-6 transition hover:-translate-y-1 hover:border-violet-300/50 hover:bg-blue-light">
            <div class="flex items-start justify-between gap-4">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-400/15 text-xl text-violet-200">▤</span>
                <span class="rounded-full border border-blue-light px-3 py-1 text-xs text-zinc-300">{{ ucfirst($event->status) }}</span>
            </div>
            <h2 class="mt-5 text-lg font-extrabold group-hover:text-violet-200">{{ $event->name }}</h2>
            <p class="mt-1 text-sm text-zinc-400">{{ $event->starts_at->format('d M Y · H:i') }} WIB · {{ $event->location }}</p>
            <div class="mt-6 flex items-end justify-between border-t border-blue-light pt-4">
                <p class="text-sm text-zinc-400"><strong class="text-zinc-900">{{ $event->ticket_categories_count }}</strong> kategori tiket</p>
                <span class="text-sm font-bold text-violet-300">Atur kategori <span aria-hidden="true">→</span></span>
            </div>
        </a>
    @empty
        <div class="rounded-2xl border border-dashed border-violet-400/30 bg-violet-400/[.03] p-10 text-center md:col-span-2 xl:col-span-3">
            <p class="font-bold">Belum ada event</p>
            <p class="mt-2 text-sm text-zinc-400">Tambahkan event terlebih dahulu sebelum mengelola kategori tiket.</p>
            <a href="{{ route('admin.events.create') }}" class="mt-5 inline-flex rounded-xl bg-violet-500 px-5 py-3 text-sm font-bold">+ Tambah Event</a>
        </div>
    @endforelse
</div>

<div class="mt-6">{{ $events->links() }}</div>
@endsection
