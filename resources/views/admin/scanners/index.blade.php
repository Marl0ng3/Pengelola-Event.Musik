@extends('layouts.admin')
@section('heading','Kelola Scanner')
@section('content')
<h1 class="text-2xl font-extrabold">Link Scanner</h1>
@if(session('scanner_url'))
    <div class="mt-5 rounded-xl border border-blue-light bg-white p-4">
        <p class="text-sm text-zinc-400">Link baru (hanya tampil sekali):</p>
        <div class="mt-2 flex gap-2">
            <input id="scannerUrl" readonly value="{{ session('scanner_url') }}" class="min-w-0 flex-1 rounded-lg border border-blue-light bg-blue-light px-3 py-2 text-sm text-zinc-900">
            <button onclick="navigator.clipboard.writeText(document.getElementById('scannerUrl').value)" class="rounded-lg bg-violet-500 px-4 text-white">Salin</button>
        </div>
    </div>
@endif
<div class="mt-6 grid gap-5 md:grid-cols-2">
    @foreach($events as $event)
        <div class="rounded-2xl border border-blue-light bg-white p-5">
            <h2 class="font-bold">{{ $event->name }}</h2>
            <form method="POST" action="{{ route('admin.scanners.generate',$event) }}" class="mt-5 flex gap-2">
                @csrf
                <input type="datetime-local" name="expires_at" class="min-w-0 flex-1 rounded-lg border border-blue-light bg-blue-light px-3 py-2 text-xs text-zinc-900">
                <button class="rounded-lg bg-violet-500 px-4 text-sm font-bold text-white">Generate</button>
            </form>
            <div class="mt-5 space-y-2">
                @foreach($event->scannerLinks as $link)
                    <div class="flex items-center justify-between rounded-lg bg-blue-light px-3 py-2 text-xs">
                        <span>{{ $link->is_active?'Aktif':'Dinonaktifkan' }} · {{ $link->checkIns()->count() }} check-in</span>
                        <form method="POST" action="{{ route('admin.scanners.toggle',$link) }}">
                            @csrf
                            @method('PATCH')
                            <button class="text-violet-400">{{ $link->is_active?'Nonaktifkan':'Aktifkan' }}</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endsection
