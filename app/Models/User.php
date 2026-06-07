<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Atribut yang boleh diisi massal (mass assignable).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting atribut. 'hashed' = password otomatis di-hash saat di-set.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_admin'          => 'boolean',
        ];
    }

    /** Helper ringkas untuk cek peran admin. */
    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    /* =========================================================
     |  RELASI (One-to-Many)
     | ========================================================= */

    /** 1 user memiliki banyak kategori. */
    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    /** 1 user memiliki banyak transaksi. */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
