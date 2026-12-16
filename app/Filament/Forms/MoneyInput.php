<?php

declare(strict_types=1);

namespace App\Filament\Forms;

use Filament\Forms\Components\TextInput;

/**
 * Pole kwoty: obsługa wpisuje złote, w bazie są grosze.
 */
class MoneyInput extends TextInput
{
    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->suffix('zł')
            ->numeric()
            ->step('0.01')
            ->rule('decimal:0,2')
            ->minValue(0)
            ->maxValue(100000)
            ->formatStateUsing(fn (?int $state): int|float|null => $state === null ? null : $state / 100)
            ->dehydrateStateUsing(fn (string|int|float|null $state): ?int => blank($state) ? null : (int) round((float) $state * 100));
    }
}
