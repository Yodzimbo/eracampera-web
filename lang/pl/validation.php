<?php

declare(strict_types=1);

// Reguły używane w projekcie. Brakujące pokażą się po angielsku: dopisz je razem z nową regułą.
return [
    'decimal' => 'Pole :attribute może mieć najwyżej :decimal miejsc po przecinku.',
    'distinct' => 'Wartość pola :attribute się powtarza.',
    'email' => 'Wpisz poprawny adres e-mail.',
    'integer' => 'Pole :attribute musi być liczbą całkowitą.',
    'max' => [
        'array' => 'Pole :attribute może mieć najwyżej :max pozycji.',
        'numeric' => 'Pole :attribute nie może być większe niż :max.',
        'required_with' => 'Uzupełnij pole :attribute.',
        'string' => 'Pole :attribute może mieć najwyżej :max znaków.',
    ],
    'min' => [
        'numeric' => 'Pole :attribute musi wynosić co najmniej :min.',
        'required_with' => 'Uzupełnij pole :attribute.',
        'string' => 'Pole :attribute musi mieć co najmniej :min znaków.',
    ],
    'numeric' => 'Pole :attribute musi być liczbą.',
    'required' => 'Uzupełnij pole :attribute.',
    'required_with' => 'Uzupełnij pole :attribute.',
    'string' => 'Pole :attribute musi być tekstem.',
    'unique' => 'Taka wartość pola :attribute już istnieje.',
    'url' => 'Wpisz pełny adres, zaczynający się od https://.',
];
