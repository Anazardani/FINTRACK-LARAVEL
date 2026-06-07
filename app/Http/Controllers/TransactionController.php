<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CRUD Transaksi.
 *
 * Prinsip keamanan utama: SELALU query lewat relasi $request->user()->transactions().
 * Dengan begitu, secara struktural tidak mungkin user A mengakses/mengubah transaksi user B
 * (mencegah IDOR — Insecure Direct Object Reference).
 */
class TransactionController extends Controller
{
    /**
     * Daftar transaksi (dengan filter sederhana + form modal tambah/edit di view).
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $transactions = $user->transactions()
            ->with('category')
            // Filter opsional berdasarkan kategori.
            ->when($request->filled('category'), fn ($q) =>
                $q->where('category_id', $request->integer('category')))
            // Filter opsional berdasarkan tipe (income/expense).
            ->when($request->filled('type'), fn ($q) =>
                $q->ofType($request->string('type')))
            // Pencarian judul.
            ->when($request->filled('search'), fn ($q) =>
                $q->where('title', 'like', '%' . $request->string('search') . '%'))
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        // Kategori milik user untuk dropdown form & filter.
        $categories = $user->categories()->orderBy('name')->get();

        return view('transactions.index', compact('transactions', 'categories'));
    }

    /**
     * Simpan transaksi baru.
     */
    public function store(TransactionRequest $request): RedirectResponse
    {
        // create() di relasi otomatis mengisi user_id = id user login.
        $request->user()->transactions()->create($request->validated());

        return redirect()
            ->route('transactions.index')
            ->with('status', 'Transaksi berhasil ditambahkan.');
    }

    /**
     * Update transaksi.
     * findOrFail lewat relasi -> otomatis 404 jika transaksi bukan milik user.
     */
    public function update(TransactionRequest $request, int $transaction): RedirectResponse
    {
        $record = $request->user()->transactions()->findOrFail($transaction);
        $record->update($request->validated());

        return redirect()
            ->route('transactions.index')
            ->with('status', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Hapus transaksi.
     */
    public function destroy(Request $request, int $transaction): RedirectResponse
    {
        $record = $request->user()->transactions()->findOrFail($transaction);
        $record->delete();

        return redirect()
            ->route('transactions.index')
            ->with('status', 'Transaksi berhasil dihapus.');
    }
}
