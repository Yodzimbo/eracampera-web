<?php

declare(strict_types=1);

namespace App\Filament\Resources\Pages\Schemas;

use App\Enums\PageKey;
use App\Filament\Forms\PhotoFields;
use App\Models\Page;
use App\Rules\KnownVariables;
use App\View\ContentVariables;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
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
                self::variables(),
                ...match ($record->key) {
                    PageKey::HowItWorks => self::howItWorks(),
                    PageKey::About => self::about(),
                    PageKey::Contact => self::contact(),
                },
                Section::make('Wyszukiwarka')
                    ->description('Puste pola strona uzupełni sama.')
                    ->components([
                        self::plain('seo_title')->label('Tytuł w Google')->maxLength(70),
                        self::plain('seo_description')->label('Opis w Google')->helperText('Najlepiej 140–155 znaków.')->maxLength(160),
                    ]),
            ]);
    }

    /** @return list<Component> */
    private static function howItWorks(): array
    {
        return [
            Section::make('Wstęp')->components([self::text('content.intro')->label('Tekst')]),
            Section::make('Od zapytania do zwrotu kaucji')->components([self::boxes('content.steps')->label('Kroki')->addActionLabel('Dodaj krok')]),
            Section::make('Spakuj ze sobą')->components([
                TagsInput::make('content.packing')
                    ->label('Lista')
                    ->placeholder('Dodaj')
                    ->helperText('Każdą pozycję zatwierdź klawiszem Enter. Listę „W kamperze już jest” zmienisz w „W cenie najmu”.')
                    ->trim()
                    ->reorderable()
                    ->nestedRecursiveRules(['string', 'max:200', new KnownVariables]),
            ]),
        ];
    }

    /** @return list<Component> */
    private static function about(): array
    {
        return [
            Section::make('Wstęp')->components([self::text('content.intro')->label('Tekst')]),
            Section::make('Kim jesteśmy')->components([
                self::richText('content.who_text'),
                self::photo('content.who_photo', 'Zdjęcie kamperów'),
            ]),
            Section::make('Kto za tym stoi')
                ->description('Sekcja pojawi się na stronie, gdy będzie i tekst, i zdjęcie.')
                ->components([
                    self::richText('content.team_text'),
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

    private static function variables(): Section
    {
        return Section::make('Zmienne')
            ->description('Zamiast liczby wpisz w polu „Tekst” zmienną. Wartości zmienisz w „Warunkach najmu” i „Danych firmy”. Zdanie ze zmienną bez wartości nie pokaże się na stronie.')
            ->collapsed()
            ->components([
                TextEntry::make('variables')
                    ->hiddenLabel()
                    ->state(fn (): array => collect(ContentVariables::current()->values)
                        ->map(fn (?string $value, string $name): string => "{{$name}} – ".($value ?? 'brak wartości'))
                        ->values()->all())
                    ->listWithLineBreaks(),
            ]);
    }

    /** Krótkie pole bez zmiennych: tytuł nie może zniknąć tylko dlatego, że brakuje wartości. */
    private static function plain(string $name): TextInput
    {
        return TextInput::make($name)
            ->trim()
            ->rule('not_regex:/[{}]/')
            ->validationMessages(['not_regex' => 'W tym polu zmienne nie działają. Wpisz zwykły tekst.']);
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

    private static function boxes(string $name): Repeater
    {
        return Repeater::make($name)
            ->defaultItems(0)
            ->maxItems(12)
            ->schema([
                self::plain('title')->label('Tytuł')->required()->maxLength(80),
                self::text('text')->label('Tekst')->required(),
            ]);
    }

    private static function richText(string $name): RichEditor
    {
        return RichEditor::make($name)
            ->label('Tekst')
            ->toolbarButtons([['bold']])
            ->helperText('Akapit ze zmienną bez wartości nie pokaże się na stronie.')
            ->maxLength(5000)
            ->rule(new KnownVariables)
            // Pusty edytor oddaje „<p></p>”, a puste pole ma być puste także w bazie.
            ->dehydrateStateUsing(fn (?string $state): ?string => blank(strip_tags((string) $state)) ? null : $state);
    }

    private static function photo(string $name, string $label): Group
    {
        return Group::make(PhotoFields::make($label, Page::PHOTO_DIRECTORY, fn (): bool => false))->statePath($name)->columns(2);
    }
}
