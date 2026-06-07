<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi terpusat untuk store & update transaksi.
 * Memisahkan logika validasi dari controller = clean code.
 */
class TransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Hanya user terautentikasi yang boleh (route sudah dilindungi middleware auth).
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title'            => ['required', 'string', 'max:255'],
            'amount'           => ['required', 'numeric', 'min:0.01', 'max:999999999999'],
            'transaction_date' => ['required', 'date', 'before_or_equal:today'],
            'note'             => ['nullable', 'string', 'max:1000'],

            // PENTING (keamanan): category_id harus ada DAN milik user yang sedang login.
            // Mencegah user memakai/menebak kategori milik orang lain.
            'category_id'      => [
                'required',
                Rule::exists('categories', 'id')->where('user_id', $this->user()->id),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'transaction_date' => 'tanggal',
            'category_id'      => 'kategori',
            'amount'           => 'jumlah',
            'title'            => 'judul',
        ];
    }
}
