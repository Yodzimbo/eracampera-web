<?php

declare(strict_types=1);

namespace App\Filament\Resources\IncludedItems\Pages;

use App\Filament\Resources\IncludedItems\IncludedItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageIncludedItems extends ManageRecords
{
    protected static string $resource = IncludedItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
