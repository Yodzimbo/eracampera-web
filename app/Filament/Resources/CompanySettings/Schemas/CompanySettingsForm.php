<?php

declare(strict_types=1);

namespace App\Filament\Resources\CompanySettings\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CompanySettingsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Kontakt')
                    ->description('Telefon, e-mail i adres odbioru są na każdej stronie. Puste pole nie pokazuje się klientowi.')
                    ->columns(2)
                    ->components([
                        self::phone('phone')->label('Telefon'),
                        TextInput::make('email')->label('E-mail')->helperText('Widać go na stronie. Tu przychodzi też kopia każdego zapytania.')->trim()->email()->maxLength(255),
                        TextInput::make('pickup_address')
                            ->label('Adres odbioru i zwrotu')
                            ->columnSpanFull()
                            ->maxLength(255),
                        self::phone('emergency_phone')->label('Telefon awaryjny'),
                        Toggle::make('emergency_phone_is_24h')->label('Telefon awaryjny działa całą dobę')->inline(false),
                    ]),
                Section::make('Dane rejestrowe')
                    ->columns(2)
                    ->components([
                        TextInput::make('legal_name')->label('Nazwa firmy')->maxLength(255),
                        TextInput::make('legal_form')->label('Forma prawna')->maxLength(255),
                        TextInput::make('registered_address')->label('Adres siedziby')->columnSpanFull()->maxLength(255),
                        TextInput::make('nip')
                            ->label('NIP')
                            ->trim()
                            ->maxLength(13)
                            ->regex('/^\d([ -]?\d){9}$/')
                            ->validationMessages(['regex' => 'NIP ma 10 cyfr, np. 123-456-78-90.']),
                        TextInput::make('regon')
                            ->label('REGON')
                            ->trim()
                            ->regex('/^(\d{9}|\d{14})$/')
                            ->validationMessages(['regex' => 'REGON ma 9 albo 14 cyfr.']),
                    ]),
                Section::make('Godziny i odpowiedź')
                    ->columns(2)
                    ->components([
                        TextInput::make('contact_hours')->label('Godziny kontaktu')->maxLength(255),
                        TextInput::make('response_time')
                            ->label('Czas odpowiedzi na zapytanie')
                            ->placeholder('w ciągu 24 godzin')
                            ->maxLength(255),
                        TextInput::make('pickup_hours')->label('Godziny wydania')->maxLength(255),
                        TextInput::make('return_hours')->label('Godziny zwrotu')->maxLength(255),
                    ]),
                Section::make('Dojazd')
                    ->components([
                        Textarea::make('directions')->label('Opis dojazdu')->rows(3)->maxLength(2000),
                        Textarea::make('customer_parking')
                            ->label('Parking dla auta klienta')
                            ->helperText('Czy można zostawić auto na czas wyjazdu i na jakich zasadach.')
                            ->rows(2)
                            ->maxLength(1000),
                        self::link('map_url')->label('Link do mapy'),
                    ]),
                Section::make('Profile w sieci')
                    ->components([
                        self::link('instagram_url')->label('Instagram'),
                        self::link('facebook_url')->label('Facebook'),
                        self::link('google_reviews_url')->label('Opinie Google'),
                    ]),
                Section::make('Formularz zapytania')
                    ->components([
                        RichEditor::make('inquiry_privacy_notice')
                            ->label('Klauzula o danych osobowych')
                            ->toolbarButtons([['bold', 'italic', 'link']])
                            ->maxLength(5000)
                            // Pusty edytor oddaje „<p></p>”, a puste pole ma być puste także w bazie.
                            ->dehydrateStateUsing(fn (?string $state): ?string => blank(strip_tags((string) $state)) ? null : $state),
                    ]),
            ]);
    }

    private static function phone(string $name): TextInput
    {
        return TextInput::make($name)
            ->trim()
            ->tel()
            // Polski numer ma 9 cyfr, zagraniczny z kierunkowym od 8 do 15.
            ->telRegex('/^(\+48([ ()-]*\d){9}|\+(?!48)([ ()-]*\d){8,15}|\d([ -]?\d){8})$/')
            ->maxLength(30)
            ->validationMessages(['regex' => 'Wpisz 9 cyfr albo numer z „+” i kierunkowym kraju.']);
    }

    private static function link(string $name): TextInput
    {
        return TextInput::make($name)
            ->placeholder('https://')
            ->trim()
            ->rule('url:http,https')
            ->maxLength(2048);
    }
}
