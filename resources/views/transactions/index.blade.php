@extends('layouts.app')
@section('title', 'Transaksi')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.'); @endphp

{{--
    Seluruh halaman dibungkus komponen Alpine "txForm" untuk mengelola modal.
    Modal dipakai bersama untuk Tambah & Edit (mode disimpan di state).
--}}
<div x-data="txForm()" x-init="initErrors()">

    {{-- ============ HEADER + TOMBOL TAMBAH ============ --}}
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="font-display text-xl font-bold">Daftar Transaksi</h2>
            <p class="text-sm text-mute">Catat & kelola pemasukan serta pengeluaranmu.</p>
        </div>
        <button @click="openCreate()" class="btn-primary">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
            Tambah Transaksi
        </button>
    </div>

    {{-- ============ FILTER (GET) ============ --}}
    <form method="GET" class="card mb-5 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-4">
        <input type="text" name="search" value="{{ request('search') }}" class="input" placeholder="Cari judul…">
        <select name="type" class="input">
            <option value="">Semua tipe</option>
            <option value="income"  @selected(request('type') === 'income')>Pemasukan</option>
            <option value="expense" @selected(request('type') === 'expense')>Pengeluaran</option>
        </select>
        <select name="category" class="input">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button class="btn-primary flex-1">Filter</button>
            <a href="{{ route('transactions.index') }}" class="btn-ghost">Reset</a>
        </div>
    </form>

    {{-- ============ TABEL ============ --}}
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-line text-left text-xs uppercase tracking-wide text-mute">
                    <tr>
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
                                <p class="font-medium">{{ $trx->title }}</p>
                                @if ($trx->note)
                                    <p class="truncate text-xs text-mute" style="max-width:16rem">{{ $trx->note }}</p>
                                @endif
                            </td>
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
                                <div class="flex items-center justify-end gap-1.5">
                                    {{-- Tombol edit: kirim data baris ke modal via Alpine --}}
                                    <button title="Edit"
                                        @click="openEdit({
                                            id: {{ $trx->id }},
                                            title: @js($trx->title),
                                            amount: '{{ $trx->amount }}',
                                            transaction_date: '{{ $trx->transaction_date->toDateString() }}',
                                            category_id: {{ $trx->category_id }},
                                            note: @js($trx->note)
                                        })"
                                        class="grid h-8 w-8 place-items-center rounded-lg text-mute hover:bg-surface-2 hover:text-brand">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.5-9.5a2.1 2.1 0 113 3L12 18l-4 1 1-4z"/></svg>
                                    </button>
                                    {{-- Hapus: form POST + spoof DELETE + konfirmasi --}}
                                    <form method="POST" action="{{ route('transactions.destroy', $trx->id) }}"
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
                        <tr><td colspan="5" class="px-5 py-12 text-center text-mute">Belum ada transaksi. Klik “Tambah Transaksi”.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($transactions->hasPages())
            <div class="border-t border-line px-5 py-4">{{ $transactions->links() }}</div>
        @endif
    </div>

    {{-- ============================ MODAL TAMBAH/EDIT ============================ --}}
    <div x-show="open" x-cloak class="fixed inset-0 z-50 grid place-items-center p-4">
        {{-- backdrop --}}
        <div @click="open = false" class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>

        <div class="card relative w-full max-w-lg p-6 shadow-2xl"
             x-transition.scale.origin.center>
            <div class="mb-5 flex items-center justify-between">
                <h3 class="font-display text-lg font-bold" x-text="mode === 'edit' ? 'Edit Transaksi' : 'Tambah Transaksi'"></h3>
                <button @click="open = false" class="grid h-8 w-8 place-items-center rounded-lg text-mute hover:bg-surface-2">✕</button>
            </div>

            {{-- Error validasi (muncul bila submit gagal) --}}
            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                    </ul>
                </div>
            @endif

            {{--
                Action & method form berubah sesuai mode:
                - create -> POST  /transactions
                - edit   -> POST  /transactions/{id} + _method=PUT (method spoofing Laravel)
            --}}
            <form method="POST" :action="actionUrl" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" x-bind:value="mode === 'edit' ? 'PUT' : 'POST'">
                {{-- disertakan agar id tetap tersedia (old('id')) ketika modal dibuka ulang akibat error --}}
                <input type="hidden" name="id" :value="form.id">

                <div>
                    <label class="label">Judul</label>
                    <input name="title" type="text" x-model="form.title" class="input" placeholder="mis. Belanja bulanan" required>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Jumlah (Rp)</label>
                        <input name="amount" type="number" step="0.01" min="0.01" x-model="form.amount" class="input" placeholder="0" required>
                    </div>
                    <div>
                        <label class="label">Tanggal</label>
                        <input name="transaction_date" type="date" x-model="form.transaction_date" class="input" required>
                    </div>
                </div>

                <div>
                    <label class="label">Kategori</label>
                    <select name="category_id" x-model="form.category_id" class="input" required>
                        <option value="" disabled>Pilih kategori…</option>
                        <optgroup label="Pemasukan">
                            @foreach ($categories->where('type', 'income') as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Pengeluaran">
                            @foreach ($categories->where('type', 'expense') as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>

                <div>
                    <label class="label">Catatan (opsional)</label>
                    <textarea name="note" x-model="form.note" rows="2" class="input" placeholder="Detail tambahan…"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="open = false" class="btn-ghost">Batal</button>
                    <button type="submit" class="btn-primary" x-text="mode === 'edit' ? 'Simpan Perubahan' : 'Simpan'"></button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function txForm() {
        return {
            open: false,
            mode: 'create',
            today: '{{ now()->toDateString() }}',
            form: { id: null, title: '', amount: '', transaction_date: '', category_id: '', note: '' },

            // URL action dihitung sesuai mode.
            get actionUrl() {
                return this.mode === 'edit'
                    ? '{{ url('transactions') }}/' + this.form.id
                    : '{{ route('transactions.store') }}';
            },

            openCreate() {
                this.mode = 'create';
                this.form = { id: null, title: '', amount: '', transaction_date: this.today, category_id: '', note: '' };
                this.open = true;
            },

            openEdit(data) {
                this.mode = 'edit';
                this.form = { ...data, note: data.note ?? '' };
                this.open = true;
            },

            // Jika submit gagal (ada error), buka kembali modal dengan input sebelumnya.
            initErrors() {
                @if ($errors->any())
                    this.mode = '{{ old('_method') === 'PUT' ? 'edit' : 'create' }}';
                    this.form = {
                        id: {{ old('id') ?: 'null' }},
                        title: @js(old('title')),
                        amount: @js(old('amount')),
                        transaction_date: @js(old('transaction_date', now()->toDateString())),
                        category_id: @js(old('category_id')),
                        note: @js(old('note', '')),
                    };
                    this.open = true;
                @endif
            },
        };
    }
</script>
@endpush
@endsection
