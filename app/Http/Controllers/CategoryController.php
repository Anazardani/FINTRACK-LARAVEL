<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * CRUD Kategori — semua terikat ke user yang sedang login.
 */
class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        // withCount: hitung jumlah transaksi tiap kategori (untuk ditampilkan & cek sebelum hapus).
        $categories = $request->user()
            ->categories()
            ->withCount('transactions')
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);

        $request->user()->categories()->create($data);

        return back()->with('status', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, int $category): RedirectResponse
    {
        $record = $request->user()->categories()->findOrFail($category);

        $record->update($this->validateData($request, $category));

        return back()->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, int $category): RedirectResponse
    {
        $record = $request->user()->categories()->findOrFail($category);

        // Cegah hapus kategori yang masih dipakai (selaras dengan restrictOnDelete di DB).
        if ($record->transactions()->exists()) {
            return back()->withErrors([
                'category' => 'Kategori masih dipakai transaksi dan tidak bisa dihapus.',
            ]);
        }

        $record->delete();

        return back()->with('status', 'Kategori berhasil dihapus.');
    }

    /**
     * Aturan validasi kategori. $ignoreId dipakai saat update agar unique
     * tidak menabrak dirinya sendiri.
     */
    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name'  => [
                'required', 'string', 'max:255',
                // Nama unik per user.
                Rule::unique('categories', 'name')
                    ->where('user_id', $request->user()->id)
                    ->ignore($ignoreId),
            ],
            'type'  => ['required', Rule::in(['income', 'expense'])],
            'color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);
    }
}
