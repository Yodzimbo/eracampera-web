<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Camper;
use App\Models\User;

/**
 * Kamperami zarządza tylko obsługa. Tryb ścisły Filamenta wymaga każdej z tych metod.
 */
class CamperPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_staff;
    }

    public function view(User $user, Camper $camper): bool
    {
        return $user->is_staff;
    }

    public function create(User $user): bool
    {
        return $user->is_staff;
    }

    public function update(User $user, Camper $camper): bool
    {
        return $user->is_staff;
    }

    public function delete(User $user, Camper $camper): bool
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
