<?php

declare(strict_types=1);

namespace App\Filament\Resources\RentalTerms\Pages;

use App\Enums\PetPolicy;
use App\Filament\Resources\RentalTerms\RentalTermsResource;
use App\Models\RentalTerms;
use Filament\Resources\Pages\EditRecord;

class EditRentalTerms extends EditRecord
{
    protected static string $resource = RentalTermsResource::class;

    protected static ?string $title = 'Warunki najmu';

    public function mount(int|string|null $record = null): void
    {
        parent::mount(RentalTerms::current()->id);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Ukryte pole nie wraca z formularza, więc stara opłata zostałaby w bazie.
        if ($data['pet_policy'] !== PetPolicy::WithConsent) {
            $data['pet_fee_grosze'] = null;
        }

        return $data;
    }
}
