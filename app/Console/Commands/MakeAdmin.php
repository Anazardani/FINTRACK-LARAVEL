<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

/**
 * Menjadikan (atau mencabut) seorang user sebagai admin lewat email.
 *
 * Contoh:
 *   php artisan user:make-admin dani@email.com
 *   php artisan user:make-admin dani@email.com --revoke
 */
class MakeAdmin extends Command
{
    protected $signature = 'user:make-admin {email : Email user} {--revoke : Cabut status admin}';

    protected $description = 'Jadikan user sebagai admin (atau cabut dengan --revoke)';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error("User dengan email {$this->argument('email')} tidak ditemukan.");
            return self::FAILURE;
        }

        $user->is_admin = ! $this->option('revoke');
        $user->save();

        $this->info($user->is_admin
            ? "✅ {$user->name} sekarang ADMIN."
            : "↩️  Status admin {$user->name} dicabut.");

        return self::SUCCESS;
    }
}
