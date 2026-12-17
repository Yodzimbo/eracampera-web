<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\LegalDocument;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Zapisuje PDF dokumentu prawnego na dysku prywatnym.
 */
class StoreLegalFile
{
    /** @return string ścieżka na dysku LegalDocument::FILE_DISK */
    public function handle(UploadedFile $file): string
    {
        $path = LegalDocument::FILE_DIRECTORY.'/'.Str::ulid().'.pdf';

        // Dysk nie zgłasza błędu sam, a po cichej porażce zniknąłby też stary plik.
        if (! Storage::disk(LegalDocument::FILE_DISK)->put($path, $file->getContent())) {
            throw new RuntimeException('Nie udało się zapisać pliku PDF.');
        }

        return $path;
    }
}
