<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Treścią w panelu zarządza tylko obsługa. Tryb ścisły Filamenta wymaga każdej z tych metod.
 */
abstract class StaffPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_staff;
    }

    public function view(User $user, Model $record): bool
    {
        return $user->is_staff;
    }

    public function create(User $user): bool
    {
        return $user->is_staff;
    }

    public function update(User $user, Model $record): bool
    {
        return $user->is_staff;
    }

    public function delete(User $user, Model $record): bool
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
