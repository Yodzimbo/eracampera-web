<?php

declare(strict_types=1);

namespace App\Filament\Resources\Campers\Pages;

use App\Filament\Resources\Campers\CamperResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCamper extends CreateRecord
{
    protected static string $resource = CamperResource::class;
}
