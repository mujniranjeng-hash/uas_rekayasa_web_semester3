<?php

namespace App\Providers;

use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Admin bisa segalanya
        Gate::before(function (User $user) {
            if ($user->role === 'admin') {
                return true;
            }
        });

        // Pasien hanya bisa melihat reservasi miliknya
        Gate::define('view-reservasi', function (User $user, Reservasi $reservasi) {
            return $user->role === 'pasien'
                && $reservasi->pasien->user_id === $user->id;
        });

        // Pasien hanya bisa membatalkan reservasi miliknya yang masih menunggu
        Gate::define('cancel-reservasi', function (User $user, Reservasi $reservasi) {
            return $user->role === 'pasien'
                && $reservasi->pasien->user_id === $user->id
                && $reservasi->status === 'menunggu';
        });
    }
}
