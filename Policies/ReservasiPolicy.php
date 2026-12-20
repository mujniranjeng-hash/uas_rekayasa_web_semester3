<?php

namespace App\Policies;

use App\Models\Reservasi;
use App\Models\User;

class ReservasiPolicy
{
    public function view(User $user, Reservasi $reservasi): bool
    {
        if ($user->role === 'admin') return true;
        return $reservasi->pasien && $reservasi->pasien->user_id === $user->id;
    }

    public function cancel(User $user, Reservasi $reservasi): bool
    {
        if ($user->role === 'admin') return true;
        return $reservasi->pasien
            && $reservasi->pasien->user_id === $user->id
            && in_array($reservasi->status, ['menunggu', 'dikonfirmasi']);
    }
}
