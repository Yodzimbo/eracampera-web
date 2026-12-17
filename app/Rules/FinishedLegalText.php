<?php

declare(strict_types=1);

namespace App\Rules;

use App\View\LegalText;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Zatwierdzony dokument nie ma śladów pracy nad projektem: pustych pól, notatek ani wariantów (s00-7).
 */
class FinishedLegalText implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $part = LegalText::unfinishedPart((string) $value);

        if ($part !== null) {
            $fail("To wygląda na projekt: w treści jest „{$part}”. Usuń ten fragment albo zostaw status „Projekt”.");
        }
    }
}
