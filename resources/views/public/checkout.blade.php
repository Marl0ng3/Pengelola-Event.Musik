@extends('layouts.public')
@section('title','Registrasi Tiket — CONCERTIFY')
@section('content')
<main class="mx-auto max-w-6xl px-5 py-10 sm:py-14">
    <a href="{{ route('events.show', $event->slug) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-violet-300 transition hover:text-violet-200"><span aria-hidden="true">←</span> Kembali ke event</a>
    <div class="mt-5 max-w-2xl">
        <p class="text-xs font-extrabold tracking-[.24em] text-violet-300">AMANKAN TEMPATMU</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Registrasi Tiket</h1>
        <p class="mt-2 text-sm leading-6 text-zinc-400">Lengkapi detail pengunjung. E-ticket akan dikirim ke email setelah registrasi berhasil.</p>
    </div>

    @if($errors->any())
        <div role="alert" class="mt-6 rounded-xl border border-red-400/20 bg-red-400/[.06] p-4 text-sm text-red-300">{{ $errors->first() }}</div>
    @endif

    <div class="mt-8 grid items-start gap-6 lg:grid-cols-[1fr_380px] lg:gap-8">
        <form method="POST" action="{{ route('registrations.store', $event->slug) }}" class="rounded-2xl border border-blue-light bg-white p-5 shadow-xl shadow-black/10 sm:p-7">
            @csrf
            <input type="hidden" name="ticket_category_id" value="{{ $category->id }}">
            <div class="mb-6 flex items-center gap-3 border-b border-blue-light pb-5">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-400/10 text-violet-200">01</span>
                <div>
                    <h2 class="font-extrabold">Data pengunjung</h2>
                    <p class="mt-1 text-xs text-zinc-500">Pastikan informasi yang dimasukkan sudah benar.</p>
                </div>
            </div>
            <div class="space-y-5">
                <label class="block">
                    <span class="mb-2 block text-sm font-semibold text-zinc-300">Nama lengkap</span>
                    <input name="name" value="{{ old('name') }}" autocomplete="name" required placeholder="Nama sesuai identitas" class="w-full rounded-xl border border-blue-light bg-blue-light px-4 py-3 text-sm text-zinc-900 outline-none transition focus:border-violet-400/50 focus:ring-4 focus:ring-violet-500/10">
                </label>
                <label class="block">
                    <span class="mb-2 block text-sm font-semibold text-zinc-300">Email aktif</span>
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required placeholder="nama@email.com" class="w-full rounded-xl border border-blue-light bg-blue-light px-4 py-3 text-sm text-zinc-900 outline-none transition focus:border-violet-400/50 focus:ring-4 focus:ring-violet-500/10">
                    <span class="mt-2 block text-xs text-zinc-500">E-ticket akan dikirim ke alamat email ini.</span>
                </label>
                <label class="block">
                    <span class="mb-2 block text-sm font-semibold text-zinc-300">Nomor WhatsApp</span>
                    <input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="+628123456789" required class="w-full rounded-xl border border-blue-light bg-blue-light px-4 py-3 text-sm text-zinc-900 outline-none transition focus:border-violet-400/50 focus:ring-4 focus:ring-violet-500/10">
                </label>
                <label class="block">
                    <span class="mb-2 block text-sm font-semibold text-zinc-300">Jumlah tiket</span>
                    <input id="qty" type="number" name="quantity" value="{{ old('quantity',1) }}" min="1" max="{{ min(10, $category->remaining) }}" required class="w-full rounded-xl border border-blue-light bg-blue-light px-4 py-3 text-sm text-zinc-900 outline-none transition focus:border-violet-400/50 focus:ring-4 focus:ring-violet-500/10">
                    <span class="mt-2 block text-xs text-zinc-600">Maksimal 10 tiket per email untuk satu event. Seat tersedia: {{ $category->remaining }}.</span>
                </label>
            </div>
            <button class="mt-7 w-full rounded-xl bg-violet-500 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-violet-950/30 transition duration-200 hover:-translate-y-0.5 hover:bg-violet-400">Konfirmasi Registrasi <span class="ml-1" aria-hidden="true">→</span></button>
        </form>

        <aside class="relative isolate overflow-hidden rounded-2xl border border-violet-300/15 bg-gradient-to-br from-violet-500/[.12] via-ink to-ink p-5 sm:p-6 lg:sticky lg:top-28">
            <div aria-hidden="true" class="pointer-events-none absolute -right-14 -top-20 -z-10 h-48 w-48 rounded-full bg-violet-500/15 blur-3xl"></div>
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-400/10 text-violet-200">▤</span>
                <div>
                    <p class="text-[11px] font-extrabold tracking-[.18em] text-violet-200">RINGKASAN</p>
                    <p class="mt-1 text-xs text-zinc-400">Periksa pilihan tiketmu</p>
                </div>
            </div>
            <h2 class="mt-6 text-xl font-extrabold leading-snug">{{ $event->name }}</h2>
            <p class="mt-2 text-sm text-zinc-400">{{ $event->starts_at->format('d M Y · H:i') }} WIB · {{ $event->location }}</p>
            <div class="mt-6 space-y-4 border-t border-blue-light pt-5 text-sm">
                <div class="flex items-center justify-between gap-4"><span class="text-zinc-500">Kategori</span><strong class="text-right">{{ $category->name }}</strong></div>
                <div class="flex items-center justify-between gap-4"><span class="text-zinc-500">Seat tersedia</span><strong>{{ $category->remaining }} / {{ $category->quota }}</strong></div>
                <div class="flex items-center justify-between gap-4 border-t border-blue-light pt-4"><span class="text-zinc-400">Jumlah</span><strong id="count" class="text-violet-200">{{ old('quantity',1) }} tiket</strong></div>
            </div>
            <div class="mt-6 rounded-xl border border-violet-300/10 bg-violet-400/[.06] p-4">
                <p class="text-sm font-bold text-violet-100">E-ticket digital</p>
                <p class="mt-1 text-xs leading-5 text-zinc-400">Seat unik dan QR E-Ticket dibuat otomatis untuk setiap tiket.</p>
            </div>
        </aside>
    </div>
</section>
<script>
const qty = document.getElementById('qty');
qty?.addEventListener('input', () => {
    const count = document.getElementById('count');
    count.textContent = `${qty.value || 0} tiket`;
});
</script>
@endsection
