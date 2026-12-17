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
                VariableFields::list(),
                ...match ($record->key) {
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

    private static function boxes(string $name): Repeater
    {
        return Repeater::make($name)
            ->defaultItems(0)
            ->maxItems(12)
            ->schema([
                VariableFields::plain('title')->label('Tytuł')->required()->maxLength(80),
                self::text('text')->label('Tekst')->required(),
            ]);
    }

    private static function photo(string $name, string $label): Group
    {
        return Group::make(PhotoFields::make($label, Page::PHOTO_DIRECTORY, fn (): bool => false))->statePath($name)->columns(2);
    }
}
