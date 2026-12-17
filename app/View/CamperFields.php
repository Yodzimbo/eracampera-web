<?php

declare(strict_types=1);

namespace App\View;

use App\Models\Camper;

/**
 * Pola kampera z panelu w kolejności z karty, wspólne dla karty i porównania (s18-1). Puste pola odpadają razem z etykietą.
 */
readonly class CamperFields
{
    /** Strefy wnętrza od przodu do tyłu. */
    private const array ZONES = ['living_area', 'above_living_area', 'above_cab', 'kitchen', 'bathroom', 'rear'];

    public function __construct(public Camper $camper) {}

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

    protected function length(): ?string
    {
        return $this->camper->length_cm === null ? null : Length::metres($this->camper->length_cm);
    }

    private function withUnit(?int $value, string $unit): ?string
    {
        return $value === null ? null : "{$value}\u{00A0}{$unit}";
    }

    /**
     * @param  array<string, int|string|null>  $values
     * @return array<string, string> etykieta z lang/pl/camper.php => wartość
     */
    protected function labelled(string $section, array $values): array
    {
        $labelled = [];

        foreach (array_filter($values, filled(...)) as $key => $value) {
            $labelled[(string) __("camper.{$section}.{$key}")] = (string) $value;
        }

        return $labelled;
    }
}
