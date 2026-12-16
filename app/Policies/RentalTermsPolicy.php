<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\RentalTerms;
use App\Models\User;

/**
 * Warunkami najmu zarządza tylko obsługa. Rekord jest jeden, więc nikt go nie dodaje, nie usuwa ani nie przestawia.
 */
class RentalTermsPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_staff;
    }

    public function view(User $user, RentalTerms $terms): bool
    {
        return $user->is_staff;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, RentalTerms $terms): bool
    {
        return $user->is_staff;
    }

    public function delete(User $user, RentalTerms $terms): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    public function reorder(User $user): bool
    {
        return false;
    }
}
