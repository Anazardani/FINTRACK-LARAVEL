@extends('layouts.app')
@section('title', 'Semua Transaksi')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.'); @endphp

<div class="mb-5">
    <h2 class="font-display text-xl font-bold">Semua Transaksi</h2>
    <p class="text-sm text-mute">Transaksi dari seluruh pengguna sistem.</p>
</div>

{{-- Filter --}}
<form method="GET" class="card mb-5 grid gap-3 p-4 sm:grid-cols-3">
    <input type="text" name="search" value="{{ request('search') }}" class="input" placeholder="Cari judul…">
    <select name="type" class="input">
        <option value="">Semua tipe</option>
        <option value="income"  @selected(request('type') === 'income')>Pemasukan</option>
        <option value="expense" @selected(request('type') === 'expense')>Pengeluaran</option>
    </select>
    <div class="flex gap-2">
        <button class="btn-primary flex-1">Filter</button>
        <a href="{{ route('admin.transactions') }}" class="btn-ghost">Reset</a>
    </div>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="border-b border-line text-left text-xs uppercase tracking-wide text-mute">
                <tr>
                    <th class="px-5 py-3.5 font-medium">Pemilik</th>
                    <th class="px-5 py-3.5 font-medium">Judul</th>
                    <th class="px-5 py-3.5 font-medium">Kategori</th>
                    <th class="px-5 py-3.5 font-medium">Tanggal</th>
                    <th class="px-5 py-3.5 text-right font-medium">Jumlah</th>
                    <th class="px-5 py-3.5 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $trx)
                    <tr class="border-b border-line/50 transition hover:bg-surface-2/50">
                        <td class="px-5 py-3.5">
                            <p class="font-medium">{{ $trx->user->name ?? '—' }}</p>
                            <p class="truncate text-xs text-mute">{{ $trx->user->email ?? '' }}</p>
                        </td>
                        <td class="px-5 py-3.5">{{ $trx->title }}</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-line px-2.5 py-1 text-xs">
                                <span class="h-2 w-2 rounded-full" style="background: {{ $trx->category->color }}"></span>
                                {{ $trx->category->name }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-mute">{{ $trx->transaction_date->translatedFormat('d M Y') }}</td>
                        <td class="amount px-5 py-3.5 text-right font-semibold {{ $trx->category->type === 'income' ? 'text-emerald-400' : 'text-rose-400' }}">
                            {{ $trx->category->type === 'income' ? '+' : '−' }}{{ $rp($trx->amount) }}
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex justify-end">
                                <form method="POST" action="{{ route('admin.transactions.destroy', $trx->id) }}"
                                      onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" title="Hapus"
                                        class="grid h-8 w-8 place-items-center rounded-lg text-mute hover:bg-surface-2 hover:text-rose-400">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2m-7 0v12a1 1 0 001 1h6a1 1 0 001-1V7"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-12 text-center text-mute">Tidak ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($transactions->hasPages())
        <div class="border-t border-line px-5 py-4">{{ $transactions->links() }}</div>
    @endif
</div>
@endsection
