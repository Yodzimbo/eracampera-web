<?php

declare(strict_types=1);

namespace App\Filament\Resources\LegalDocuments\Pages;

use App\Filament\Resources\LegalDocuments\LegalDocumentResource;
use App\Models\LegalDocument;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

/**
 * @property-read LegalDocument $record
 */
class EditLegalDocument extends EditRecord
{
    protected static string $resource = LegalDocumentResource::class;

    public function getTitle(): string
    {
        return $this->record->key->getLabel();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')
                ->label('Podgląd zapisanej wersji')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->visible(fn (): bool => filled($this->record->key->isFile() ? $this->record->file_path : $this->record->content))
                ->url(fn (): string => route('filament.admin.legal-documents.preview', $this->record), shouldOpenInNewTab: true),
        ];
    }

    /** Potwierdzenie dotyczy jednego zapisu. Następna zmiana treści wymaga nowego. */
    protected function afterSave(): void
    {
        $this->data['is_confirmed'] = false;
    }
}
