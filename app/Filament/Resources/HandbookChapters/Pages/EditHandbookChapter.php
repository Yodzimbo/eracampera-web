<?php

declare(strict_types=1);

namespace App\Filament\Resources\HandbookChapters\Pages;

use App\Filament\Resources\HandbookChapters\HandbookChapterResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHandbookChapter extends EditRecord
{
    protected static string $resource = HandbookChapterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
