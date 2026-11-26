@extends('layouts.admin')
@section('heading','Pengaturan')
@section('content')
<h1 class="text-2xl font-extrabold">Pengaturan Sistem</h1>
<p class="mt-2 text-sm text-zinc-500">Ringkasan konfigurasi yang digunakan CONCERTIFY untuk registrasi dan hari pelaksanaan.</p>
<div class="mt-6 grid gap-5 md:grid-cols-2">
    <section class="rounded-2xl border border-blue-light bg-white p-6">
        <p class="text-xs font-bold tracking-[.2em] text-violet-400">REGISTRASI</p>
        <h2 class="mt-3 text-xl font-bold">Tiket tanpa pembayaran</h2>
        <p class="mt-2 text-sm leading-6 text-zinc-400">Pendaftaran langsung mengalokasikan kategori, seat, dan QR E-Ticket. Kapasitas dapat diatur dari halaman kategori tiap event.</p>
        <a href="{{ route('admin.events') }}" class="mt-5 inline-block text-sm font-bold text-violet-300">Kelola kapasitas event →</a>
    </section>
    <section class="rounded-2xl border border-blue-light bg-white p-6">
        <p class="text-xs font-bold tracking-[.2em] text-violet-400">PENGIRIMAN E-TICKET</p>
        <h2 class="mt-3 text-xl font-bold">Email konfirmasi aktif</h2>
        <p class="mt-2 text-sm leading-6 text-zinc-400">Driver email aplikasi: <strong class="text-zinc-900">{{ $mailDriver }}</strong>. Atur kredensial pengiriman pada konfigurasi deployment, bukan melalui dashboard.</p>
        <a href="{{ route('admin.tickets') }}" class="mt-5 inline-block text-sm font-bold text-violet-300">Kelola dan kirim ulang tiket →</a>
    </section>
    <section class="rounded-2xl border border-blue-light bg-white p-6">
        <p class="text-xs font-bold tracking-[.2em] text-violet-400">CHECK-IN</p>
        <h2 class="mt-3 text-xl font-bold">Scanner khusus petugas</h2>
        <p class="mt-2 text-sm leading-6 text-zinc-400">Tautan scanner dibuat per event dan dapat dinonaktifkan kapan saja.</p>
        <a href="{{ route('admin.scanners') }}" class="mt-5 inline-block text-sm font-bold text-violet-300">Kelola scanner →</a>
    </section>
</div>
@endsection
