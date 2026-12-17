<?php

declare(strict_types=1);

namespace App\Filament\Resources\HandbookChapters\Pages;

use App\Filament\Resources\HandbookChapters\HandbookChapterResource;
use Filament\Resources\Pages\CreateRecord;

class CreateHandbookChapter extends CreateRecord
{
    protected static string $resource = HandbookChapterResource::class;
}
