<?php

namespace App\Policies;

use App\Models\ToolImage;
use App\Models\User;

class ToolImagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_admin;
    }

    public function view(User $user, ToolImage $toolImage): bool
    {
        return $user->is_admin;
    }

    public function create(User $user): bool
    {
        return $user->is_admin;
    }

    public function update(User $user, ToolImage $toolImage): bool
    {
        return $user->is_admin;
    }

    public function delete(User $user, ToolImage $toolImage): bool
    {
        return $user->is_admin;
    }

    public function deleteAny(User $user): bool
    {
        return $user->is_admin;
    }

    public function reorder(User $user): bool
    {
        return $user->is_admin;
    }
}
