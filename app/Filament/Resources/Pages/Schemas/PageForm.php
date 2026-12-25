<?php

declare(strict_types=1);

namespace App\Filament\Resources\Pages\Schemas;

use App\Enums\PageKey;
use App\Filament\Forms\PhotoFields;
use App\Filament\Forms\VariableFields;
use App\Models\Page;
use App\Rules\KnownVariables;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;

/**
 * Sekcje idą w kolejności strony. Puste pole nie pokazuje się klientowi.
 */
class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components(fn (Page $record): array => [
                VariableFields::list(),
                ...match ($record->key) {
                    PageKey::Home => self::home(),
                    PageKey::HowItWorks => self::howItWorks(),
                    PageKey::About => self::about(),
                    PageKey::Contact => self::contact(),
                },
                Section::make('Wyszukiwarka')
                    ->description('Puste pola strona uzupełni sama.')
                    ->components([
                        VariableFields::plain('seo_title')->label('Tytuł w Google')->maxLength(70),
                        VariableFields::plain('seo_description')->label('Opis w Google')->helperText('Najlepiej 140–155 znaków.')->maxLength(160),
                    ]),
            ]);
    }

    /** @return list<Component> */
    private static function home(): array
    {
        return [
            Section::make('Zdjęcie z tytułem')->components([
                VariableFields::plain('content.tagline')->label('Hasło')->helperText('Stoi pod napisem „Era Campera.”.')->required()->maxLength(60),
                self::photo('content.hero_photo', 'Zdjęcie główne'),
                Text::make('Tytuł leży na górze zdjęcia, dlatego wybierz szerokie zdjęcie z jasnym niebem.'),
                Toggle::make('content.photos_are_illustrative')->label('Podpisuj zdjęcia na tej stronie „zdjęcie poglądowe”'),
            ]),
            Section::make('Wstęp i karta zapytania')->components([
                VariableFields::plain('content.intro_title')->label('Pierwsze zdanie')->required()->maxLength(120),
                self::text('content.intro_text')->label('Tekst'),
                self::text('content.inquiry_text')->label('Tekst w karcie zapytania'),
            ]),
            Section::make('Cennik')
                ->description('Ceny zmienisz w „Sezonach”, a kampery i ich zdjęcia w „Kamperach”.')
                ->components([
                    self::text('content.pricing_text')->label('Tekst'),
                    VariableFields::editor('content.pricing_included')->label('Pod cenami'),
                ]),
            Section::make('Kroki')->components([
                VariableFields::plain('content.steps_title')->label('Tytuł')->required()->maxLength(80),
                self::boxes('content.steps', needsText: false)->label('Kroki')->addActionLabel('Dodaj krok'),
                self::photo('content.steps_photo', 'Zdjęcie'),
            ]),
            Section::make('Pierwszy raz kamperem?')->components([
                VariableFields::plain('content.first_title')->label('Tytuł')->required()->maxLength(80),
                self::text('content.first_text')->label('Tekst'),
                self::tags('content.first_items', 'not_regex:/[{}]/')
                    ->label('Pokażemy Ci m.in., jak…')
                    ->helperText('Każdą pozycję zatwierdź klawiszem Enter. Zmienne tu nie działają.')
                    ->validationMessages(['*.not_regex' => 'W tej liście zmienne nie działają. Wpisz zwykły tekst.']),
                self::photo('content.first_photo', 'Zdjęcie'),
            ]),
            Section::make('Zakończenie')->components([
                VariableFields::plain('content.final_kicker')->label('Tekst nad tytułem')->maxLength(80),
                VariableFields::plain('content.final_title')->label('Tytuł')->required()->maxLength(80),
                self::text('content.final_text')->label('Tekst w karcie zapytania'),
                self::photo('content.final_photo', 'Zdjęcie'),
            ]),
            Section::make('Instagram')
                ->description('Sekcja pokaże się, gdy wpiszesz tytuł, a w danych firmy jest adres profilu na Instagramie.')
                ->components([
                    VariableFields::plain('content.instagram_title')->label('Tytuł')->maxLength(80),
                    self::text('content.instagram_text')->label('Tekst'),
                ]),
        ];
    }

    /** @return list<Component> */
    private static function howItWorks(): array
    {
        return [
            Section::make('Wstęp')->components([self::text('content.intro')->label('Tekst')]),
            Section::make('Od zapytania do wyjazdu')->components([self::boxes('content.steps')->label('Kroki')->addActionLabel('Dodaj krok')]),
            Section::make('Po powrocie')->components([self::boxes('content.after')->label('Pozycje')->addActionLabel('Dodaj pozycję')]),
            Section::make('Spakuj ze sobą')->components([
                self::tags('content.packing')
                    ->label('Lista')
                    ->helperText('Każdą pozycję zatwierdź klawiszem Enter. Listę „W kamperze już jest” zmienisz w „W cenie najmu”.'),
            ]),
        ];
    }

    /** @return list<Component> */
    private static function about(): array
    {
        return [
            Section::make('Wstęp')->components([self::text('content.intro')->label('Tekst')]),
            Section::make('Kim jesteśmy')->components([
                VariableFields::editor('content.who_text')->label('Tekst'),
                self::photo('content.who_photo', 'Zdjęcie kamperów'),
            ]),
            Section::make('Kto za tym stoi')
                ->description('Sekcja pojawi się na stronie, gdy będzie i tekst, i zdjęcie.')
                ->components([
                    VariableFields::editor('content.team_text')->label('Tekst'),
                    self::photo('content.team_photo', 'Zdjęcie właścicieli albo zespołu'),
                ]),
            Section::make('Jak pracujemy')->components([self::boxes('content.values')->label('Zasady')->addActionLabel('Dodaj zasadę')]),
        ];
    }

    /** @return list<Component> */
    private static function contact(): array
    {
        return [
            Section::make('Wstęp')->components([self::text('content.intro')->label('Tekst')]),
            Section::make('Dojazd')
                ->description('Telefon, adres, opis dojazdu i link do trasy zmienisz w „Danych firmy”.')
                ->components([self::photo('content.map_photo', 'Obraz mapy')]),
        ];
    }

    private static function text(string $name): Textarea
    {
        return Textarea::make($name)
            ->rows(4)
            ->trim()
            ->helperText('Każde zdanie w osobnym wierszu. Na stronie połączą się w jeden akapit.')
            ->maxLength(1000)
            ->rule(new KnownVariables);
    }

    private static function tags(string $name, string|KnownVariables $rule = new KnownVariables): TagsInput
    {
        return TagsInput::make($name)
            ->placeholder('Dodaj')
            ->trim()
            ->reorderable()
            ->nestedRecursiveRules(['string', 'max:200', $rule]);
    }

    private static function boxes(string $name, bool $needsText = true): Repeater
    {
        return Repeater::make($name)
            ->defaultItems(0)
            ->maxItems(12)
            ->schema([
                VariableFields::plain('title')->label('Tytuł')->required()->maxLength(80),
                self::text('text')->label('Tekst')->required($needsText)->helperText($needsText ? null : 'Bez tekstu klient widzi sam tytuł.'),
            ]);
    }

    private static function photo(string $name, string $label): Group
    {
        return Group::make(PhotoFields::make($label, Page::PHOTO_DIRECTORY, fn (): bool => false))->statePath($name)->columns(2);
    }
}
