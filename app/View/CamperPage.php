<?php

declare(strict_types=1);

namespace App\View;

use App\Models\Addon;
use App\Models\Camper;
use App\Models\RentalTerms;
use App\Models\Season;
use Illuminate\Support\Collection;

/**
 * Dane karty kampera w kolejności z docs/design/standard-karty-kampera.md.
 * Puste pola odpadają razem z etykietą, więc każdy model ma ten sam układ bez zmian w kodzie (s02-8).
 */
readonly class CamperPage
{
    /** Strefy wnętrza od przodu do tyłu. */
    private const array ZONES = ['living_area', 'above_living_area', 'above_cab', 'kitchen', 'bathroom', 'rear'];

    /**
     * @param  Collection<int, Season>  $seasons
     * @param  Collection<int, Addon>  $addons
     */
    public function __construct(
        public Camper $camper,
        public Collection $seasons,
        public RentalTerms $terms,
        public Collection $addons,
    ) {}

    public function title(): string
    {
        return filled($this->camper->seo_title) ? $this->camper->seo_title : __('camper.seo.title', ['name' => $this->camper->name]);
    }

    public function description(): string
    {
        return filled($this->camper->seo_description) ? $this->camper->seo_description : __('camper.seo.description', [
            'name' => $this->camper->name,
            'type' => $this->camper->body_type->getLabel(),
            'seats' => trans_choice('units.people', (int) $this->camper->seats),
            'sleeps' => trans_choice('units.sleeps', (int) $this->camper->sleeps),
            'length' => $this->length(),
        ]);
    }

    public function priceFrom(): ?int
    {
        return $this->seasons->min('price_per_day_grosze');
    }

    /** @return array<string, string> */
    public function summary(): array
    {
        return $this->labelled('summary', [
            'seats' => $this->camper->seats,
            'sleeps' => $this->camper->sleeps,
            'length' => $this->length(),
            'gearbox' => $this->camper->gearbox?->getLabel(),
            'licence' => $this->camper->licence_category?->getLabel(),
            'year' => $this->camper->production_year,
        ]);
    }

    /** @return array<string, string> etykieta strefy => HTML z edytora */
    public function zones(): array
    {
        return $this->labelled('zones', $this->camper->only(self::ZONES));
    }

    /** @return array<string, list<string>> */
    public function equipment(): array
    {
        return array_filter([
            (string) __('camper.equipment.inside') => $this->camper->equipment_inside,
            (string) __('camper.equipment.outside') => $this->camper->equipment_outside,
        ]);
    }

    /** @return array<string, string> */
    public function specs(): array
    {
        $licence = $this->camper->licence_category;

        return $this->labelled('specs', [
            'name' => $this->camper->name,
            'body_type' => $this->camper->body_type->getLabel(),
            'engine' => $this->camper->engine,
            'gross_weight' => $this->withUnit($this->camper->gross_weight_kg, $licence ? "kg ({$licence->getLabel()})" : 'kg'),
            'heating' => $this->camper->heating,
            'water_tank' => $this->withUnit($this->camper->water_tank_l, 'l'),
            'windows' => $this->camper->windows,
            'power_supply' => $this->camper->power_supply,
            'storage_space' => $this->camper->storage_space,
        ]);
    }

    /** @return array<string, string> */
    public function rentalTerms(): array
    {
        $cancellationDays = $this->terms->freeCancellationDays();

        return $this->labelled('terms', [
            'driver_age' => $this->fromYears($this->terms->min_driver_age),
            'licence' => implode(', ', array_filter([
                $this->camper->licence_category?->getLabel(),
                $this->fromYears($this->terms->min_license_years),
            ])),
            'cancellation' => $cancellationDays === null ? null : trans_choice('camper.free_cancellation', $cancellationDays),
            'minimum' => $this->minimumRental(),
        ]);
    }

    private function minimumRental(): ?string
    {
        $shortest = $this->seasons->min('min_days');

        return match (true) {
            $shortest === null => null,
            $shortest === $this->seasons->max('min_days') => trans_choice('units.days', $shortest),
            default => trans_choice('camper.minimum_by_season', $shortest),
        };
    }

    private function length(): ?string
    {
        return $this->camper->length_cm === null ? null : Length::metres($this->camper->length_cm);
    }

    /** Zero znaczy „bez wymagań”, więc nie ma czego pokazać. */
    private function fromYears(?int $years): ?string
    {
        return $years ? trans_choice('units.from_years', $years) : null;
    }

    private function withUnit(?int $value, string $unit): ?string
    {
        return $value === null ? null : "{$value}\u{00A0}{$unit}";
    }

    /**
     * @param  array<string, int|string|null>  $values
     * @return array<string, string> etykieta z lang/pl/camper.php => wartość
     */
    private function labelled(string $section, array $values): array
    {
        $labelled = [];

        foreach (array_filter($values, filled(...)) as $key => $value) {
            $labelled[(string) __("camper.{$section}.{$key}")] = (string) $value;
        }

        return $labelled;
    }
}
