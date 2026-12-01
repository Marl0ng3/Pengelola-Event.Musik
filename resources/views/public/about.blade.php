@extends('layouts.public')
@section('title','Tentang Kami — CONCERTIFY')
@section('content')
<main>
    <section class="overflow-hidden border-b border-zinc-300/70 bg-white">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-14 sm:py-20 lg:grid-cols-[1fr_.9fr] lg:py-24">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-[#00ABE4]/20 bg-[#E9F1FA] px-4 py-2 text-xs font-extrabold tracking-[.2em] text-[#006F95]">
                    <span class="h-2 w-2 rounded-full bg-[#00ABE4]"></span>
                    TENTANG CONCERTIFY
                </span>
                <h1 class="mt-6 text-4xl font-extrabold leading-[1.08] tracking-tight text-[#142D3B] sm:text-5xl lg:text-6xl">
                    Musik menyatukan.
                    <span class="mt-2 block text-[#007FA9]">Momen live dimulai di sini.</span>
                </h1>
                <p class="mt-6 max-w-xl text-base leading-7 text-[#526B7A] sm:text-lg sm:leading-8">
                    Kami membantu penonton menemukan event, memilih tiket, dan bersiap menikmati pengalaman live—semua dalam satu tempat.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('events.index') }}" class="group inline-flex items-center justify-center gap-3 rounded-full bg-[#00ABE4] px-6 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-[#006F95]/20 transition duration-300 hover:-translate-y-0.5 hover:bg-[#008BB9]">
                        Jelajahi Event
                        <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">→</span>
                    </a>
                    <a href="#cara-kerja" class="inline-flex items-center justify-center rounded-full border border-[#C7D8E5] bg-white px-6 py-3.5 text-sm font-bold text-[#142D3B] transition hover:border-[#00ABE4]/50 hover:bg-[#E9F1FA]">
                        Kenali cara kerjanya
                    </a>
                </div>
                <div class="mt-9 flex flex-wrap gap-x-6 gap-y-3 border-t border-[#D7E3EC] pt-5 text-sm font-semibold text-[#3F5B6E]">
                    <span class="inline-flex items-center gap-2"><span class="text-[#007FA9]">✓</span> Cari event lebih mudah</span>
                    <span class="inline-flex items-center gap-2"><span class="text-[#007FA9]">✓</span> E-ticket praktis</span>
                </div>
            </div>

            <figure class="ui-card-enter relative mx-auto w-full max-w-[34rem]">
                <div aria-hidden="true" class="absolute -right-3 -top-3 z-0 h-20 w-20 rounded-full border-[8px] border-[#A8F0FF] sm:-right-5 sm:-top-5 sm:h-28 sm:w-28"></div>
                <div class="relative z-10 aspect-[4/5] overflow-hidden rounded-[2rem] border border-[#C7D8E5] bg-[#142D3B] shadow-2xl shadow-[#142D3B]/20">
                    <img src="https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=1400&q=85" alt="Suasana penonton menikmati konser musik secara langsung" class="absolute inset-0 h-full w-full object-cover">
                    <span class="absolute left-5 top-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-[#102634]/80 px-4 py-2 text-[10px] font-extrabold tracking-[.2em] text-white backdrop-blur-md sm:left-7 sm:top-7">
                        <span class="h-2 w-2 rounded-full bg-[#A8F0FF]"></span>
                        LIVE · FEEL · REPEAT
                    </span>
                    <figcaption class="absolute inset-x-4 bottom-4 rounded-2xl border border-white/20 bg-[#102634]/85 p-5 text-white backdrop-blur-md sm:inset-x-6 sm:bottom-6 sm:p-6">
                        <p class="text-xs font-extrabold tracking-[.2em] text-[#A8F0FF]">LEBIH DEKAT DENGAN MUSIK</p>
                        <p class="mt-2 text-lg font-extrabold leading-snug sm:text-2xl">Temukan panggung yang ingin kamu datangi.</p>
                    </figcaption>
                </div>
            </figure>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-16 sm:py-20">
        <div class="grid gap-8 md:grid-cols-[.8fr_1.2fr] md:gap-14">
            <div>
                <p class="text-xs font-extrabold tracking-[.25em] text-[#007FA9]">CERITA KAMI</p>
                <h2 class="mt-3 text-3xl font-extrabold leading-tight text-[#142D3B] sm:text-4xl">Lebih dari sekadar tiket</h2>
            </div>
            <div class="rounded-3xl bg-[#142D3B] p-7 text-white shadow-xl shadow-[#142D3B]/10 sm:p-9">
                <p class="text-base leading-8 text-white/90">
                    Kami percaya setiap konser adalah momen yang layak dikenang. Karena itu, CONCERTIFY dirancang agar proses mencari event, mendaftar, dan menerima e-ticket terasa cepat, aman, dan sederhana.
                </p>
                <p class="mt-5 text-sm leading-7 text-white/70">
                    Penonton dapat fokus menantikan acara, sementara penyelenggara punya cara yang lebih teratur untuk mengelola event, tiket, peserta, dan check-in.
                </p>
                <div class="mt-7 flex flex-wrap gap-2 border-t border-white/15 pt-5">
                    <span class="rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-bold text-white">Untuk penonton</span>
                    <span class="rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-bold text-white">Untuk penyelenggara</span>
                </div>
            </div>
        </div>
    </section>

    <section id="cara-kerja" class="border-y border-[#D7E3EC] bg-white">
        <div class="mx-auto max-w-7xl px-5 py-16 sm:py-20">
            <div class="mb-9 max-w-2xl">
                <p class="text-xs font-extrabold tracking-[.25em] text-[#007FA9]">MUDAH DARI AWAL</p>
                <h2 class="mt-3 text-3xl font-extrabold leading-tight text-[#142D3B] sm:text-4xl">Tiga langkah menuju momen live</h2>
                <p class="mt-3 text-sm leading-6 text-[#526B7A] sm:text-base">Dari menemukan acara sampai siap masuk venue, semuanya dibuat lebih sederhana.</p>
            </div>
            <div class="grid gap-4 md:grid-cols-3">
                <article class="ui-card-enter rounded-2xl border border-[#D7E3EC] bg-[#F7FAFC] p-6 transition duration-300 hover:-translate-y-1 hover:border-[#00ABE4]/50 hover:shadow-xl hover:shadow-[#142D3B]/5 sm:p-7">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-extrabold tracking-[.2em] text-[#007FA9]">01</span>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#E9F1FA] text-[#007FA9]">
                            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
                        </span>
                    </div>
                    <h3 class="mt-6 text-xl font-extrabold text-[#142D3B]">Temukan</h3>
                    <p class="mt-2 text-sm leading-6 text-[#526B7A]">Jelajahi event berdasarkan nama, kategori, dan tanggal.</p>
                </article>
                <article class="ui-card-enter rounded-2xl border border-[#D7E3EC] bg-[#F7FAFC] p-6 transition duration-300 hover:-translate-y-1 hover:border-[#00ABE4]/50 hover:shadow-xl hover:shadow-[#142D3B]/5 sm:p-7" style="animation-delay: 80ms">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-extrabold tracking-[.2em] text-[#007FA9]">02</span>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#E9F1FA] text-[#007FA9]">
                            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7.5A2.5 2.5 0 0 0 6.5 5h11A2.5 2.5 0 0 0 20 7.5v9a2.5 2.5 0 0 0-2.5 2.5h-11A2.5 2.5 0 0 0 4 16.5z"/><path d="M15 5v14M8 9h3M8 13h3"/></svg>
                        </span>
                    </div>
                    <h3 class="mt-6 text-xl font-extrabold text-[#142D3B]">Amankan tiket</h3>
                    <p class="mt-2 text-sm leading-6 text-[#526B7A]">Pilih kategori yang sesuai dan dapatkan e-ticket digital.</p>
                </article>
                <article class="ui-card-enter rounded-2xl border border-[#D7E3EC] bg-[#F7FAFC] p-6 transition duration-300 hover:-translate-y-1 hover:border-[#00ABE4]/50 hover:shadow-xl hover:shadow-[#142D3B]/5 sm:p-7" style="animation-delay: 160ms">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-extrabold tracking-[.2em] text-[#007FA9]">03</span>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#E9F1FA] text-[#007FA9]">
                            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 10v4m4-8v12m4-15v18m4-12v6m4-9v12"/></svg>
                        </span>
                    </div>
                    <h3 class="mt-6 text-xl font-extrabold text-[#142D3B]">Nikmati momen</h3>
                    <p class="mt-2 text-sm leading-6 text-[#526B7A]">Tunjukkan QR e-ticket saat check-in dan nikmati acaranya.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-16 sm:py-20">
        <div class="relative overflow-hidden rounded-[2rem] bg-[#102634] px-7 py-9 text-white sm:px-10 sm:py-12 lg:px-14">
            <div class="relative z-10 flex flex-col items-start justify-between gap-7 md:flex-row md:items-center">
                <div class="max-w-2xl">
                    <p class="text-xs font-extrabold tracking-[.25em] text-[#A8F0FF]">PANGGUNG BERIKUTNYA MENUNGGUMU</p>
                    <h2 class="mt-3 text-2xl font-extrabold leading-tight sm:text-3xl">Temukan pengalaman live favoritmu.</h2>
                    <p class="mt-3 text-sm leading-6 text-white/75">Jelajahi event dan mulai rencanakan momen yang ingin kamu kenang.</p>
                </div>
                <a href="{{ route('events.index') }}" class="group inline-flex shrink-0 items-center gap-3 rounded-full bg-[#00ABE4] px-6 py-3.5 text-sm font-extrabold text-white transition hover:bg-[#008BB9]">
                    Lihat semua event
                    <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">→</span>
                </a>
            </div>
            <svg aria-hidden="true" class="pointer-events-none absolute -bottom-12 -right-8 h-48 w-64 text-[#A8F0FF]/10 sm:h-64 sm:w-80" viewBox="0 0 320 220" fill="none">
                <path d="M5 110h22l12-38 20 76 20-112 22 148 20-100 20 52 18-30 20 14 18-42 20 70 18-38 20 20h40" stroke="currentColor" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </section>
</main>
@endsection
