@extends('layouts.admin')
@section('heading','Kelola Kategori Tiket')
@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <a href="{{ route('admin.categories.index') }}" class="text-sm font-semibold text-violet-300 hover:text-violet-200">← Semua Event</a>
        <h1 class="mt-3 text-2xl font-extrabold">{{ $event->name }}</h1>
        <p class="mt-2 text-sm text-zinc-400">Atur kapasitas tiket dan status pendaftaran setiap kategori.</p>
    </div>
    <span class="rounded-full border border-violet-400/20 bg-violet-400/10 px-4 py-2 text-xs font-bold uppercase tracking-wider text-violet-200">Kategori Tiket</span>
</div>
<div class="grid gap-5 lg:grid-cols-3">
    @foreach($categories as $category)
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="rounded-2xl border border-blue-light bg-white p-6">
            @csrf
            @method('PATCH')
            <p class="text-xs font-bold tracking-[.2em] text-violet-300">{{ strtoupper($category->name) }}</p>
            <p class="mt-2 text-sm text-zinc-400">Prefix tiket: <strong class="text-zinc-900">{{ $category->seat_prefix }}</strong></p>
            <div class="mt-5 grid grid-cols-2 gap-3 text-sm">
                <p class="rounded-xl bg-blue-light p-3"><span class="block text-xs text-zinc-500">Terjual</span><strong>{{ $category->sold }}</strong></p>
                <p class="rounded-xl bg-blue-light p-3"><span class="block text-xs text-zinc-500">Tersedia</span><strong>{{ $category->remaining }}</strong></p>
            </div>
            <label class="mt-5 block text-sm"><span class="mb-2 block text-zinc-400">Total kapasitas tiket</span><input name="quota" type="number" min="{{ max(1, $category->sold) }}" value="{{ $category->quota }}" required class="w-full rounded-xl border border-blue-light bg-blue-light px-4 py-3 text-zinc-900"></label>
            <label class="mt-4 flex items-center gap-2 text-sm text-zinc-300"><input type="checkbox" name="is_active" value="1" @checked($category->is_active)> Pendaftaran aktif</label>
            <button class="mt-5 w-full rounded-xl bg-violet-500 py-3 font-bold text-white transition hover:bg-violet-400">Simpan Kategori</button>
        </form>
    @endforeach
</div>
@if($categories->isEmpty())
    <div class="rounded-2xl border border-dashed border-violet-400/30 bg-violet-400/[.03] p-10 text-center">
        <p class="font-bold">Belum ada kategori tiket</p>
        <p class="mt-2 text-sm text-zinc-400">Kategori tiket untuk event ini belum tersedia.</p>
    </div>
@endif
@if($errors->any())<p class="mt-5 text-sm text-red-400">{{ $errors->first() }}</p>@endif
@endsection
