<?php

declare(strict_types=1);

namespace App\Filament\Resources\CompanySettings;

use App\Filament\Resources\CompanySettings\Pages\EditCompanySettings;
use App\Filament\Resources\CompanySettings\Schemas\CompanySettingsForm;
use App\Models\CompanySettings;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class CompanySettingsResource extends Resource
{
    protected static ?string $model = CompanySettings::class;

    protected static ?string $slug = 'company-settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice;

    protected static ?string $modelLabel = 'dane firmy';

    protected static ?string $pluralModelLabel = 'dane firmy';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $navigationLabel = 'Dane firmy';

    public static function form(Schema $schema): Schema
    {
        return CompanySettingsForm::configure($schema);
    }

    /** Rekord jest jeden, więc zamiast listy od razu otwiera się formularz. */
    public static function getPages(): array
    {
        return [
            'index' => EditCompanySettings::route('/'),
        ];
    }
}
