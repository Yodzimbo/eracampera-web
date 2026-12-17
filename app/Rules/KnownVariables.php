<?php

declare(strict_types=1);

namespace App\Rules;

use App\View\ContentVariables;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Arr;

/**
 * Literówka w zmiennej ukryłaby całe zdanie, a niedomknięty nawias wyszedłby na stronę, więc panel ich nie przyjmuje.
 */
class KnownVariables implements ValidationRule
{
    /** @param  mixed  $value  tekst albo dokument z edytora: tam każdy fragment, np. pogrubiony, jest osobno */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $variables = ContentVariables::current();

        foreach (array_filter(Arr::flatten([$value]), is_string(...)) as $text) {
            $unknown = $variables->unknown($text);

            if ($unknown !== []) {
                $fail('Nie ma zmiennej {'.implode('}, {', $unknown).'}. Skopiuj nazwę z listy „Zmienne”.');
            } elseif ($variables->hasLooseBrace($text)) {
                $fail('Nawiasów { } używamy tylko w zmiennych, np. {kaucja}. Cała zmienna musi mieć ten sam styl tekstu.');
            }
        }
    }
}
