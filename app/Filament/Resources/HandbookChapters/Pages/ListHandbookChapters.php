<?php

declare(strict_types=1);

namespace App\Filament\Resources\HandbookChapters\Pages;

use App\Filament\Resources\HandbookChapters\HandbookChapterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHandbookChapters extends ListRecords
{
    protected static string $resource = HandbookChapterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
