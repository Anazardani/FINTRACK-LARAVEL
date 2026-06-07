@extends('layouts.app')
@section('title', 'Panel Admin')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.'); @endphp

<div class="mb-5">
    <h2 class="font-display text-xl font-bold">Panel Admin</h2>
    <p class="text-sm text-mute">Ringkasan & pengelolaan seluruh sistem.</p>
</div>

{{-- ===================== KARTU STATISTIK ===================== --}}
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    <div class="card p-5">
        <p class="text-sm text-mute">Total Pengguna</p>
        <p class="amount mt-2 text-3xl font-bold">{{ $totalUsers }}</p>
        <p class="mt-1 text-xs text-mute">{{ $totalAdmins }} di antaranya admin</p>
    </div>
    <div class="card p-5">
        <p class="text-sm text-mute">Total Transaksi</p>
        <p class="amount mt-2 text-3xl font-bold">{{ $totalTrx }}</p>
        <p class="mt-1 text-xs text-mute">seluruh pengguna</p>
    </div>
    <div class="card p-5">
        <p class="text-sm text-mute">Saldo Bersih Sistem</p>
        <p class="amount mt-2 text-3xl font-bold {{ ($totalIncome - $totalExpense) >= 0 ? 'text-zinc-50' : 'text-rose-400' }}">
            {{ $rp($totalIncome - $totalExpense) }}
        </p>
        <p class="mt-1 text-xs text-mute">pemasukan − pengeluaran semua user</p>
    </div>
    <div class="card p-5">
        <p class="text-sm text-mute">Total Pemasukan (semua user)</p>
        <p class="amount mt-2 text-2xl font-bold text-emerald-400">{{ $rp($totalIncome) }}</p>
    </div>
    <div class="card p-5">
        <p class="text-sm text-mute">Total Pengeluaran (semua user)</p>
        <p class="amount mt-2 text-2xl font-bold text-rose-400">{{ $rp($totalExpense) }}</p>
    </div>
</div>

<div class="mt-6 grid gap-4 lg:grid-cols-2">
    {{-- ===================== PENGGUNA TERBARU ===================== --}}
    <div class="card overflow-hidden">
        <div class="flex items-center justify-between border-b border-line p-5">
            <h3 class="font-display font-semibold">Pengguna Terbaru</h3>
            <a href="{{ route('admin.users') }}" class="text-sm font-medium text-brand hover:underline">Kelola semua →</a>
        </div>
        @forelse ($recentUsers as $u)
            <div class="flex items-center gap-3 border-b border-line/60 px-5 py-3.5 last:border-0">
                <div class="grid h-9 w-9 place-items-center rounded-full bg-surface-2 text-sm font-semibold text-brand">
                    {{ strtoupper(substr($u->name, 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium">{{ $u->name }}</p>
                    <p class="truncate text-xs text-mute">{{ $u->email }}</p>
                </div>
                @if ($u->is_admin)
                    <span class="rounded-full bg-violet-500/15 px-2 py-0.5 text-xs text-violet-300">Admin</span>
                @endif
                <span class="text-xs text-mute">{{ $u->transactions_count }} trx</span>
            </div>
        @empty
            <div class="py-10 text-center text-sm text-mute">Belum ada pengguna.</div>
        @endforelse
    </div>

    {{-- ===================== TRANSAKSI TERBARU ===================== --}}
    <div class="card overflow-hidden">
        <div class="flex items-center justify-between border-b border-line p-5">
            <h3 class="font-display font-semibold">Transaksi Terbaru</h3>
            <a href="{{ route('admin.transactions') }}" class="text-sm font-medium text-brand hover:underline">Lihat semua →</a>
        </div>
        @forelse ($recentTransactions as $trx)
            <div class="flex items-center gap-3 border-b border-line/60 px-5 py-3.5 last:border-0">
                <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background: {{ $trx->category->color }}"></span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium">{{ $trx->title }}</p>
                    <p class="truncate text-xs text-mute">{{ $trx->user->name ?? '—' }} · {{ $trx->transaction_date->translatedFormat('d M Y') }}</p>
                </div>
                <span class="amount text-sm font-semibold {{ $trx->category->type === 'income' ? 'text-emerald-400' : 'text-rose-400' }}">
                    {{ $trx->category->type === 'income' ? '+' : '−' }}{{ $rp($trx->amount) }}
                </span>
            </div>
        @empty
            <div class="py-10 text-center text-sm text-mute">Belum ada transaksi.</div>
        @endforelse
    </div>
</div>
@endsection
