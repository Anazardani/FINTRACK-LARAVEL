@extends('layouts.app')
@section('title', 'Kategori')

@section('content')
<div x-data="catForm()" x-init="initErrors()">

    {{-- Header --}}
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="font-display text-xl font-bold">Kategori</h2>
            <p class="text-sm text-mute">Kelompokkan transaksimu agar laporan lebih rapi.</p>
        </div>
        <button @click="openCreate()" class="btn-primary">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
            Tambah Kategori
        </button>
    </div>

    {{-- Error hapus kategori (mis. masih dipakai) --}}
    @error('category')
        <div class="mb-5 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">{{ $message }}</div>
    @enderror

    {{-- Grid kategori --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($categories as $cat)
            <div class="card flex items-center gap-3 p-4">
                <span class="h-10 w-10 shrink-0 rounded-xl" style="background: {{ $cat->color }}20; box-shadow: inset 0 0 0 1px {{ $cat->color }}55">
                    <span class="block h-full w-full rounded-xl" style="background: {{ $cat->color }}; mask: radial-gradient(circle at center, transparent 55%, black 56%);"></span>
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate font-semibold">{{ $cat->name }}</p>
                    <p class="text-xs text-mute">
                        <span class="{{ $cat->type === 'income' ? 'text-emerald-400' : 'text-rose-400' }}">
                            {{ $cat->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                        </span>
                        · {{ $cat->transactions_count }} transaksi
                    </p>
                </div>
                <div class="flex gap-1">
                    <button title="Edit"
                        @click="openEdit({ id: {{ $cat->id }}, name: @js($cat->name), type: '{{ $cat->type }}', color: '{{ $cat->color }}' })"
                        class="grid h-8 w-8 place-items-center rounded-lg text-mute hover:bg-surface-2 hover:text-brand">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.5-9.5a2.1 2.1 0 113 3L12 18l-4 1 1-4z"/></svg>
                    </button>
                    <form method="POST" action="{{ route('categories.destroy', $cat->id) }}" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" title="Hapus" class="grid h-8 w-8 place-items-center rounded-lg text-mute hover:bg-surface-2 hover:text-rose-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2m-7 0v12a1 1 0 001 1h6a1 1 0 001-1V7"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="card col-span-full grid place-items-center py-12 text-sm text-mute">Belum ada kategori.</div>
        @endforelse
    </div>

    {{-- ===================== MODAL ===================== --}}
    <div x-show="open" x-cloak class="fixed inset-0 z-50 grid place-items-center p-4">
        <div @click="open = false" class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>
        <div class="card relative w-full max-w-md p-6 shadow-2xl" x-transition.scale.origin.center>
            <div class="mb-5 flex items-center justify-between">
                <h3 class="font-display text-lg font-bold" x-text="mode === 'edit' ? 'Edit Kategori' : 'Tambah Kategori'"></h3>
                <button @click="open = false" class="grid h-8 w-8 place-items-center rounded-lg text-mute hover:bg-surface-2">✕</button>
            </div>

            @if ($errors->has('name') || $errors->has('type') || $errors->has('color'))
                <div class="mb-4 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach (['name','type','color'] as $f) @error($f)<li>{{ $message }}</li>@enderror @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" :action="actionUrl" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" x-bind:value="mode === 'edit' ? 'PUT' : 'POST'">
                <input type="hidden" name="id" :value="form.id">

                <div>
                    <label class="label">Nama Kategori</label>
                    <input name="name" type="text" x-model="form.name" class="input" placeholder="mis. Belanja" required>
                </div>

                <div>
                    <label class="label">Tipe</label>
                    <select name="type" x-model="form.type" class="input" required>
                        <option value="expense">Pengeluaran</option>
                        <option value="income">Pemasukan</option>
                    </select>
                </div>

                <div>
                    <label class="label">Warna</label>
                    <div class="flex items-center gap-3">
                        <input name="color" type="color" x-model="form.color"
                               class="h-11 w-14 cursor-pointer rounded-lg border border-line bg-surface-2 p-1">
                        <span class="amount text-sm text-mute" x-text="form.color"></span>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="open = false" class="btn-ghost">Batal</button>
                    <button type="submit" class="btn-primary" x-text="mode === 'edit' ? 'Simpan' : 'Tambah'"></button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function catForm() {
        return {
            open: false,
            mode: 'create',
            form: { id: null, name: '', type: 'expense', color: '#34D399' },

            get actionUrl() {
                return this.mode === 'edit'
                    ? '{{ url('categories') }}/' + this.form.id
                    : '{{ route('categories.store') }}';
            },

            openCreate() {
                this.mode = 'create';
                this.form = { id: null, name: '', type: 'expense', color: '#34D399' };
                this.open = true;
            },

            openEdit(data) {
                this.mode = 'edit';
                this.form = { ...data };
                this.open = true;
            },

            initErrors() {
                @if ($errors->has('name') || $errors->has('type') || $errors->has('color'))
                    this.mode = '{{ old('_method') === 'PUT' ? 'edit' : 'create' }}';
                    this.form = {
                        id: {{ old('id') ?: 'null' }},
                        name: @js(old('name')),
                        type: @js(old('type', 'expense')),
                        color: @js(old('color', '#34D399')),
                    };
                    this.open = true;
                @endif
            },
        };
    }
</script>
@endpush
@endsection
