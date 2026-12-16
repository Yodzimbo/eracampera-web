<?php

declare(strict_types=1);

namespace App\Filament\Resources\RentalTerms;

use App\Filament\Resources\RentalTerms\Pages\EditRentalTerms;
use App\Filament\Resources\RentalTerms\Schemas\RentalTermsForm;
use App\Models\RentalTerms;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class RentalTermsResource extends Resource
{
    protected static ?string $model = RentalTerms::class;

    protected static ?string $slug = 'rental-terms';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static ?string $modelLabel = 'warunki najmu';

    protected static ?string $pluralModelLabel = 'warunki najmu';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $navigationLabel = 'Warunki najmu';

    public static function form(Schema $schema): Schema
    {
        return RentalTermsForm::configure($schema);
    }

    /** Rekord jest jeden, więc zamiast listy od razu otwiera się formularz. */
    public static function getPages(): array
    {
        return [
            'index' => EditRentalTerms::route('/'),
        ];
    }
}
