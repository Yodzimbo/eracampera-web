<?php

declare(strict_types=1);

namespace App\Filament\Resources\Seasons\Schemas;

use App\Filament\Forms\MoneyInput;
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
                MoneyInput::make('price_per_day_grosze')
                    ->label('Cena za dobę')
                    ->helperText('Brutto. Ta sama dla wszystkich kamperów.')
                    ->required()
                    ->minValue(1)
                    ->maxValue(10000),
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
