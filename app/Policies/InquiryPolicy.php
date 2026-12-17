<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\InquiryStatus;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Zapytania obsługa czyta i może ponowić ich wysyłkę. Powstają wyłącznie z formularza na stronie.
 */
class InquiryPolicy extends StaffPolicy
{
    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Model $record): bool
    {
        return false;
    }

    /** „Wyślij ponownie” ma sens tylko po błędzie wysyłki do Vanyard. */
    public function resend(User $user, Inquiry $record): bool
    {
        return $user->is_staff && $record->vanyard_status === InquiryStatus::Failed;
    }

    public function delete(User $user, Model $record): bool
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
