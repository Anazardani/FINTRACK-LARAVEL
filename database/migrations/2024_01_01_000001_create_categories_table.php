<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel "categories": kategori dinamis milik tiap user.
 * Contoh: Makanan (expense), Gaji (income), Investasi, Tagihan, dst.
 *
 * Relasi: categories.user_id -> users.id  (One-to-Many: 1 user punya banyak kategori)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();

            // Foreign key ke user. cascadeOnDelete: jika user dihapus, kategorinya ikut terhapus.
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('name');

            // Tipe kategori menentukan kategori ini untuk pemasukan atau pengeluaran.
            $table->enum('type', ['income', 'expense'])->default('expense');

            // Warna untuk badge & chart (hex), opsional dengan default netral.
            $table->string('color', 7)->default('#10B981');

            $table->timestamps();

            // Cegah duplikat nama kategori untuk user yang sama.
            $table->unique(['user_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
