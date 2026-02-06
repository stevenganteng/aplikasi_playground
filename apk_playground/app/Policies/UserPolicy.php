<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Hanya Superadmin yang boleh menghapus permanen (force delete) user.
     * Tidak boleh menghapus diri sendiri.
     */
    public function forceDelete(User $user, User $model): bool
    {
        return $user->isSuperadmin() && $user->id !== $model->id;
    }

}
