<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Season;
use App\Models\User;

/**
 * Sezonami zarządza tylko obsługa. Tryb ścisły Filamenta wymaga każdej z tych metod.
 */
class SeasonPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_staff;
    }

    public function view(User $user, Season $season): bool
    {
        return $user->is_staff;
    }

    public function create(User $user): bool
    {
        return $user->is_staff;
    }

    public function update(User $user, Season $season): bool
    {
        return $user->is_staff;
    }

    public function delete(User $user, Season $season): bool
    {
        return $user->is_staff;
    }

    public function deleteAny(User $user): bool
    {
        return $user->is_staff;
    }

    public function reorder(User $user): bool
    {
        return $user->is_staff;
    }
}
