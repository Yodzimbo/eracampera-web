<?php

declare(strict_types=1);

namespace App\View;

use Illuminate\Support\HtmlString;

/**
 * Zasady najmu: teksty z lang/pl/rental_rules.php z wartościami z panelu.
 */
readonly class RentalRulesPage
{
    private function __construct(private ContentVariables $variables, public PricingPage $pricing) {}

    public static function current(): self
    {
        return new self(ContentVariables::current(), PricingPage::current());
    }

    /**
     * Sekcje po kolei. Sekcja, w której nic nie zostało, znika także ze spisu.
     *
     * @return list<array{anchor: string, title: string, lead: ?string, groups: list<array{title: ?HtmlString, items: list<HtmlString>}>}>
     */
    public function sections(): array
    {
        $sections = [];

        foreach (__('rental_rules.sections') as $anchor => $section) {
            $groups = $this->groups($section['groups']);

            if ($groups !== [] || ($anchor === 'oplaty' && $this->pricing->extraCharges() !== [])) {
                $sections[] = ['anchor' => $anchor, 'title' => $section['title'], 'lead' => $section['lead'] ?? null, 'groups' => $groups];
            }
        }

        return $sections;
    }

    /**
     * Grupa znika razem z tytułem, w którym brakuje kwoty: bez niej klient nie wie, ile zapłaci.
     *
     * @param  array<string, list<string>>  $groups
     * @return list<array{title: ?HtmlString, items: list<HtmlString>}>
     */
    private function groups(array $groups): array
    {
        $filled = [];

        foreach ($groups as $title => $items) {
            $heading = $title === '' ? null : $this->variables->text($title);
            $items = array_values(array_filter(array_map($this->variables->text(...), $items), fn (HtmlString $item): bool => $item->isNotEmpty()));

            if ($items !== [] && $heading?->isEmpty() !== true) {
                $filled[] = ['title' => $heading, 'items' => $items];
            }
        }

        return $filled;
    }
}
