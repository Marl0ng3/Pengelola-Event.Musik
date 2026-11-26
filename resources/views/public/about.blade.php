@extends('layouts.public')
@section('title','Tentang Kami — CONCERTIFY')
@section('content')
<main>
    <section class="relative overflow-hidden border-b border-white/10">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_30%,rgba(0,171,228,.16),transparent_32%),radial-gradient(circle_at_85%_70%,rgba(233,241,250,.85),transparent_28%)]"></div>
        <div class="relative mx-auto max-w-7xl px-5 py-20 md:py-28">
            <p class="text-xs font-bold tracking-[.3em] text-violet-400">TENTANG CONCERTIFY</p>
            <h1 class="mt-5 max-w-3xl text-5xl font-extrabold leading-tight md:text-7xl">
                Menghubungkan musik, komunitas, dan pengalaman.
            </h1>
            <p class="mt-7 max-w-2xl text-lg leading-8 text-zinc-400">
                CONCERTIFY hadir untuk memudahkan siapa pun menemukan event, mendaftar tiket digital, dan menikmati konser pilihan dalam satu tempat.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-16">
        <div class="grid gap-8 md:grid-cols-[1fr_1.4fr]">
            <div>
                <p class="text-xs font-bold tracking-[.25em] text-violet-400">CERITA KAMI</p>
                <h2 class="mt-3 text-3xl font-extrabold">Lebih dari sekadar tiket</h2>
            </div>
            <div class="rounded-3xl border border-blue-light bg-white p-7 md:p-10">
                <p class="leading-8 text-zinc-300">
                    Kami percaya setiap konser adalah momen yang layak dikenang. CONCERTIFY dirancang agar proses pencarian event, registrasi, dan penerimaan e-ticket terasa cepat, aman, dan sederhana.
                </p>
                <p class="mt-5 leading-8 text-zinc-400">
                    Untuk penyelenggara, platform ini membantu mengelola event, kategori tiket, peserta, transaksi, dan penggunaan tiket melalui proses yang terstruktur.
                </p>
            </div>
        </div>

        <div class="mt-10 grid gap-5 md:grid-cols-3">
            <article class="ui-card-enter rounded-2xl border border-violet-400/20 bg-violet-500/[.07] p-7 transition duration-300 hover:-translate-y-1 hover:border-violet-300/40">
                <span class="text-3xl font-extrabold text-violet-200">01</span>
                <h3 class="mt-8 font-bold">Temukan</h3>
                <p class="mt-3 text-sm leading-6 text-zinc-400">Cari event berdasarkan nama, kategori, dan tanggal.</p>
            </article>
            <article class="ui-card-enter rounded-2xl border border-violet-400/20 bg-violet-500/[.05] p-7 transition duration-300 hover:-translate-y-1 hover:border-violet-300/40" style="animation-delay: 80ms">
                <span class="text-3xl font-extrabold text-violet-200">02</span>
                <h3 class="mt-8 font-bold">Daftar</h3>
                <p class="mt-3 text-sm leading-6 text-zinc-400">Isi data peserta dan pilih kategori tiket dengan mudah.</p>
            </article>
            <article class="ui-card-enter rounded-2xl border border-violet-400/20 bg-violet-500/[.04] p-7 transition duration-300 hover:-translate-y-1 hover:border-violet-300/40" style="animation-delay: 160ms">
                <span class="text-3xl font-extrabold text-violet-200">03</span>
                <h3 class="mt-8 font-bold">Nikmati</h3>
                <p class="mt-3 text-sm leading-6 text-zinc-400">Dapatkan e-ticket dengan QR untuk pengalaman masuk yang aman.</p>
            </article>
        </div>

        <div class="mt-12 flex flex-col items-start justify-between gap-6 rounded-3xl border border-violet-300/20 bg-gradient-to-br from-violet-600 to-violet-800 px-7 py-8 shadow-xl shadow-violet-950/25 md:flex-row md:items-center md:px-10">
            <div>
                <p class="text-sm font-bold text-violet-100">SIAP MENJADI BAGIAN PENGALAMAN LIVE?</p>
                <h2 class="mt-2 text-2xl font-extrabold">Temukan event berikutnya di CONCERTIFY.</h2>
            </div>
            <a href="{{ route('events.index') }}" class="shrink-0 rounded-full bg-white px-6 py-3 text-sm font-extrabold text-violet-700 transition hover:-translate-y-0.5 hover:bg-violet-50">Lihat Event</a>
        </div>
    </section>
</main>
@endsection
