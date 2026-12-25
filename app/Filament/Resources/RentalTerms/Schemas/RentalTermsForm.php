<?php

declare(strict_types=1);

namespace App\Filament\Resources\RentalTerms\Schemas;

use App\Enums\PetPolicy;
use App\Filament\Forms\MoneyInput;
use Closure;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class RentalTermsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Kierowca')
                    ->columns(2)
                    ->components([
                        self::number('min_driver_age', 18, 99)->label('Minimalny wiek')->suffix('lat'),
                        self::number('min_license_years', 0, 50)->label('Prawo jazdy od co najmniej')->suffix('lat'),
                        TagsInput::make('pickup_documents')
                            ->label('Dokumenty na odbiór')
                            ->placeholder('Dodaj dokument')
                            ->helperText('Małą literą, np. „prawo jazdy”. Ta sama lista jest wszędzie na stronie.')
                            ->trim()
                            ->reorderable()
                            ->nestedRecursiveRules(['string', 'max:120'])
                            ->columnSpanFull(),
                    ]),
                Section::make('Kaucja i szkody')
                    ->columns(2)
                    ->components([
                        MoneyInput::make('deposit_grosze')->label('Kaucja'),
                        TextInput::make('deposit_method')->label('Forma wpłaty')->placeholder('przelew')->maxLength(255),
                        self::number('deposit_return_days', 1, 365)->label('Zwrot, gdy protokół jest bez uwag')->suffix('dni'),
                        self::number('deposit_settlement_days', 1, 365)->label('Zwrot, gdy trzeba coś rozliczyć')->suffix('dni'),
                        MoneyInput::make('damage_excess_grosze')->label('Udział własny w szkodzie, najwyżej'),
                    ]),
                Section::make('Płatności')
                    ->columns(2)
                    ->components([
                        self::number('advance_percent', 1, 100)->label('Zadatek')->suffix('%'),
                        self::number('advance_due_days', 1, 365)->label('Termin wpłaty zadatku')->suffix('dni'),
                        self::number('balance_due_days', 0, 365)->label('Termin dopłaty')->suffix('dni przed odbiorem'),
                        MoneyInput::make('service_fee_grosze')
                            ->label('Opłata serwisowa')
                            ->helperText('0 znaczy „bez opłaty”. Puste pole: jeszcze nie ustalone.'),
                        self::number('custom_quote_after_days', 1, 365)
                            ->label('Wycena indywidualna, gdy najem jest dłuższy niż')
                            ->suffix('dni'),
                    ]),
                Section::make('Zasady w trasie')
                    ->columns(2)
                    ->components([
                        TextInput::make('mileage_limit')->label('Limit kilometrów')->placeholder('3000 km na tydzień. Każdy dodatkowy kilometr: 2 zł')->helperText('Bez kropki na końcu. Stoi pod cenami i w FAQ.')->columnSpanFull()->maxLength(255),
                        Select::make('pet_policy')->label('Zwierzęta')->options(PetPolicy::class)->placeholder('Jeszcze nie ustalone')->live(),
                        MoneyInput::make('pet_fee_grosze')
                            ->label('Opłata za zwierzęta')->helperText('Za cały najem.')
                            ->visible(fn (Get $get): bool => $get('pet_policy') === PetPolicy::WithConsent),
                        TagsInput::make('excluded_countries')
                            ->label('Kraje, do których nie wolno wyjechać')
                            ->placeholder('Dodaj kraj')
                            ->nestedRecursiveRules(['string', 'max:60'])
                            ->columnSpanFull(),
                    ]),
                Section::make('Rezygnacja')
                    ->components([
                        Repeater::make('cancellation_tiers')
                            ->label('Progi')
                            ->helperText('Ile ceny najmu zatrzymujemy, gdy klient zrezygnuje co najmniej tyle dni przed odbiorem.')
                            ->addActionLabel('Dodaj próg')
                            ->rule(fn (): Closure => function (string $attribute, array $value, Closure $fail): void {
                                if ($value !== [] && ! in_array('0', array_map(strval(...), array_column($value, 'days_before')), true)) {
                                    $fail('Dodaj próg „0 dni”, żeby progi obejmowały każdy dzień do odbioru.');
                                }

                                $retained = collect($value)->sortByDesc(fn (array $tier): int => (int) $tier['days_before'])->map(fn (array $tier): int => (int) $tier['retained_percent']);
                                if ($retained->values()->all() !== $retained->sort()->values()->all()) {
                                    $fail('Im bliżej odbioru, tym zatrzymana kwota może być tylko większa albo taka sama.');
                                }
                            })
                            ->defaultItems(0)
                            ->columns(2)
                            ->schema([
                                self::number('days_before', 0, 365)->label('Dni przed odbiorem, co najmniej')->required()->distinct(),
                                self::number('retained_percent', 0, 100)->label('Zatrzymujemy')->suffix('% ceny najmu')->required(),
                            ]),
                    ]),
                Section::make('Opłaty dodatkowe')
                    ->components([
                        Repeater::make('extra_charges')
                            ->label('Opłaty')
                            ->helperText('Naliczane po zwrocie, np. za spóźnienie albo nieopróżnioną kasetę WC.')
                            ->addActionLabel('Dodaj opłatę')
                            ->defaultItems(0)
                            ->columns(2)
                            ->schema([
                                TextInput::make('name')->label('Za co')->required()->maxLength(120),
                                MoneyInput::make('amount_grosze')->label('Kwota')->required(),
                                TextInput::make('unit')->label('Jednostka')->placeholder('za godzinę')->maxLength(60),
                                TextInput::make('action')->label('Co robi klient, żeby nie płacić')->placeholder('Oddajesz kampera o umówionej godzinie')->maxLength(120),
                            ]),
                    ]),
            ]);
    }

    private static function number(string $name, int $min, int $max): TextInput
    {
        return TextInput::make($name)->integer()->minValue($min)->maxValue($max);
    }
}
