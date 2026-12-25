<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PetPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Liczby i zasady najmu: jeden rekord, utworzony w migracji. Puste pole znaczy „jeszcze nie ustalone”.
 *
 * @property int $id
 * @property ?int $min_driver_age
 * @property ?int $min_license_years
 * @property ?int $deposit_grosze
 * @property ?string $deposit_method
 * @property ?int $deposit_return_days dni od zwrotu kampera, gdy protokół jest bez uwag
 * @property ?int $deposit_settlement_days dni od zwrotu kampera, gdy trzeba coś rozliczyć
 * @property ?int $damage_excess_grosze
 * @property ?int $advance_percent
 * @property ?int $advance_due_days
 * @property ?int $balance_due_days dni przed odbiorem
 * @property ?int $service_fee_grosze 0 znaczy „bez opłaty”
 * @property ?int $custom_quote_after_days najem dłuższy niż tyle dni wyceniamy indywidualnie
 * @property ?string $mileage_limit
 * @property ?PetPolicy $pet_policy
 * @property ?int $pet_fee_grosze
 * @property list<string> $pickup_documents co kierowca zabiera na odbiór; jedno źródło dla strony, FAQ i regulaminu
 * @property list<string> $excluded_countries
 * @property list<array{days_before: int, retained_percent: int}> $cancellation_tiers ile procent ceny najmu zatrzymujemy
 * @property list<array{name: string, amount_grosze: int, unit: ?string, action?: ?string}> $extra_charges `action` to rada, jak nie zapłacić
 * @property ?Carbon $updated_at pusta, dopóki nikt nie zapisał rekordu
 */
#[Fillable([
    'min_driver_age', 'min_license_years', 'pickup_documents',
    'deposit_grosze', 'deposit_method', 'deposit_return_days', 'deposit_settlement_days', 'damage_excess_grosze',
    'advance_percent', 'advance_due_days', 'balance_due_days', 'service_fee_grosze', 'custom_quote_after_days',
    'mileage_limit', 'pet_policy', 'pet_fee_grosze', 'excluded_countries',
    'cancellation_tiers', 'extra_charges',
])]
class RentalTerms extends Model
{
    public static function current(): self
    {
        return self::query()->sole();
    }

    /**
     * Do ilu dni przed wyjazdem rezygnacja nic nie kosztuje. Null, gdy każdy próg coś zatrzymuje.
     */
    public function freeCancellationDays(): ?int
    {
        return collect($this->cancellation_tiers)->where('retained_percent', 0)->min('days_before');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pet_policy' => PetPolicy::class,
            'pickup_documents' => 'array',
            'excluded_countries' => 'array',
            'cancellation_tiers' => 'array',
            'extra_charges' => 'array',
        ];
    }
}
