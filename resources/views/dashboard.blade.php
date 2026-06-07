@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php
    // Helper kecil untuk format Rupiah agar view tetap ringkas.
    $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
@endphp

{{-- ===================== KARTU RINGKASAN ===================== --}}
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

    {{-- Saldo total --}}
    <div class="card relative overflow-hidden p-5">
        {{-- aksen glow di pojok --}}
        <div class="pointer-events-none absolute -right-8 -top-8 h-28 w-28 rounded-full bg-brand/20 blur-2xl"></div>
        <p class="text-sm text-mute">Saldo Total</p>
        <p class="amount mt-2 text-3xl font-bold {{ $balance >= 0 ? 'text-zinc-50' : 'text-rose-400' }}">
            {{ $rp($balance) }}
        </p>
        <p class="mt-1 text-xs text-mute">Akumulasi seluruh pemasukan − pengeluaran</p>
    </div>

    {{-- Pemasukan bulan ini --}}
    <div class="card p-5">
        <div class="flex items-center gap-2 text-sm text-mute">
            <span class="grid h-7 w-7 place-items-center rounded-lg bg-emerald-500/15 text-emerald-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
            </span>
            Pemasukan Bulan Ini
        </div>
        <p class="amount mt-2 text-2xl font-bold text-emerald-400">{{ $rp($monthIncome) }}</p>
    </div>

    {{-- Pengeluaran bulan ini --}}
    <div class="card p-5">
        <div class="flex items-center gap-2 text-sm text-mute">
            <span class="grid h-7 w-7 place-items-center rounded-lg bg-rose-500/15 text-rose-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </span>
            Pengeluaran Bulan Ini
        </div>
        <p class="amount mt-2 text-2xl font-bold text-rose-400">{{ $rp($monthExpense) }}</p>
    </div>
</div>

{{-- ===================== GRAFIK ===================== --}}
<div class="mt-6 grid gap-4 lg:grid-cols-3">

    {{-- Chart batang: tren 6 bulan --}}
    <div class="card p-5 lg:col-span-2">
        <h3 class="font-display font-semibold">Arus Kas 6 Bulan Terakhir</h3>
        <p class="mb-4 text-xs text-mute">Perbandingan pemasukan vs pengeluaran</p>
        <div class="h-72"><canvas id="cashflowChart"></canvas></div>
    </div>

    {{-- Chart donat: komposisi pengeluaran --}}
    <div class="card p-5">
        <h3 class="font-display font-semibold">Pengeluaran per Kategori</h3>
        <p class="mb-4 text-xs text-mute">Bulan ini</p>
        @if ($expenseByCategory->isEmpty())
            <div class="grid h-64 place-items-center text-sm text-mute">Belum ada pengeluaran bulan ini.</div>
        @else
            <div class="h-64"><canvas id="categoryChart"></canvas></div>
        @endif
    </div>
</div>

{{-- ===================== TRANSAKSI TERBARU ===================== --}}
<div class="card mt-6 overflow-hidden">
    <div class="flex items-center justify-between border-b border-line p-5">
        <h3 class="font-display font-semibold">Transaksi Terbaru</h3>
        <a href="{{ route('transactions.index') }}" class="text-sm font-medium text-brand hover:underline">Lihat semua →</a>
    </div>

    @forelse ($recentTransactions as $trx)
        <div class="flex items-center gap-4 border-b border-line/60 px-5 py-3.5 last:border-0">
            <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background: {{ $trx->category->color }}"></span>
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-medium">{{ $trx->title }}</p>
                <p class="text-xs text-mute">{{ $trx->category->name }} · {{ $trx->transaction_date->translatedFormat('d M Y') }}</p>
            </div>
            <span class="amount text-sm font-semibold {{ $trx->category->type === 'income' ? 'text-emerald-400' : 'text-rose-400' }}">
                {{ $trx->category->type === 'income' ? '+' : '−' }}{{ $rp($trx->amount) }}
            </span>
        </div>
    @empty
        <div class="grid place-items-center py-12 text-sm text-mute">Belum ada transaksi.</div>
    @endforelse
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    // Data dari controller, sudah di-encode otomatis & aman (escaping ditangani Blade).
    const labels  = @json($monthlyLabels);
    const income  = @json($monthlyIncome);
    const expense = @json($monthlyExpense);

    // Default warna teks chart agar cocok dengan tema gelap.
    Chart.defaults.color = '#8A93A2';
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    const grid = { color: 'rgba(255,255,255,.05)' };

    // 1) Chart batang arus kas
    new Chart(document.getElementById('cashflowChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [
                { label: 'Pemasukan',   data: income,  backgroundColor: '#34D399', borderRadius: 6, maxBarThickness: 22 },
                { label: 'Pengeluaran', data: expense, backgroundColor: '#FB7185', borderRadius: 6, maxBarThickness: 22 },
            ],
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { labels: { usePointStyle: true, boxWidth: 8 } } },
            scales: {
                x: { grid: { display: false } },
                y: { grid, ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') } },
            },
        },
    });

    // 2) Chart donat komposisi pengeluaran (hanya bila ada data)
    @if ($expenseByCategory->isNotEmpty())
    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: @json($expenseByCategory->pluck('name')),
            datasets: [{
                data: @json($expenseByCategory->pluck('total')),
                backgroundColor: @json($expenseByCategory->pluck('color')),
                borderColor: '#12151B', borderWidth: 3,
            }],
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '62%',
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 14 } } },
        },
    });
    @endif
</script>
@endpush
@endsection