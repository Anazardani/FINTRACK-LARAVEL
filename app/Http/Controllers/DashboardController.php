<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menyiapkan semua data ringkasan untuk dashboard:
     *  - Saldo total (seluruh pemasukan - seluruh pengeluaran)
     *  - Total pemasukan & pengeluaran bulan ini
     *  - Data 6 bulan terakhir untuk chart batang (income vs expense)
     *  - Komposisi pengeluaran bulan ini per kategori untuk chart donat
     *
     * CATATAN KEAMANAN: semua query diawali dari $request->user()->transactions(),
     * sehingga data user lain TIDAK PERNAH ikut terambil (mencegah kebocoran data).
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        /* ---------- Saldo total (sepanjang waktu) ---------- */
        $totalIncome  = (float) $user->transactions()->ofType('income')->sum('amount');
        $totalExpense = (float) $user->transactions()->ofType('expense')->sum('amount');
        $balance      = $totalIncome - $totalExpense;

        /* ---------- Ringkasan bulan ini ---------- */
        $monthIncome  = (float) $user->transactions()->forMonth()->ofType('income')->sum('amount');
        $monthExpense = (float) $user->transactions()->forMonth()->ofType('expense')->sum('amount');

        /* ---------- Data chart: 6 bulan terakhir ---------- */
        $monthlyLabels  = [];
        $monthlyIncome  = [];
        $monthlyExpense = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->copy()->subMonths($i);

            $monthlyLabels[]  = $date->translatedFormat('M Y'); // contoh: "Jun 2026"
            $monthlyIncome[]  = (float) $user->transactions()
                ->forMonth($date->month, $date->year)->ofType('income')->sum('amount');
            $monthlyExpense[] = (float) $user->transactions()
                ->forMonth($date->month, $date->year)->ofType('expense')->sum('amount');
        }

        /* ---------- Komposisi pengeluaran bulan ini per kategori ---------- */
        // withSum('transactions', 'amount') menghitung total amount per kategori via subquery.
        $expenseByCategory = $user->categories()
            ->expense()
            ->withSum(['transactions as total' => fn ($q) => $q->forMonth()], 'amount')
            ->get()
            ->filter(fn ($c) => $c->total > 0)
            ->values();

        /* ---------- 5 transaksi terbaru ---------- */
        $recentTransactions = $user->transactions()
            ->with('category')
            ->latest('transaction_date')
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'balance',
            'totalIncome',
            'totalExpense',
            'monthIncome',
            'monthExpense',
            'monthlyLabels',
            'monthlyIncome',
            'monthlyExpense',
            'expenseByCategory',
            'recentTransactions',
        ));
    }
}
