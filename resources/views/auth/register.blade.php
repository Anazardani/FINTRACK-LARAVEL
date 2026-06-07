@extends('layouts.guest')
@section('title', 'Daftar')

@section('content')
    <h2 class="font-display text-xl font-bold text-center">Buat akun baru</h2>
    <p class="mb-6 mt-1 text-sm text-mute text-center">Mulai catat keuangan dalam hitungan detik.</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label class="label" for="name">Nama</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}"
                   class="input @error('name') border-rose-500/60 @enderror"
                   placeholder="Nama lengkap" required autofocus>
            @error('name') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}"
                   class="input @error('email') border-rose-500/60 @enderror"
                   placeholder="nama@email.com" required>
            @error('email') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="password">Password</label>
            <input id="password" name="password" type="password"
                   class="input @error('password') border-rose-500/60 @enderror"
                   placeholder="Minimal 8 karakter" required>
            @error('password') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="password_confirmation">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password"
                   class="input" placeholder="Ulangi password" required>
        </div>

        <button type="submit" class="btn-primary w-full">Daftar</button>
    </form>

    <p class="mt-6 text-center text-sm text-mute">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-brand hover:underline">Masuk</a>
    </p>
@endsection
