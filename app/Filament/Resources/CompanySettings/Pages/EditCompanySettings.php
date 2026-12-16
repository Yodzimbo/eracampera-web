<?php

declare(strict_types=1);

namespace App\Filament\Resources\CompanySettings\Pages;

use App\Filament\Resources\CompanySettings\CompanySettingsResource;
use App\Models\CompanySettings;
use Filament\Resources\Pages\EditRecord;

class EditCompanySettings extends EditRecord
{
    protected static string $resource = CompanySettingsResource::class;

    protected static ?string $title = 'Dane firmy';

    public function mount(int|string|null $record = null): void
    {
        parent::mount(CompanySettings::current()->id);
    }
}
