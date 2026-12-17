<?php

declare(strict_types=1);

namespace App\Filament\Resources\LegalDocuments\Schemas;

use App\Actions\StoreLegalFile;
use App\Enums\LegalDocumentStatus;
use App\Models\LegalDocument;
use App\Rules\FinishedLegalText;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class LegalDocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Dokument')->components([
                    TextInput::make('title')->label('Tytuł')->required()->trim()->maxLength(120)
                        ->rule(new FinishedLegalText, self::isApproved(...)),
                    Textarea::make('content')
                        ->label('Treść')
                        ->visible(fn (LegalDocument $record): bool => ! $record->key->isFile())
                        ->rows(24)
                        ->trim()
                        ->maxLength(100_000)
                        // Drugi nagłówek najwyższego poziomu na stronie myli czytniki ekranu i wyszukiwarkę (s00-8).
                        ->rule('not_regex:/^ {0,3}#(?!#)/m')
                        ->rule(new FinishedLegalText, self::isApproved(...))
                        ->required(self::isApproved(...))
                        ->validationMessages([
                            'not_regex' => 'Tytuł dokumentu ma osobne pole. Usuń z treści wiersz, który zaczyna się od jednego znaku #.',
                            'required' => 'Dokumentu bez treści nie da się zatwierdzić.',
                        ])
                        ->helperText('Każdy paragraf zacznij od wiersza „## § 1. Tytuł”: z tych wierszy powstaje spis. Działają też listy („1.”, „-”) i **pogrubienie**. Zmienne w nawiasach { } tu nie działają.'),
                    FileUpload::make('file_path')
                        ->label('Plik PDF')
                        ->visible(fn (LegalDocument $record): bool => $record->key->isFile())
                        ->disk(LegalDocument::FILE_DISK)
                        ->visibility('private')
                        ->acceptedFileTypes(['application/pdf'])
                        ->maxSize(10 * 1024)
                        // Nowy plik upuszczony na stary opróżnia pole. Zapis skasowałby wtedy oba, więc dodany plik można tylko zastąpić.
                        ->required(fn (Get $get, LegalDocument $record): bool => self::isApproved($get) || $record->file_path !== null)
                        ->validationMessages([
                            'mimetypes' => 'Wybierz plik PDF.',
                            'max' => 'Plik może mieć najwyżej 10 MB.',
                            'required' => 'Wybierz plik PDF. Dodany plik można tylko zastąpić nowym.',
                        ])
                        ->helperText('PDF do 10 MB. Klient pobierze go ze strony „Ogólne warunki najmu”, gdy oba dokumenty będą zatwierdzone. Żeby podmienić plik, najpierw usuń stary krzyżykiem.')
                        // Bez tego podmieniona ścieżka pozwoliłaby opublikować inny plik z dysku.
                        ->preventFilePathTampering(allowFilePathUsing: fn (string $file, LegalDocument $record): bool => $file === $record->file_path)
                        ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => app(StoreLegalFile::class)->handle($file)),
                ]),
                Section::make('Publikacja')->columns(2)->components([
                    Select::make('status')
                        ->label('Status')
                        ->options(LegalDocumentStatus::class)
                        ->helperText('Projekt widzisz tylko w podglądzie. Zatwierdzony klient widzi od razu.')
                        ->selectablePlaceholder(false)
                        ->required()
                        ->live()
                        ->columnSpanFull(),
                    DatePicker::make('effective_from')
                        ->label('Obowiązuje od')
                        ->required(self::isApproved(...)),
                    DatePicker::make('reviewed_at')
                        ->label('Data sprawdzenia przez prawnika')
                        ->required(self::isApproved(...))
                        ->maxDate(fn () => now('Europe/Warsaw')->endOfDay())
                        ->validationMessages(['before_or_equal' => 'Ta data nie może być w przyszłości.']),
                    Checkbox::make('is_confirmed')
                        ->label('Prawnik zatwierdził dokładnie tę wersję')
                        ->helperText('Zaznacz przy każdym zapisie zatwierdzonego dokumentu.')
                        ->visible(self::isApproved(...))
                        ->accepted()
                        ->validationMessages(['accepted' => 'Potwierdź, że prawnik zatwierdził tę wersję, albo zmień status na „Projekt”.'])
                        ->dehydrated(false)
                        ->columnSpanFull(),
                ]),
            ]);
    }

    private static function isApproved(Get $get): bool
    {
        return $get('status') === LegalDocumentStatus::Approved;
    }
}
