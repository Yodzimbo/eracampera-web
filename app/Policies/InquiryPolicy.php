<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Zapytania obsługa czyta i może ponowić ich wysyłkę. Powstają wyłącznie z formularza na stronie.
 */
class InquiryPolicy extends FixedListPolicy
{
    public function update(User $user, Model $record): bool
    {
        return false;
    }

    /** „Wyślij ponownie” ma sens tylko po błędzie albo gdy wysyłka utknęła. */
    public function resend(User $user, Inquiry $record): bool
    {
        return $user->is_staff && $record->needsResend();
    }
}
