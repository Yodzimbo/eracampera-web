<?php

declare(strict_types=1);

namespace App\Filament\Resources\Campers\Schemas;

use App\Actions\StorePhoto;
use App\Enums\BodyType;
use App\Enums\Gearbox;
use App\Enums\LicenceCategory;
use App\Enums\PublicationStatus;
use App\Models\Camper;
use App\Rules\ReadablePhoto;
use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * Sekcje idą w kolejności karty kampera (docs/design/standard-karty-kampera.md).
 */
class CamperForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Kamper')
                    ->description('Szkic widzisz tylko w panelu. Puste pole nie pokazuje się klientowi.')
                    ->columns(2)
                    ->components([
                        TextInput::make('brand')->label('Marka')->placeholder('Elnagh')->trim()->required()->maxLength(60),
                        TextInput::make('model_name')->label('Model')->placeholder('Baron 573')->trim()->required()->maxLength(60),
                        self::key('slug')
                            ->label('Adres strony')
                            ->prefix('/kampery/')
                            ->helperText('Po publikacji nie zmieniaj: stare linki przestaną działać.')
                            // Ten adres ma porównanie kamperów.
                            ->notIn(['porownaj']),
                        self::key('class_key')
                            ->label('Klucz klasy w Vanyard')
                            ->helperText('Taki sam jak w Vanyard. Po nim zapytanie trafia do właściwego modelu.'),
                        Select::make('body_type')->label('Typ zabudowy')->options(BodyType::class)->required(),
                        self::number('units_count', 1, 99)
                            ->label('Liczba aut')
                            ->helperText('Jednakowe auta to jeden kamper.')
                            ->default(1)
                            ->required(),
                        Select::make('status')
                            ->label('Status')
                            ->options(PublicationStatus::class)
                            ->default(PublicationStatus::Draft)
                            ->selectablePlaceholder(false)
                            ->required()
                            // Od statusu zależy, które pola są wymagane.
                            ->live(),
                    ]),
                Section::make('Zdjęcia')
                    ->components([
                        Group::make(self::photo('Zdjęcie główne', fn (Get $get): bool => $get('../status') === PublicationStatus::Published))
                            ->statePath('main_photo')
                            ->columns(2),
                        Repeater::make('gallery')
                            ->label('Galeria')
                            ->helperText('Kolejność: część dzienna, łóżka, kuchnia, łazienka, tył.')
                            ->addActionLabel('Dodaj zdjęcie')
                            ->defaultItems(0)
                            ->maxItems(12)
                            ->columns(2)
                            ->schema(self::photo('Zdjęcie', fn (): bool => true)),
                        Toggle::make('photos_are_illustrative')
                            ->label('Zdjęcia poglądowe')
                            ->helperText('Włącz, dopóki nie ma zdjęć naszego auta. Przy zdjęciach będzie dopisek.'),
                    ]),
                Section::make('Najważniejsze w skrócie')
                    ->columns(2)
                    ->components([
                        self::number('seats', 1, 9)->label('Miejsca do jazdy')->required(self::whenPublished(...)),
                        self::number('sleeps', 1, 9)->label('Miejsca do spania')->required(self::whenPublished(...)),
                        TextInput::make('length_cm')
                            ->label('Długość')
                            ->suffix('m')
                            ->numeric()
                            ->step('0.01')
                            ->rule('decimal:0,2')
                            ->minValue(3)
                            ->maxValue(12)
                            ->validationMessages(['decimal' => 'Podaj długość z dokładnością do centymetra, np. 7.41.'])
                            ->required(self::whenPublished(...))
                            // Na ekranie metry, w bazie centymetry.
                            ->formatStateUsing(fn (?int $state): int|float|null => $state === null ? null : $state / 100)
                            ->dehydrateStateUsing(fn (string|int|float|null $state): ?int => blank($state) ? null : (int) round((float) $state * 100)),
                        Select::make('gearbox')->label('Skrzynia biegów')->options(Gearbox::class),
                        Select::make('licence_category')->label('Prawo jazdy')->options(LicenceCategory::class),
                        self::number('production_year', 2000, now()->year + 1)->label('Rok produkcji'),
                        self::tags('best_for')
                            ->label('Dla kogo')
                            ->columnSpanFull()
                            ->helperText('2–3 sytuacje, np. „rodzina z dziećmi”. Każdą zatwierdź klawiszem Enter.')
                            ->required(self::whenPublished(...)),
                        TextInput::make('alternative_question')
                            ->label('Kiedy polecić inny model')
                            ->placeholder('Potrzebujesz 5 miejsc?')
                            ->maxLength(255)
                            ->requiredWith('alternative_id'),
                        Select::make('alternative_id')
                            ->label('Inny model')
                            ->relationship('alternative', 'model_name', ignoreRecord: true)
                            ->requiredWith('alternative_question'),
                    ]),
                Section::make('Kafel na liście kamperów')
                    ->components([
                        TextInput::make('beds_summary')
                            ->label('Łóżka jednym zdaniem')
                            ->placeholder('Dwa pojedyncze łóżka z tyłu i podwójne nad kabiną.')
                            ->maxLength(255)
                            ->required(self::whenPublished(...)),
                        self::tags('highlights')->label('Atuty')->helperText('Np. „markiza”. Każdy zatwierdź klawiszem Enter.'),
                    ]),
                Section::make('Wnętrze')
                    ->description('Od przodu do tyłu. Strefę, której auto nie ma, zostaw pustą.')
                    ->columns(2)
                    ->components([
                        self::zone('living_area')->label('Część dzienna'),
                        self::zone('above_living_area')->label('Nad częścią dzienną'),
                        self::zone('above_cab')->label('Nad kabiną'),
                        self::zone('kitchen')->label('Kuchnia'),
                        self::zone('bathroom')->label('Łazienka'),
                        self::zone('rear')->label('Z tyłu'),
                        Group::make(self::photo('Rzut wnętrza, przód z lewej', fn (): bool => false))
                            ->statePath('floor_plan')
                            ->columns(2)
                            ->columnSpanFull(),
                    ]),
                Section::make('Wyposażenie w cenie')
                    ->description('Tylko to, co doposażamy. Każdą pozycję zatwierdź klawiszem Enter. Wybieraj z podpowiedzi, żeby nazwy były takie same we wszystkich kamperach.')
                    ->columns(2)
                    ->components([
                        self::tags('equipment_inside')->label('W środku')->suggestions(fn (): array => self::known('equipment_inside')),
                        self::tags('equipment_outside')->label('Na zewnątrz')->suggestions(fn (): array => self::known('equipment_outside')),
                    ]),
                Section::make('Parametry techniczne')
                    ->columns(2)
                    ->components([
                        TextInput::make('engine')->label('Silnik')->placeholder('Fiat Ducato, 140 KM')->maxLength(255),
                        self::number('gross_weight_kg', 1000, 12000)->label('Dopuszczalna masa całkowita')->suffix('kg'),
                        TextInput::make('heating')->label('Ogrzewanie')->maxLength(255),
                        self::number('water_tank_l', 1, 500)->label('Zbiornik wody')->suffix('l'),
                        TextInput::make('windows')->label('Okna')->maxLength(255),
                        TextInput::make('power_supply')->label('Prąd')->maxLength(255),
                        TextInput::make('storage_space')->label('Schowki')->maxLength(255),
                        TextInput::make('specs_note')
                            ->label('Dopisek pod parametrami')
                            ->helperText('Np. skąd są dane, dopóki nie potwierdzą ich dokumenty auta.')
                            ->maxLength(255),
                    ]),
                Section::make('Wyszukiwarka')
                    ->description('Puste pola strona uzupełni sama.')
                    ->components([
                        TextInput::make('seo_title')->label('Tytuł w Google')->maxLength(70),
                        TextInput::make('seo_description')->label('Opis w Google')->helperText('Najlepiej 140–155 znaków.')->maxLength(160),
                    ]),
            ]);
    }

    private static function whenPublished(Get $get): bool
    {
        return $get('status') === PublicationStatus::Published;
    }

    private static function key(string $name): TextInput
    {
        return TextInput::make($name)
            ->placeholder('baron-573')
            ->trim()
            ->required()
            ->maxLength(80)
            ->regex('/^[a-z0-9]+(-[a-z0-9]+)*$/')
            ->unique(ignoreRecord: true)
            ->validationMessages([
                'regex' => 'Użyj małych liter bez polskich znaków, cyfr i myślników, np. baron-573.',
                'not_in' => 'Ten adres jest zajęty przez inną stronę.',
            ]);
    }

    private static function number(string $name, int $min, int $max): TextInput
    {
        return TextInput::make($name)->integer()->minValue($min)->maxValue($max);
    }

    private static function tags(string $name): TagsInput
    {
        return TagsInput::make($name)
            ->placeholder('Dodaj')
            ->trim()
            ->reorderable()
            ->nestedRecursiveRules(['string', 'max:120']);
    }

    private static function zone(string $name): RichEditor
    {
        return RichEditor::make($name)
            ->toolbarButtons([['bold']])
            ->maxLength(1000)
            // Pusty edytor oddaje „<p></p>”, a puste pole ma być puste także w bazie.
            ->dehydrateStateUsing(fn (?string $state): ?string => blank(strip_tags((string) $state)) ? null : $state);
    }

    /**
     * Zdjęcie z opisem. Rozmiar wpisuje serwer po zapisaniu pliku.
     *
     * @param  Closure(Get): bool  $isRequired
     * @return list<Component>
     */
    private static function photo(string $label, Closure $isRequired): array
    {
        return [
            FileUpload::make('path')
                ->label($label)
                // Opis bez zdjęcia znaczy, że plik zniknął przypadkiem, np. przy upuszczeniu nowego na stary.
                ->required(fn (Get $get): bool => ($isRequired)($get) || filled($get('alt')))
                ->disk(Camper::PHOTO_DISK)
                ->image()
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(10 * 1024)
                ->rule(new ReadablePhoto)
                ->validationMessages([
                    'mimetypes' => 'Wybierz zdjęcie JPEG, PNG albo WebP.',
                    'max' => 'Zdjęcie może mieć najwyżej 10 MB.',
                    'required' => 'Dodaj zdjęcie. Jeśli ma go nie być, usuń też jego opis.',
                ])
                ->helperText('JPEG, PNG albo WebP, do 10 MB. Żeby podmienić zdjęcie, najpierw usuń stare krzyżykiem.')
                // Przeglądarka wysyła od razu mniejszy plik; o wyniku i tak decyduje serwer.
                ->automaticallyResizeImagesMode('contain')
                ->automaticallyResizeImagesToWidth((string) StorePhoto::MAX_SIDE)
                ->automaticallyResizeImagesToHeight((string) StorePhoto::MAX_SIDE)
                ->automaticallyUpscaleImagesWhenResizing(false)
                // Bez tego podmieniona ścieżka pozwoliłaby usunąć plik innego kampera.
                ->preventFilePathTampering(allowFilePathUsing: fn (string $file, ?Camper $record): bool => in_array($file, $record?->photoPaths() ?? [], strict: true))
                ->saveUploadedFileUsing(function (TemporaryUploadedFile $file, Set $set): string {
                    $photo = app(StorePhoto::class)->handle($file, Camper::PHOTO_DISK, Camper::PHOTO_DIRECTORY);

                    $set('width', $photo['width']);
                    $set('height', $photo['height']);

                    return $photo['path'];
                }),
            Textarea::make('alt')
                ->label('Opis zdjęcia')
                ->rows(2)
                ->trim()
                ->helperText('Co widać na zdjęciu. Czytają go osoby niewidome i wyszukiwarka.')
                ->maxLength(255)
                // Bez required(): po usunięciu zdjęcia przeglądarka dalej żądałaby opisu i blokowała zapis.
                ->requiredWith('path')
                ->markAsRequired(fn (Get $get): bool => filled($get('path'))),
            self::measured('width'),
            self::measured('height'),
        ];
    }

    /**
     * Rozmiar wpisany przy zapisie pliku. Filament oddałby wartość sprzed zapisu, więc czytamy bieżącą.
     */
    private static function measured(string $name): Hidden
    {
        return Hidden::make($name)->dehydrateStateUsing(fn (Hidden $component): ?int => $component->getRawState());
    }

    /**
     * Pozycje wpisane już w którymś kamperze.
     *
     * @return list<string>
     */
    private static function known(string $list): array
    {
        return Camper::query()->pluck($list)->flatten()->unique()->sort()->values()->all();
    }
}
