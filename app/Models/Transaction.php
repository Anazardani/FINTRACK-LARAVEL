<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'amount',
        'transaction_date',
        'note',
    ];

    /**
     * Casting: amount sebagai decimal (presisi 2), tanggal sebagai date.
     */
    protected function casts(): array
    {
        return [
            'amount'           => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    /* =========================================================
     |  RELASI
     | ========================================================= */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /* =========================================================
     |  SCOPES
     | ========================================================= */

    /**
     * Batasi transaksi hanya pada bulan & tahun tertentu (default bulan ini).
     * Dipakai di dashboard untuk ringkasan bulanan.
     */
    public function scopeForMonth(Builder $query, ?int $month = null, ?int $year = null): Builder
    {
        return $query
            ->whereMonth('transaction_date', $month ?? now()->month)
            ->whereYear('transaction_date', $year ?? now()->year);
    }

    /**
     * Hanya transaksi yang kategorinya bertipe $type (income/expense).
     */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->whereHas('category', fn (Builder $q) => $q->where('type', $type));
    }
}
