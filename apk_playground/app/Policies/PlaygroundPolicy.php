<?php

namespace App\Policies;

use App\Models\Playground;
use App\Models\User;

class PlaygroundPolicy
{
    /**
     * Hanya Superadmin yang boleh menghapus permanen (force delete) playground.
     * Owner tidak memiliki akses ke force delete maupun onlyTrashed().
     */
    public function forceDelete(User $user, Playground $playground): bool
    {
        return $user->isSuperadmin();
    }

}
