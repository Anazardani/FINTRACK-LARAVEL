<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Menangani Register, Login, dan Logout.
 *
 * Keamanan yang diterapkan:
 *  - Validasi input ketat (termasuk aturan kompleksitas password).
 *  - Password otomatis di-hash (lewat cast 'hashed' di model User).
 *  - Proteksi brute-force: route login dibungkus middleware throttle (lihat web.php).
 *  - Regenerasi session setelah login & invalidasi session saat logout
 *    untuk mencegah session fixation.
 */
class AuthController extends Controller
{
    /* ============================ REGISTER ============================ */

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            // Password::defaults() = min 8 karakter (bisa diperketat di AppServiceProvider).
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        // Gunakan transaction agar user + kategori default dibuat sekaligus (atomic).
        $user = DB::transaction(function () use ($validated) {
            $user = User::create($validated); // password otomatis di-hash

            // Beri beberapa kategori default agar user langsung bisa mencatat.
            $defaults = [
                ['name' => 'Gaji',       'type' => 'income',  'color' => '#34D399'],
                ['name' => 'Investasi',  'type' => 'income',  'color' => '#22D3EE'],
                ['name' => 'Makanan',    'type' => 'expense', 'color' => '#FB7185'],
                ['name' => 'Transport',  'type' => 'expense', 'color' => '#FBBF24'],
                ['name' => 'Tagihan',    'type' => 'expense', 'color' => '#A78BFA'],
            ];
            $user->categories()->createMany($defaults);

            return $user;
        });

        // Langsung loginkan user setelah register.
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', 'Akun berhasil dibuat. Selamat datang!');
    }

    /* ============================== LOGIN ============================= */

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        // Auth::attempt mencocokkan email + password (hash dibandingkan otomatis).
        if (! Auth::attempt($credentials, $remember)) {
            // Pesan dibuat generik agar tidak membocorkan email mana yang terdaftar.
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password salah.']);
        }

        // Cegah session fixation.
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /* ============================= LOGOUT ============================= */

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        // Hapus & buat ulang token session agar benar-benar bersih.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
