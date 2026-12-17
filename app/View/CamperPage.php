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
readonly class CamperPage extends CamperFields
{
    /**
     * @param  Collection<int, Season>  $seasons
     * @param  Collection<int, Addon>  $addons
     */
    public function __construct(
        Camper $camper,
        public Collection $seasons,
        public RentalTerms $terms,
        public Collection $addons,
    ) {
        parent::__construct($camper);
    }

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

    /** Zero znaczy „bez wymagań”, więc nie ma czego pokazać. */
    private function fromYears(?int $years): ?string
    {
        return $years ? trans_choice('units.from_years', $years) : null;
    }
}
