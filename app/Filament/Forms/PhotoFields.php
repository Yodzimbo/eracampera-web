<?php

declare(strict_types=1);

namespace App\Filament\Forms;

use App\Actions\StorePhoto;
use App\Models\Contracts\HasPhotos;
use App\Rules\ReadablePhoto;
use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Database\Eloquent\Model;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * Zdjęcie z opisem, dla rekordu z interfejsem HasPhotos. Rozmiar wpisuje serwer po zapisaniu pliku.
 */
class PhotoFields
{
    /**
     * @param  string  $directory  katalog na dysku ze zdjęciami
     * @param  Closure(Get): bool  $isRequired
     * @return list<Component>
     */
    public static function make(string $label, string $directory, Closure $isRequired): array
    {
        return [
            FileUpload::make('path')
                ->label($label)
                // Opis bez zdjęcia znaczy, że plik zniknął przypadkiem, np. przy upuszczeniu nowego na stary.
                ->required(fn (Get $get): bool => ($isRequired)($get) || filled($get('alt')))
                ->disk(HasPhotos::PHOTO_DISK)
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
                // Bez tego podmieniona ścieżka pozwoliłaby usunąć plik innego rekordu.
                ->preventFilePathTampering(allowFilePathUsing: fn (string $file, ?Model $record): bool => $record instanceof HasPhotos && in_array($file, $record->photoPaths(), strict: true))
                ->saveUploadedFileUsing(function (TemporaryUploadedFile $file, Set $set) use ($directory): string {
                    $photo = app(StorePhoto::class)->handle($file, HasPhotos::PHOTO_DISK, $directory);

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
                // Zmienne z tekstów stron tu nie działają, więc nawias wyszedłby na stronę.
                ->rule('not_regex:/[{}]/')
                ->validationMessages(['not_regex' => 'Opisz zdjęcie zwykłym tekstem, bez nawiasów { }.'])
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
}
