<?php

declare(strict_types=1);

namespace App\Filament\Resources\Seasons\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SeasonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nazwa')
                    ->placeholder('Sezon niski')
                    ->required()
                    ->maxLength(60)
                    ->unique(ignoreRecord: true),
                TextInput::make('dates_label')
                    ->label('Terminy')
                    ->helperText('Tekst widoczny w cenniku, np. „listopad–marzec”.')
                    ->required()
                    ->maxLength(255),
                // Obsługa wpisuje złote, w bazie są grosze.
                TextInput::make('price_per_day_grosze')
                    ->label('Cena za dobę')
                    ->helperText('Brutto. Ta sama dla wszystkich kamperów.')
                    ->suffix('zł')
                    ->required()
                    ->numeric()
                    ->step('0.01')
                    ->rule('decimal:0,2')
                    ->minValue(1)
                    ->maxValue(10000)
                    ->formatStateUsing(fn (?int $state): int|float|null => $state === null ? null : $state / 100)
                    ->dehydrateStateUsing(fn (string|int|float $state): int => (int) round((float) $state * 100)),
                TextInput::make('min_days')
                    ->label('Minimum')
                    ->helperText('Najkrótszy najem w tym sezonie.')
                    ->suffix('dób')
                    ->required()
                    ->integer()
                    ->minValue(1)
                    ->maxValue(60),
            ]);
    }
}
