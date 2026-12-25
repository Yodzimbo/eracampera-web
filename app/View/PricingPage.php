<?php

declare(strict_types=1);

namespace App\View;

use App\Models\Addon;
use App\Models\IncludedItem;
use App\Models\RentalTerms;
use App\Models\Season;
use App\View\Components\Price;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Teksty cennika złożone z sezonów, dodatków i warunków najmu. Puste pole nie zostawia po sobie zdania ani etykiety.
 */
readonly class PricingPage
{
    private const int EXAMPLE_DAYS = 7;

    private const int EXAMPLE_CANCELLATION_DAYS = 10;

    /**
     * @param  Collection<int, Season>  $seasons
     * @param  Collection<int, IncludedItem>  $includedItems
     * @param  Collection<int, Addon>  $addons
     */
    public function __construct(
        public Collection $seasons,
        public Collection $includedItems,
        public Collection $addons,
        public RentalTerms $terms,
    ) {}

    public static function current(): self
    {
        return new self(
            Season::query()->ordered()->get(),
            IncludedItem::query()->ordered()->get(),
            Addon::query()->published()->ordered()->get(),
            RentalTerms::current(),
        );
    }

    public function customQuote(): ?string
    {
        $days = $this->terms->custom_quote_after_days;

        return $days === null ? null : __('pricing.custom_quote', ['days' => trans_choice('units.calendar_days', $days)]);
    }

    /** „150 zł za komplet”. Null, dopóki cena nie jest ustalona. */
    public function addonPrice(Addon $addon): ?string
    {
        return $addon->price_grosze === null ? null : $this->priceWithUnit($addon->price_grosze, $addon->unit);
    }

    /** @return array<string, string> tytuł => opis */
    public function costs(): array
    {
        $costs = [];

        if ($this->terms->deposit_grosze !== null) {
            $costs[(string) __('pricing.deposit.title', ['amount' => Price::format($this->terms->deposit_grosze)])] = $this->deposit();
        } elseif ($this->terms->damage_excess_grosze !== null) {
            $costs[(string) __('pricing.damage_excess.title')] = (string) __('pricing.damage_excess.text', ['amount' => Price::format($this->terms->damage_excess_grosze)]);
        }

        if ($this->terms->service_fee_grosze !== null) {
            $costs[(string) __('pricing.service_fee.title')] = $this->terms->service_fee_grosze === 0
                ? (string) __('pricing.service_fee.none')
                : (string) __('pricing.service_fee.text', ['amount' => Price::format($this->terms->service_fee_grosze)]);
        }

        $costs[(string) __('pricing.fuel.title')] = (string) __('pricing.fuel.text');

        return $costs;
    }

    /**
     * Tydzień w najdroższym i w najtańszym sezonie. Sezonu z dłuższym minimum nie da się wynająć na tydzień.
     *
     * @return array<string, array<string, list<string>>> tytuł => (działanie => kwoty)
     */
    public function examples(): array
    {
        $seasons = $this->seasons->where('min_days', '<=', self::EXAMPLE_DAYS)->sortByDesc('price_per_day_grosze');
        $examples = [];

        foreach ($seasons->take(1)->concat($seasons->slice(1)->take(-1))->unique('price_per_day_grosze') as $season) {
            $title = __('pricing.example.title', ['season' => $season->name, 'days' => trans_choice('units.days', self::EXAMPLE_DAYS)]);
            $examples[(string) $title] = $this->weekIn($season);
        }

        // Dodatki wystarczy wymienić raz.
        $addons = $this->addons->whereNotNull('price_grosze')
            ->map(fn (Addon $addon): string => "{$addon->name}: {$this->addonPrice($addon)}")
            ->values()->all();

        if ($examples !== [] && $addons !== []) {
            $examples[array_key_first($examples)][(string) __('pricing.example.addons')] = $addons;
        }

        return $examples;
    }

    /** @return list<array{when: string, what: string, note: string}> wpłaty po kolei */
    public function payments(): array
    {
        $percent = $this->terms->advance_percent;
        $due = $this->terms->advance_due_days;
        $balanceDue = $this->terms->balance_due_days;

        if ($percent === null) {
            return [];
        }

        $payments = [[
            'when' => $due === null ? (string) __('pricing.payments.advance_when') : (string) __('pricing.payments.advance_due', ['days' => trans_choice('units.within_days', $due)]),
            'what' => (string) __('pricing.payments.percent', ['percent' => $percent]),
            'note' => (string) __('pricing.payments.advance'),
        ]];

        if ($percent < 100 && $balanceDue !== null) {
            $payments[] = [
                'when' => $balanceDue === 0
                    ? (string) __('pricing.payments.balance_at_pickup')
                    : (string) __('pricing.payments.balance_due', ['days' => trans_choice('units.calendar_days', $balanceDue)]),
                'what' => (string) __('pricing.payments.percent', ['percent' => 100 - $percent]),
                'note' => $this->terms->service_fee_grosze
                    ? (string) __('pricing.payments.balance_with_fee', ['amount' => Price::format($this->terms->service_fee_grosze)])
                    : (string) __('pricing.payments.balance'),
            ];
        }

        return $payments;
    }

    /** Rezerwacja po terminie dopłaty: całość od razu. */
    public function latePayment(): ?string
    {
        $days = $this->terms->balance_due_days;

        return $days && $this->payments() !== [] ? __('pricing.payments.late', ['days' => trans_choice('units.calendar_days', $days)]) : null;
    }

    /**
     * Progi od najdłuższego. Każdy sięga do dnia przed poprzednim, więc razem obejmują każdy dzień (D83).
     *
     * @return list<array{when: string, what: string, note: string}>
     */
    public function cancellation(): array
    {
        $rows = [];
        $latest = null;

        foreach (collect($this->terms->cancellation_tiers)->sortByDesc('days_before') as $tier) {
            $rows[] = [
                'when' => $this->cancellationPeriod($tier['days_before'], $latest),
                'what' => $this->retained($tier['retained_percent']),
                'note' => $this->isAdvance($tier['retained_percent']) ? (string) __('pricing.cancellation.advance_note', ['percent' => $tier['retained_percent']]) : '',
            ];
            $latest = $tier['days_before'] - 1;
        }

        return $rows;
    }

    /** Te same progi w jednym zdaniu, do FAQ. */
    public function cancellationTiers(): ?string
    {
        return implode('; ', array_map(
            fn (array $row): string => __('pricing.cancellation.tier', ['when' => $row['when'], 'what' => Str::lcfirst($row['what'])]),
            $this->cancellation(),
        )) ?: null;
    }

    public function cancellationRefund(): string
    {
        return __($this->terms->service_fee_grosze ? 'pricing.cancellation.rest_with_fee' : 'pricing.cancellation.rest');
    }

    /** Rezygnacja na przykładzie najtańszego tygodnia. Null, gdy tego dnia oddajemy wszystko albo nic. */
    public function cancellationExample(): ?string
    {
        $season = $this->seasons->where('min_days', '<=', self::EXAMPLE_DAYS)->sortBy('price_per_day_grosze')->first();
        $tier = collect($this->terms->cancellation_tiers)->sortByDesc('days_before')->firstWhere('days_before', '<=', self::EXAMPLE_CANCELLATION_DAYS);
        $percent = $tier['retained_percent'] ?? 0;

        if ($season === null || $percent === 0 || $percent === 100) {
            return null;
        }

        $rent = self::EXAMPLE_DAYS * $season->price_per_day_grosze;
        $retained = (int) round($rent * $percent / 100);

        return __($this->terms->service_fee_grosze ? 'pricing.cancellation.example_with_fee' : 'pricing.cancellation.example', [
            'price' => Price::format($rent),
            'days' => trans_choice('units.calendar_days', self::EXAMPLE_CANCELLATION_DAYS),
            'retained' => Price::format($retained),
            'refund' => Price::format($rent - $retained),
        ]);
    }

    /** @return array<string, list<string>> za co => kwoty z jednostką; jedna nazwa może mieć kilka stawek */
    public function extraCharges(): array
    {
        return $this->chargesBy(fn (array $charge): string => $charge['name']);
    }

    /** @return array<string, list<string>> co robi klient (bez rady: za co płaci) => kwoty, gdy się nie uda */
    public function returnRules(): array
    {
        return $this->chargesBy(fn (array $charge): string => ($charge['action'] ?? null) ?: $charge['name']);
    }

    /** @return array<string, string> opis => wartość */
    public function rules(): array
    {
        [$insurance, $insuranceLabel] = __('pricing.rules.insurance');
        [$season, $seasonLabel] = __('pricing.rules.season');
        [$location, $locationLabel] = __('pricing.rules.location');

        return array_filter([
            (string) __('pricing.rules.driver_age') => $this->years($this->terms->min_driver_age),
            (string) __('pricing.rules.licence') => $this->years($this->terms->min_license_years),
            (string) __('pricing.rules.deposit') => $this->terms->deposit_grosze === null ? null : Price::format($this->terms->deposit_grosze),
            $insuranceLabel => $insurance,
            $seasonLabel => $season,
            $locationLabel => $location,
        ]);
    }

    public function pets(): ?string
    {
        return $this->terms->pet_policy === null ? null : implode(', ', array_filter([
            $this->terms->pet_policy->getLabel(),
            $this->terms->pet_fee_grosze ? __('pricing.rules.pet_fee', ['amount' => Price::format($this->terms->pet_fee_grosze)]) : null,
        ]));
    }

    private function deposit(): string
    {
        $method = $this->terms->deposit_method;
        $returnTerms = array_filter([
            $this->returnTerm($this->terms->deposit_settlement_days === null ? 'return_any' : 'return_clean', $this->terms->deposit_return_days),
            $this->returnTerm('return_settlement', $this->terms->deposit_settlement_days),
        ]);

        return $this->sentences([
            $method === null ? __('pricing.deposit.text') : __('pricing.deposit.text_with_method', ['method' => $method]),
            $returnTerms === [] ? null : __('pricing.deposit.return', ['terms' => implode(__('pricing.deposit.or'), $returnTerms)]),
            $this->terms->damage_excess_grosze === null
                ? null
                : __('pricing.deposit.excess', ['amount' => Price::format($this->terms->damage_excess_grosze)]),
        ]);
    }

    private function returnTerm(string $key, ?int $days): ?string
    {
        return $days === null ? null : __("pricing.deposit.{$key}", ['days' => trans_choice('units.within_days', $days)]);
    }

    /** @return array<string, list<string>> działanie => kwoty */
    private function weekIn(Season $season): array
    {
        $rent = self::EXAMPLE_DAYS * $season->price_per_day_grosze;
        $fee = $this->terms->service_fee_grosze;
        $rows = [self::EXAMPLE_DAYS.' × '.Price::format($season->price_per_day_grosze) => [Price::format($rent)]];

        if ($fee) {
            $rows[(string) __('pricing.example.service_fee')] = [Price::format($fee)];
            $rows[(string) __('pricing.example.total')] = [Price::format($rent + $fee)];
        }

        return $rows;
    }

    /** Rezygnacja od `$days` dni przed wyjazdem do `$latest`, czyli ostatniego dnia sprzed poprzedniego progu. */
    private function cancellationPeriod(int $days, ?int $latest): string
    {
        return match (true) {
            $latest === null => $days === 0
                ? __('pricing.cancellation.any_time')
                : __('pricing.cancellation.or_more', ['days' => trans_choice('units.calendar_days', $days)]),
            $latest === 0 => __('pricing.cancellation.departure_day'),
            $days === 0 => __('pricing.cancellation.or_less', ['days' => trans_choice('units.calendar_days', $latest)]),
            $days === $latest => __('pricing.cancellation.exactly', ['days' => trans_choice('units.calendar_days', $days)]),
            default => __('pricing.cancellation.between', ['from' => $latest, 'to' => $days]),
        };
    }

    private function isAdvance(int $percent): bool
    {
        return $percent > 0 && $percent < 100 && $percent === $this->terms->advance_percent;
    }

    private function retained(int $percent): string
    {
        return match (true) {
            $percent === 0 => __('pricing.cancellation.refund_all'),
            $percent === 100 => __('pricing.cancellation.refund_none'),
            $this->isAdvance($percent) => __('pricing.cancellation.retain_advance'),
            $percent === 50 => __('pricing.cancellation.retain_half'),
            default => __('pricing.cancellation.retain_part', ['percent' => $percent]),
        };
    }

    /**
     * @param  callable(array{name: string, amount_grosze: int, unit: ?string, action?: ?string}): string  $label
     * @return array<string, list<string>>
     */
    private function chargesBy(callable $label): array
    {
        $charges = [];

        foreach ($this->terms->extra_charges as $charge) {
            $charges[$label($charge)][] = $this->priceWithUnit($charge['amount_grosze'], $charge['unit']);
        }

        return $charges;
    }

    private function years(?int $years): ?string
    {
        return $years ? trans_choice('units.years', $years) : null;
    }

    private function priceWithUnit(int $grosze, ?string $unit): string
    {
        return trim(Price::format($grosze)." {$unit}");
    }

    /** @param  array<?string>  $sentences */
    private function sentences(array $sentences): string
    {
        return implode(' ', array_filter($sentences));
    }
}
