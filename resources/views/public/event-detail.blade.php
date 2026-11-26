@extends('layouts.public')
@section('title',$event->name.' — CONCERTIFY')
@section('content')
<main class="mx-auto max-w-7xl px-5 py-10 md:py-16">
    <div class="grid items-stretch gap-8 lg:grid-cols-[.9fr_1.1fr] lg:gap-12">
        <div class="group relative isolate flex min-h-[340px] flex-col justify-between overflow-hidden rounded-3xl border border-violet-200/15 bg-gradient-to-br from-violet-700 via-violet-950 to-ink p-6 shadow-2xl shadow-violet-950/20 sm:p-8 lg:min-h-[480px]">
            @if($event->poster)
                <img src="{{ asset('storage/'.$event->poster) }}" alt="" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
            @else
                <div aria-hidden="true" class="absolute inset-0 overflow-hidden">
                    <div class="absolute -right-12 top-10 h-64 w-64 rounded-full border border-violet-100/15"></div>
                    <div class="absolute -right-2 top-20 h-48 w-48 rounded-full border border-violet-100/10"></div>
                    <div class="absolute bottom-8 left-1/4 h-40 w-40 rounded-full bg-violet-400/20 blur-3xl"></div>
                </div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/25 to-violet-950/10"></div>
            <span class="relative w-fit rounded-full border border-white/15 bg-black/25 px-4 py-2 text-xs font-bold tracking-wide text-white backdrop-blur-md">{{ strtoupper($event->category) }}</span>
            <div class="relative">
                <p class="text-sm font-semibold text-violet-200">{{ $event->organizer }}</p>
                <h1 class="mt-3 text-4xl font-extrabold leading-tight sm:text-5xl">{{ $event->name }}</h1>
                <p class="mt-4 text-sm text-zinc-300">{{ $event->starts_at->format('d M Y · H:i') }} WIB</p>
            </div>
        </div>
        <div class="flex flex-col justify-center py-2">
            <p class="text-xs font-extrabold tracking-[.25em] text-violet-300">DETAIL EVENT</p>
            <h2 class="mt-3 text-2xl font-extrabold sm:text-3xl">Semua yang perlu kamu tahu.</h2>
            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                <div class="rounded-xl border border-blue-light bg-white p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-zinc-500">Tanggal & waktu</p>
                    <p class="mt-2 text-sm font-semibold text-zinc-100">{{ $event->starts_at->format('l, d F Y · H:i') }} WIB</p>
                </div>
                <div class="rounded-xl border border-blue-light bg-white p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-zinc-500">Lokasi</p>
                    <p class="mt-2 text-sm font-semibold text-zinc-100">{{ $event->location }}</p>
                </div>
            </div>
            <div class="mt-6 border-t border-blue-light pt-6">
                <h2 class="text-lg font-extrabold">Tentang Event</h2>
                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-zinc-400">{{ $event->description }}</p>
            </div>
        </div>
    </div>

    <section class="mt-14">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold tracking-[.25em] text-violet-300">PILIH KATEGORI</p>
                <h2 class="mt-2 text-3xl font-extrabold sm:text-4xl">Pilih seat Anda</h2>
            </div>
            <p data-seat-update-status role="status" aria-live="polite" class="rounded-full border border-violet-400/15 bg-violet-400/[.05] px-3 py-1.5 text-xs text-zinc-400">Memperbarui ketersediaan seat otomatis...</p>
        </div>
        <div class="mt-6 grid gap-5 md:grid-cols-3">
            @foreach($event->ticketCategories as $category)
                @php($availability = $category->quota > 0 ? (int) round($category->remaining / $category->quota * 100) : 0)
                <article data-seat-category="{{ $category->id }}" style="animation-delay: {{ min($loop->index * 70, 350) }}ms" class="ui-card-enter group rounded-2xl border border-blue-light bg-white p-5 transition duration-300 hover:-translate-y-1 hover:border-violet-400/30 hover:shadow-xl hover:shadow-violet-950/20 sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-extrabold tracking-[.2em] text-violet-300">{{ strtoupper($category->name) }}</p>
                            <p class="mt-2 text-sm text-zinc-400">Kode seat diawali {{ $category->seat_prefix }}</p>
                        </div>
                        <span data-seat-badge @if($category->remaining > 0) hidden @endif class="rounded-full border border-red-400/20 bg-red-500/10 px-3 py-1 text-[10px] font-extrabold tracking-wide text-red-300">SOLD OUT</span>
                    </div>
                    <div class="mt-6 flex justify-between text-sm">
                        <span class="text-zinc-400">Seat tersedia</span>
                        <strong><span data-seat-available>{{ $category->remaining }}</span> / <span data-seat-quota>{{ $category->quota }}</span></strong>
                    </div>
                    <div class="mt-2 flex justify-between text-sm">
                        <span class="text-zinc-400">Seat terisi</span>
                        <strong data-seat-filled>{{ $category->sold }}</strong>
                    </div>
                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/[.08]">
                        <div data-seat-progress class="h-full rounded-full bg-gradient-to-r from-violet-500 to-violet-300 transition-[width] duration-500 ease-out" style="width: {{ $availability }}%"></div>
                    </div>
                    <p class="mt-2 text-right text-xs text-zinc-500"><span data-seat-percent>{{ $availability }}</span>% tersedia</p>
                    <a data-seat-register @if($category->remaining === 0) hidden @else href="{{ route('registrations.create', [$event->slug, $category->id]) }}" @endif class="mt-6 block rounded-xl bg-violet-500 px-4 py-3 text-center text-sm font-extrabold text-white shadow-lg shadow-violet-950/20 transition duration-200 hover:-translate-y-0.5 hover:bg-violet-400">Daftar Sekarang <span aria-hidden="true">→</span></a>
                    <button data-seat-sold-out @if($category->remaining > 0) hidden @endif disabled class="mt-6 w-full cursor-not-allowed rounded-xl bg-white/[.06] px-4 py-3 text-sm font-bold text-zinc-500">SOLD OUT</button>
                    <button data-seat-closed hidden disabled class="mt-6 w-full cursor-not-allowed rounded-xl bg-white/[.06] px-4 py-3 text-sm font-bold text-zinc-500">PENDAFTARAN DITUTUP</button>
                </article>
            @endforeach
        </div>
    </section>
