@extends('layouts.admin')
@section('title','Dashboard — CONCERTIFY')
@section('heading','Dashboard')
@section('content')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @foreach([
        ['Total Event', $stats['events'], '◫'],
        ['Total Registrasi', $stats['registrations'], '♙'],
        ['Total Tiket', $stats['tickets'], '▣'],
        ['Seat Tersedia', $stats['seats_available'], '○'],
        ['Seat Terisi', $stats['seats_filled'], '●'],
        ['Pengunjung Check-in', $stats['checkins'], '✓'],
    ] as $item)
        <div class="rounded-2xl border border-blue-light bg-white p-5">
            <div class="flex justify-between text-zinc-500"><span>{{ $item[0] }}</span><span>{{ $item[2] }}</span></div>
            <p class="mt-5 text-2xl font-extrabold">{{ number_format($item[1]) }}</p>
        </div>
    @endforeach
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-[1fr_350px]">
    <div class="rounded-2xl border border-blue-light bg-white p-5">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-bold">Analitik Registrasi</h2>
            <div class="flex items-center gap-1 rounded-xl border border-blue-light p-1" role="group" aria-label="Periode analitik registrasi">
                <button type="button" class="chart-period rounded-lg px-3 py-2 text-xs font-bold transition" data-chart-period="weekly" aria-pressed="true">Mingguan</button>
                <button type="button" class="chart-period rounded-lg px-3 py-2 text-xs font-bold transition" data-chart-period="monthly" aria-pressed="false">Bulanan</button>
            </div>
        </div>
        <p id="registrationChartDescription" class="mb-3 text-xs text-zinc-600">Jumlah registrasi per hari dalam 7 hari terakhir</p>
        <canvas id="registrationChart" height="180"></canvas>
    </div>
    <div class="rounded-2xl border border-blue-light bg-white p-5">
        <h2 class="font-bold">Event Terbaru</h2>
        <div class="mt-5 space-y-4">
            @foreach($recentEvents as $event)
                <div class="border-b border-blue-light pb-4">
                    <p class="font-bold">{{ $event->name }}</p>
                    <p class="mt-1 text-xs text-zinc-500">{{ $event->starts_at->format('d M Y · H:i') }} WIB · {{ ucfirst($event->status) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="mt-6 rounded-2xl border border-blue-light bg-white p-5">
    <h2 class="mb-5 font-bold">Statistik Kategori Seat</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="text-xs text-zinc-500"><tr><th class="pb-3">Event</th><th>Kategori</th><th>Total Seat</th><th>Terisi</th><th>Tersedia</th></tr></thead>
            <tbody>
                @foreach($categoryStats as $category)
                    <tr class="border-t border-blue-light"><td class="py-3">{{ $category->event->name }}</td><td>{{ $category->name }}</td><td>{{ $category->quota }}</td><td>{{ $category->sold }}</td><td>{{ $category->remaining }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 rounded-2xl border border-blue-light bg-white p-5">
    <h2 class="mb-5 font-bold">Registrasi Terbaru</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="text-xs text-zinc-500"><tr><th class="pb-3">Kode</th><th>Pengunjung</th><th>Event</th><th>Kategori</th><th>Tiket</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($recentRegistrations as $registration)
                    <tr class="border-t border-blue-light"><td class="py-4 font-mono">{{ $registration->code }}</td><td>{{ $registration->attendee->name }}</td><td>{{ $registration->event->name }}</td><td>{{ $registration->ticketCategory->name }}</td><td>{{ $registration->quantity }}</td><td>{{ ucfirst($registration->status) }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const chartPeriods = {
    weekly: {
        labels: @json($weeklyRegistrationChart->pluck('label')),
        totals: @json($weeklyRegistrationChart->pluck('total'))
    },
    monthly: {
        labels: @json($monthlyRegistrationChart->pluck('label')),
        totals: @json($monthlyRegistrationChart->pluck('total'))
    }
};
const registrationChart = new Chart(document.getElementById('registrationChart'), {
    type: 'line',
    data: {
        labels: chartPeriods.weekly.labels,
        datasets: [{label: 'Registrasi', data: chartPeriods.weekly.totals, borderColor: '#00ABE4', backgroundColor: 'rgba(0,171,228,.16)', fill: true, tension: .35}]
    },
    options: {plugins: {legend: {display: false}}, scales: {x: {ticks: {color: '#526B7A'}, grid: {display: false}}, y: {ticks: {color: '#526B7A'}, grid: {color: 'rgba(0,171,228,.12)'}}}}
});
document.querySelectorAll('[data-chart-period]').forEach(button => {
    button.addEventListener('click', () => {
        const period = button.dataset.chartPeriod;
        registrationChart.data.labels = chartPeriods[period].labels;
        registrationChart.data.datasets[0].data = chartPeriods[period].totals;
        registrationChart.update();
        document.querySelectorAll('[data-chart-period]').forEach(periodButton => {
            periodButton.setAttribute('aria-pressed', String(periodButton === button));
        });
        document.getElementById('registrationChartDescription').textContent =
            period === 'weekly'
                ? 'Jumlah registrasi per hari dalam 7 hari terakhir'
                : 'Jumlah registrasi per bulan dalam 12 bulan terakhir';
    });
});
</script>
<style>
.chart-period[aria-pressed="true"]{background:#006F95;color:#FFFFFF}
.chart-period[aria-pressed="false"]{background:transparent;color:#3F5B6E}
.chart-period[aria-pressed="false"]:hover{background:#E9F1FA}
</style>
@endsection
