<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\HandbookChapter;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class HandbookChapterPolicy extends StaffPolicy
{
    /** Rozdziału z telefonem awaryjnym nie da się usunąć, bo dodany od nowa miałby inny adres. Można go ukryć jako szkic. */
    public function delete(User $user, Model $record): bool
    {
        return parent::delete($user, $record)
            && $record instanceof HandbookChapter
            && $record->anchor !== HandbookChapter::EMERGENCY_ANCHOR;
    }
}
