<?php

declare(strict_types=1);

namespace App\Rules;

use App\View\LegalText;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Zatwierdzony dokument nie ma śladów pracy nad projektem: pustych pól, notatek ani wariantów (s00-7).
 * Nie ma też zapisu, który na stronie wyglądałby inaczej niż w tekście zatwierdzonym przez prawnika.
 */
class FinishedLegalText implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $unfinished = LegalText::unfinishedPart((string) $value);
        $unsupported = LegalText::unsupportedPart((string) $value);

        if ($unfinished !== null) {
            $fail("To wygląda na projekt: jest tu „{$unfinished}”. Usuń ten fragment albo zostaw status „Projekt”.");
        } elseif ($unsupported !== null) {
            $fail("Strona nie pokaże poprawnie fragmentu „{$unsupported}”. Zapisz go zwykłym tekstem.");
        }
    }
}
