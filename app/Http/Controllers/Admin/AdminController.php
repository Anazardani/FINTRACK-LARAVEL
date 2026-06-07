<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Panel admin: melihat statistik seluruh sistem, mengelola seluruh pengguna,
 * dan mengawasi seluruh transaksi (lintas user).
 *
 * Semua route controller ini dilindungi middleware ['auth','admin'].
 */
class AdminController extends Controller
{
    /* ===================== DASHBOARD ADMIN ===================== */

    public function index(): View
    {
        // Statistik seluruh sistem (semua user).
        $totalUsers   = User::count();
        $totalAdmins  = User::where('is_admin', true)->count();
        $totalTrx     = Transaction::count();
        $totalIncome  = (float) Transaction::ofType('income')->sum('amount');
        $totalExpense = (float) Transaction::ofType('expense')->sum('amount');

        // Pengguna & transaksi terbaru untuk pratinjau cepat.
        $recentUsers = User::withCount('transactions')->latest()->take(5)->get();

        $recentTransactions = Transaction::with(['user', 'category'])
            ->latest('transaction_date')->latest('id')->take(6)->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalAdmins', 'totalTrx',
            'totalIncome', 'totalExpense',
            'recentUsers', 'recentTransactions',
        ));
    }

    /* ===================== KELOLA PENGGUNA ===================== */

    public function users(Request $request): View
    {
        $users = User::withCount(['transactions', 'categories'])
            ->when($request->filled('search'), fn ($q) =>
                $q->where('name', 'like', '%' . $request->string('search') . '%')
                  ->orWhere('email', 'like', '%' . $request->string('search') . '%'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.users', compact('users'));
    }

    /** Jadikan / cabut admin. Tidak boleh mengubah akun sendiri (cegah terkunci). */
    public function toggleAdmin(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['admin' => 'Tidak bisa mengubah status admin akun sendiri.']);
        }

        $user->is_admin = ! $user->is_admin;
        $user->save();

        $status = $user->is_admin ? 'dijadikan admin' : 'dicabut status adminnya';

        return back()->with('status', "{$user->name} berhasil {$status}.");
    }

    /** Hapus pengguna beserta seluruh data miliknya (aman, berurutan). */
    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['admin' => 'Tidak bisa menghapus akun sendiri.']);
        }

        // Hapus berurutan dalam satu transaksi agar tidak bentrok dengan
        // foreign key (transaksi dulu, lalu kategori, lalu user).
        DB::transaction(function () use ($user) {
            $user->transactions()->delete();
            $user->categories()->delete();
            $user->delete();
        });

        return back()->with('status', "Pengguna {$user->name} beserta datanya berhasil dihapus.");
    }

    /* ===================== SEMUA TRANSAKSI ===================== */

    public function transactions(Request $request): View
    {
        $transactions = Transaction::with(['user', 'category'])
            ->when($request->filled('search'), fn ($q) =>
                $q->where('title', 'like', '%' . $request->string('search') . '%'))
            ->when($request->filled('type'), fn ($q) =>
                $q->ofType($request->string('type')))
            ->latest('transaction_date')->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.transactions', compact('transactions'));
    }

    /** Hapus transaksi mana pun (lintas user). */
    public function destroyTransaction(Transaction $transaction): RedirectResponse
    {
        $transaction->delete();

        return back()->with('status', 'Transaksi berhasil dihapus.');
    }
}
