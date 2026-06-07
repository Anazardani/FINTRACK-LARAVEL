<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- CSRF token untuk request AJAX bila diperlukan --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') · Finlytics</title>

    {{-- Font kustom: Sora (display), Plus Jakarta Sans (body), JetBrains Mono (angka) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">

    {{-- Tailwind + JS via Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Alpine.js untuk interaktivitas ringan (sidebar mobile, modal) --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body x-data="{ sidebar: false }">

<div class="min-h-screen lg:flex">

    {{-- ============================ SIDEBAR ============================ --}}
    <aside
        class="fixed inset-y-0 left-0 z-40 w-64 transform border-r border-line bg-surface/95 backdrop-blur transition-transform lg:static lg:translate-x-0"
        :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
    >
        {{-- Logo / Brand --}}
        <div class="flex h-16 items-center gap-2.5 px-6">
            <div class="grid h-9 w-9 place-items-center rounded-xl bg-brand text-base font-display font-extrabold">
                F
            </div>
            <span class="font-display text-lg font-bold tracking-tight">Finlytics</span>
        </div>

        {{-- Navigasi --}}
        <nav class="space-y-1 px-3 py-4">
            {{-- helper: tandai link aktif berdasarkan nama route --}}
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'nav-link-active' : '' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10"/></svg>
                Dashboard
            </a>
            <a href="{{ route('transactions.index') }}"
               class="nav-link {{ request()->routeIs('transactions.*') ? 'nav-link-active' : '' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h10"/></svg>
                Transaksi
            </a>
            <a href="{{ route('categories.index') }}"
               class="nav-link {{ request()->routeIs('categories.*') ? 'nav-link-active' : '' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/></svg>
                Kategori
            </a>

            {{-- Menu khusus admin: hanya muncul bila user berstatus admin --}}
            @if (auth()->user()->is_admin)
                <p class="px-3.5 pb-1 pt-4 text-[10px] font-semibold uppercase tracking-wider text-mute">Admin</p>

                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'nav-link-active' : '' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4v5c0 5-3.5 7.5-8 9-4.5-1.5-8-4-8-9V7l8-4z"/></svg>
                    Panel Admin
                </a>
                <a href="{{ route('admin.users') }}"
                   class="nav-link {{ request()->routeIs('admin.users') ? 'nav-link-active' : '' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11a4 4 0 10-8 0 4 4 0 008 0zM3 21v-1a6 6 0 0112 0v1M17 21v-1a6 6 0 00-3-5"/></svg>
                    Pengguna
                </a>
                <a href="{{ route('admin.transactions') }}"
                   class="nav-link {{ request()->routeIs('admin.transactions') ? 'nav-link-active' : '' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18"/></svg>
                    Semua Transaksi
                </a>
            @endif
        </nav>

        {{-- Kartu user + logout di bawah --}}
        <div class="absolute inset-x-0 bottom-0 border-t border-line p-3">
            <div class="flex items-center gap-3 rounded-xl px-2 py-2">
                <div class="grid h-9 w-9 place-items-center rounded-full bg-surface-2 text-sm font-semibold text-brand">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-mute">{{ auth()->user()->email }}</p>
                </div>
                {{-- Logout pakai form POST (aman, ada CSRF) --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar"
                        class="grid h-9 w-9 place-items-center rounded-lg text-mute hover:bg-surface-2 hover:text-rose-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12H3m0 0l4-4m-4 4l4 4m6-11h5a2 2 0 012 2v10a2 2 0 01-2 2h-5"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Overlay gelap saat sidebar terbuka di mobile --}}
    <div x-show="sidebar" x-cloak @click="sidebar = false"
         class="fixed inset-0 z-30 bg-black/60 backdrop-blur-sm lg:hidden"></div>

    {{-- ============================ KONTEN ============================ --}}
    <div class="flex min-h-screen flex-1 flex-col">
        {{-- Topbar --}}
        <header class="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-line bg-base/80 px-4 backdrop-blur lg:px-8">
            <button @click="sidebar = true" class="btn-ghost !p-2 lg:hidden">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="font-display text-lg font-bold">@yield('title', 'Dashboard')</h1>
            <span class="ml-auto text-sm text-mute">{{ now()->translatedFormat('l, d F Y') }}</span>
        </header>

        {{-- Flash message global --}}
        <main class="flex-1 p-4 lg:p-8">
            @if (session('status'))
                <div class="mb-6 flex items-center gap-2 rounded-xl border border-brand/30 bg-brand/10 px-4 py-3 text-sm text-brand">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

{{-- Style util kecil untuk Alpine x-cloak --}}
<style>[x-cloak]{display:none!important}</style>

@stack('scripts')
</body>
</html>
