<?php

declare(strict_types=1);

namespace App\Filament\Resources\Seasons\Schemas;

use App\Data\YearPeriod;
use App\Filament\Forms\MoneyInput;
use App\Models\Season;
use App\Rules\SeparatePeriods;
use Closure;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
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
                Repeater::make('periods')
                    ->label('Terminy')
                    ->helperText('Dzień i miesiąc, co rok te same, np. od 1.11 do 31.03. Sezony nie mogą na siebie nachodzić.')
                    ->addActionLabel('Dodaj okres')
                    ->required()
                    ->minItems(1)
                    ->columns(2)
                    ->columnSpanFull()
                    ->rule(fn (?Season $record): SeparatePeriods => new SeparatePeriods($record))
                    ->schema([
                        self::day('from')->label('Od')->placeholder('1.11'),
                        self::day('to')->label('Do')->placeholder('31.03'),
                        TextInput::make('name')->label('Nazwa okresu')->placeholder('majówka')->helperText('Tylko gdy okres ma własną nazwę.')->maxLength(60)->requiredWith('min_days'),
                        TextInput::make('min_days')->label('Własne minimum')->helperText('Tylko gdy jest inne niż w całym sezonie.')->suffix('dób')->integer()->minValue(1)->maxValue(60),
                    ]),
                Toggle::make('includes_easter')
                    ->label('Wielkanoc należy do tego sezonu')
                    ->helperText('Od Wielkiego Piątku do Poniedziałku Wielkanocnego. Datę strona liczy sama. Zaznacz tylko w jednym sezonie.')
                    ->columnSpanFull(),
            ]);
    }

    private static function day(string $name): TextInput
    {
        return TextInput::make($name)
            ->required()
            ->rule(fn (): Closure => function (string $attribute, ?string $value, Closure $fail): void {
                if (YearPeriod::parseDay($value) === null) {
                    $fail('Wpisz dzień i miesiąc, np. 1.11.');
                }
            })
            ->formatStateUsing(fn (?string $state): ?string => $state === null ? null : YearPeriod::displayDay($state))
            ->dehydrateStateUsing(fn (?string $state): ?string => YearPeriod::parseDay($state));
    }
}