</main>
<script>
const availabilityUrl = @json(route('events.availability', $event->slug));
let updatingAvailability = false;

async function updateSeatAvailability() {
    if (updatingAvailability || document.hidden) return;
    updatingAvailability = true;

    try {
        const response = await fetch(availabilityUrl, {
            headers: {'Accept': 'application/json'},
            cache: 'no-store'
        });
        if (!response.ok) throw new Error(`Seat availability request failed: ${response.status}`);

        const data = await response.json();
        for (const category of data.categories) {
            const card = document.querySelector(`[data-seat-category="${category.id}"]`);
            if (!card) continue;

            card.querySelector('[data-seat-available]').textContent = category.available;
            card.querySelector('[data-seat-quota]').textContent = category.quota;
            card.querySelector('[data-seat-filled]').textContent = category.filled;
            card.querySelector('[data-seat-percent]').textContent = category.percent;
            card.querySelector('[data-seat-progress]').style.width = `${category.percent}%`;

            const soldOut = category.active && category.available === 0;
            const closed = !category.active;
            const badge = card.querySelector('[data-seat-badge]');
            badge.hidden = !soldOut;
            badge.textContent = soldOut ? 'SOLD OUT' : '';
            const registerLink = card.querySelector('[data-seat-register]');
            registerLink.hidden = soldOut || closed;
            if (!soldOut && !closed) registerLink.href = category.registration_url;
            card.querySelector('[data-seat-sold-out]').hidden = !soldOut;
            card.querySelector('[data-seat-closed]').hidden = !closed;
        }

        document.querySelector('[data-seat-update-status]').textContent =
            `Diperbarui ${new Date().toLocaleTimeString('id-ID')}`;
    } catch (error) {
        document.querySelector('[data-seat-update-status]').textContent =
            'Pembaruan gagal. Menampilkan data terakhir yang tersedia.';
        console.error('Gagal memperbarui ketersediaan seat.', error);
    } finally {
        updatingAvailability = false;
    }
}

updateSeatAvailability();
setInterval(updateSeatAvailability, 3000);
document.addEventListener('visibilitychange', () => {
    if (!document.hidden) updateSeatAvailability();
});
</script>
<style>
[data-seat-category] [hidden] { display: none !important; }
</style>
@endsection
