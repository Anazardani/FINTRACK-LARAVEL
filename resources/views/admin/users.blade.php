@extends('layouts.app')
@section('title', 'Kelola Pengguna')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h2 class="font-display text-xl font-bold">Kelola Pengguna</h2>
        <p class="text-sm text-mute">Atur peran admin dan hapus akun beserta datanya.</p>
    </div>
    <form method="GET" class="flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" class="input !w-56" placeholder="Cari nama / email…">
        <button class="btn-primary">Cari</button>
    </form>
</div>

@error('admin')
    <div class="mb-5 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">{{ $message }}</div>
@enderror

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="border-b border-line text-left text-xs uppercase tracking-wide text-mute">
                <tr>
                    <th class="px-5 py-3.5 font-medium">Pengguna</th>
                    <th class="px-5 py-3.5 font-medium">Peran</th>
                    <th class="px-5 py-3.5 text-center font-medium">Transaksi</th>
                    <th class="px-5 py-3.5 text-center font-medium">Kategori</th>
                    <th class="px-5 py-3.5 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    <tr class="border-b border-line/50 transition hover:bg-surface-2/50">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="grid h-9 w-9 place-items-center rounded-full bg-surface-2 text-sm font-semibold text-brand">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate font-medium">
                                        {{ $u->name }}
                                        @if ($u->id === auth()->id())
                                            <span class="text-xs text-mute">(Anda)</span>
                                        @endif
                                    </p>
                                    <p class="truncate text-xs text-mute">{{ $u->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            @if ($u->is_admin)
                                <span class="rounded-full bg-violet-500/15 px-2.5 py-1 text-xs text-violet-300">Admin</span>
                            @else
                                <span class="rounded-full bg-surface-2 px-2.5 py-1 text-xs text-mute">User</span>
                            @endif
                        </td>
                        <td class="amount px-5 py-3.5 text-center text-mute">{{ $u->transactions_count }}</td>
                        <td class="amount px-5 py-3.5 text-center text-mute">{{ $u->categories_count }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-2">
                                @if ($u->id !== auth()->id())
                                    {{-- Jadikan / cabut admin --}}
                                    <form method="POST" action="{{ route('admin.users.toggle', $u->id) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn-ghost !px-3 !py-1.5 text-xs">
                                            {{ $u->is_admin ? 'Cabut Admin' : 'Jadikan Admin' }}
                                        </button>
                                    </form>
                                    {{-- Hapus pengguna --}}
                                    <form method="POST" action="{{ route('admin.users.destroy', $u->id) }}"
                                          onsubmit="return confirm('Hapus pengguna ini beserta SEMUA datanya? Tindakan ini permanen.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" title="Hapus pengguna"
                                            class="grid h-8 w-8 place-items-center rounded-lg text-mute hover:bg-surface-2 hover:text-rose-400">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2m-7 0v12a1 1 0 001 1h6a1 1 0 001-1V7"/></svg>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-mute">—</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-12 text-center text-mute">Tidak ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($users->hasPages())
        <div class="border-t border-line px-5 py-4">{{ $users->links() }}</div>
    @endif
</div>
@endsection
