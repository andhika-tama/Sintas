<?php

namespace App\Actions\Auth;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class RequireIrbanPasswordChange
{
    /** Flags every Irban account for a forced password change; returns how many were flagged. $admin is the Admin who asked (Admin › Pengguna). */
    public function __invoke(?User $admin = null): int
    {
        if ($admin) {
            Gate::forUser($admin)->authorize('viewAny', User::class);
        }

        return DB::transaction(fn () => User::where('role', Role::Irban)->get()->each(function (User $u) use ($admin) {
            // Per model so each flagged account is in the activity log.
            $u->forceFill(['wajib_ganti_password' => true, 'remember_token' => null])->save();
            // An account that is already flagged changes no logged column, so the trait alone would leave no row.
            $log = activity()->performedOn($u)->event('pengguna.wajib_ganti_kata_sandi');
            ($admin ? $log->causedBy($admin) : $log)->log('pengguna.wajib_ganti_kata_sandi');
        })->count());
    }
}
