<?php

declare(strict_types=1);

namespace App\View;

use App\Models\Camper;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;

/**
 * Porównanie wybranych modeli (D79). Wiersze to te same pola co na karcie kampera (CamperFields).
 * Wartość `Camper` oznacza rzut wnętrza, a `null` pozycję, której nie ma w opisie.
 *
 * @phpstan-type Value string|HtmlString|list<string>|Camper|null
 * @phpstan-type Row array{label: string, values: list<Value>, same: bool}
 */
readonly class CamperComparison
{
    public const int MAX_CAMPERS = 4;

    /** Nazwa parametru w adresie, np. ?modele=baron-573,baron-65 (s18-4). */
    public const string PARAMETER = 'modele';

    /** @var Collection<int, Camper> w kolejności z adresu */
    public Collection $campers;

    /** @var Collection<int, Camper> opublikowane modele, które można dodać */
    public Collection $others;

    /**
     * @param  Collection<int, Camper>  $published
     * @param  ?string  $chosen  adresy kamperów po przecinku; nieznane i powtórzone pomijamy
     */
    public function __construct(Collection $published, ?string $chosen)
    {
        $this->campers = collect(explode(',', (string) $chosen))
            ->unique()
            ->map(fn (string $slug): ?Camper => $published->firstWhere('slug', $slug))
            ->filter()
            ->take(self::MAX_CAMPERS)
            ->values();
        $this->others = $published->diff($this->campers)->values();
    }

    public function isReady(): bool
    {
        return $this->campers->count() > 1;
    }

    /** @return Collection<int, Camper> puste, gdy w porównaniu nie ma już miejsca */
    public function addable(): Collection
    {
        return $this->campers->count() < self::MAX_CAMPERS ? $this->others : new Collection;
    }

    public function slugsWith(Camper $camper): string
    {
        return $this->campers->concat([$camper])->implode('slug', ',');
    }

    public function slugsWithout(Camper $camper): string
    {
        return $this->campers->reject(fn (Camper $chosen): bool => $chosen->is($camper))->implode('slug', ',');
    }

    /** Przecinek zostaje czytelny, bo ten adres klient wysyła innym. */
    public static function url(string $slugs): string
    {
        return route('campers.compare').($slugs === '' ? '' : '?'.self::PARAMETER.'='.$slugs);
    }

    /**
     * Grupy bez ani jednego wiersza odpadają.
     *
     * @return array<string, non-empty-list<Row>>
     */
    public function groups(): array
    {
        $fields = $this->campers->map(fn (Camper $camper): CamperFields => new CamperFields($camper));

        $summary = $this->rows(__('camper.summary'), $fields->map(fn (CamperFields $camper): array => $camper->summary()));
        $bestFor = $this->row(__('compare.best_for'), $this->campers->map(fn (Camper $camper): array => $camper->best_for));
        $summary[] = [...$bestFor, 'values' => array_values($this->campers->map(fn (Camper $camper): string => implode(' · ', $camper->best_for))->all())];

        $interior = $this->rows(__('camper.zones'), $fields->map(fn (CamperFields $camper): array => array_map(EditorHtml::clean(...), $camper->zones())));
        if ($this->campers->contains(fn (Camper $camper): bool => $camper->floor_plan !== null)) {
            $plans = $this->campers->map(fn (Camper $camper): ?Camper => $camper->floor_plan === null ? null : $camper);
            $interior[] = ['label' => __('compare.floor_plan'), 'values' => array_values($plans->all()), 'same' => false];
        }

        return array_filter([
            (string) __('camper.titles.summary') => $summary,
            (string) __('camper.titles.interior') => $interior,
            (string) __('compare.equipment') => $this->rows(Arr::only(__('camper.equipment'), ['inside', 'outside']), $fields->map(fn (CamperFields $camper): array => $camper->equipment())),
            // Marka i model są w nagłówku kolumny.
            (string) __('camper.titles.specs') => $this->rows(Arr::except(__('camper.specs'), 'name'), $fields->map(fn (CamperFields $camper): array => $camper->specs())),
        ]);
    }

    /**
     * Wiersze pól, które ma co najmniej jeden model, w kolejności etykiet z lang/pl/camper.php, tej samej co na karcie.
     *
     * @param  array<string, string>  $labels
     * @param  Collection<int, covariant array<string, string|HtmlString|list<string>>>  $fields
     * @return list<Row>
     */
    private function rows(array $labels, Collection $fields): array
    {
        $rows = [];

        foreach ($labels as $label) {
            $values = $fields->map(fn (array $values): string|HtmlString|array|null => $values[$label] ?? null);

            if ($values->filter()->isNotEmpty()) {
                $rows[] = $this->row($label, $values);
            }
        }

        return $rows;
    }

    /**
     * @param  Collection<int, covariant string|HtmlString|list<string>|null>  $values
     * @return Row
     */
    private function row(string $label, Collection $values): array
    {
        return ['label' => $label, 'values' => array_values($values->all()), 'same' => $values->map($this->comparable(...))->unique()->count() === 1];
    }

    /**
     * Tekst do porównania: pogrubienie i kolejność na liście to nie różnica.
     *
     * @param  string|HtmlString|list<string>|null  $value
     */
    private function comparable(string|HtmlString|array|null $value): string
    {
        $text = is_array($value) ? collect($value)->sort()->implode(' · ') : (string) $value;

        return str(strip_tags($text))->squish()->lower()->toString();
    }
}
