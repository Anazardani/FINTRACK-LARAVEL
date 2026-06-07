<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel "transactions": catatan pemasukan / pengeluaran.
 *
 * Relasi:
 *  - transactions.user_id     -> users.id      (1 user : banyak transaksi)
 *  - transactions.category_id -> categories.id (1 kategori : banyak transaksi)
 *
 * Catatan desain: "type" (income/expense) TIDAK disimpan di sini, melainkan
 * diturunkan dari kategori (categories.type). Ini menjaga data tetap konsisten
 * (satu sumber kebenaran) — sebuah transaksi tidak mungkin "income" tapi
 * kategorinya "expense".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // restrictOnDelete: kategori tidak boleh dihapus jika masih dipakai transaksi.
            $table->foreignId('category_id')
                  ->constrained()
                  ->restrictOnDelete();

            $table->string('title');                       // Judul transaksi
            $table->decimal('amount', 15, 2);              // Nominal (presisi uang, bukan float)
            $table->date('transaction_date');              // Tanggal transaksi
            $table->text('note')->nullable();              // Catatan opsional

            $table->timestamps();

            // Index untuk mempercepat query laporan (filter per user & per tanggal).
            $table->index(['user_id', 'transaction_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
