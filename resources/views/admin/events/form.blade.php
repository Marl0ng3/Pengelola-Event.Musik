@extends('layouts.admin')
@section('heading',isset($event->id)?'Edit Event':'Tambah Event')
@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ isset($event->id)?route('admin.events.update',$event):route('admin.events.store') }}" class="max-w-3xl space-y-5">
    @csrf
    @if(isset($event->id))@method('PUT')@endif
    <div class="grid gap-5 md:grid-cols-2">
        <label><span class="mb-2 block text-sm text-zinc-400">Nama Event</span><input name="name" value="{{ old('name',$event->name) }}" required class="w-full rounded-xl border border-blue-light bg-white px-4 py-3 text-zinc-900"></label>
        <label><span class="mb-2 block text-sm text-zinc-400">Penyelenggara</span><input name="organizer" value="{{ old('organizer',$event->organizer) }}" required class="w-full rounded-xl border border-blue-light bg-white px-4 py-3 text-zinc-900"></label>
    </div>
    <label class="block"><span class="mb-2 block text-sm text-zinc-400">Deskripsi</span><textarea name="description" rows="5" required class="w-full rounded-xl border border-blue-light bg-white px-4 py-3 text-zinc-900">{{ old('description',$event->description) }}</textarea></label>
    <div class="grid gap-5 md:grid-cols-2">
        <label><span class="mb-2 block text-sm text-zinc-400">Lokasi</span><input name="location" value="{{ old('location',$event->location) }}" required class="w-full rounded-xl border border-blue-light bg-white px-4 py-3 text-zinc-900"></label>
        <label><span class="mb-2 block text-sm text-zinc-400">Kategori</span><input name="category" value="{{ old('category',$event->category) }}" required class="w-full rounded-xl border border-blue-light bg-white px-4 py-3 text-zinc-900"></label>
    </div>
    <div class="grid gap-5 md:grid-cols-3">
        <label><span class="mb-2 block text-sm text-zinc-400">Mulai (WIB)</span><input type="datetime-local" name="starts_at" value="{{ old('starts_at',isset($event->starts_at)?$event->starts_at->format('Y-m-d\TH:i'):'') }}" required class="w-full rounded-xl border border-blue-light bg-white px-4 py-3 text-zinc-900"></label>
        <label><span class="mb-2 block text-sm text-zinc-400">Selesai (WIB)</span><input type="datetime-local" name="ends_at" value="{{ old('ends_at',isset($event->ends_at)&&$event->ends_at?$event->ends_at->format('Y-m-d\TH:i'):'') }}" class="w-full rounded-xl border border-blue-light bg-white px-4 py-3 text-zinc-900"></label>
        <label><span class="mb-2 block text-sm text-zinc-400">Status</span><select name="status" class="w-full rounded-xl border border-blue-light bg-white px-4 py-3 text-zinc-900">@foreach(['draft','published','ongoing','completed','cancelled'] as $status)<option value="{{ $status }}" @selected(old('status',$event->status)===$status)>{{ ucfirst($status) }}</option>@endforeach</select></label>
    </div>
    <label><span class="mb-2 block text-sm text-zinc-400">Poster</span><input type="file" name="poster" accept="image/*" class="w-full"></label>
    @if($errors->any())<p class="text-sm text-red-400">{{ $errors->first() }}</p>@endif
    <button class="rounded-xl bg-violet-500 px-6 py-3 font-bold text-white">Simpan Event</button>
</form>
@endsection
