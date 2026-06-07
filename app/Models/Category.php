<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'type',
        'color',
    ];

    /* =========================================================
     |  RELASI
     | ========================================================= */

    /** Kategori dimiliki oleh satu user. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Kategori memiliki banyak transaksi. */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /* =========================================================
     |  QUERY SCOPES (mempermudah & merapikan query)
     | ========================================================= */

    /** Filter kategori bertipe pemasukan: Category::income()->get() */
    public function scopeIncome(Builder $query): Builder
    {
        return $query->where('type', 'income');
    }

    /** Filter kategori bertipe pengeluaran. */
    public function scopeExpense(Builder $query): Builder
    {
        return $query->where('type', 'expense');
    }
}
