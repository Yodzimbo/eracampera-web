<?php

declare(strict_types=1);

namespace App\View;

use App\Models\Addon;
use App\Models\Camper;
use App\Models\CompanySettings;
use App\Models\Season;
use App\View\Components\Price;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Zmienne w tekstach z panelu, np. „{kaucja}”. Każda liczba ma jedno źródło, więc teksty zgadzają się z cennikiem.
 * Zdania, w którym brakuje wartości, klient nie widzi.
 */
readonly class ContentVariables
{
    private const string PATTERN = '/\{([^{}]*)\}/u';

    /** @param  array<string, ?string>  $values  nazwa => wartość; null znaczy „jeszcze nie ustalone” */
    private function __construct(public array $values) {}

    public static function current(): self
    {
        $company = CompanySettings::current();
        $pricing = PricingPage::current();
        $terms = $pricing->terms;
        $advance = $terms->advance_percent;
        $campers = Camper::query()->published()->pluck('units_count');

        return new self([
            'email' => $company->email,
            'czas_odpowiedzi' => $company->response_time,
            'telefon_awaryjny' => $company->emergency_phone,
            'godziny_wydania' => $company->pickup_hours,
            'godziny_zwrotu' => $company->return_hours,
            'wiek_kierowcy' => self::count('units.years', $terms->min_driver_age),
            'staz_prawa_jazdy' => self::count('units.years', $terms->min_license_years),
            'dokumenty' => Arr::join($terms->pickup_documents, ', ', ' i ') ?: null,
            'kaucja' => $terms->deposit_grosze ? Price::format($terms->deposit_grosze) : null,
            'zwrot_kaucji' => self::count('units.within_days', $terms->deposit_return_days),
            'rozliczenie_kaucji' => self::count('units.within_days', $terms->deposit_settlement_days),
            'zadatek' => $advance === null ? null : "{$advance}%",
            'termin_zadatku' => self::count('units.within_days', $terms->advance_due_days),
            'doplata' => $advance === null || $advance === 100 ? null : (100 - $advance).'%',
            'termin_doplaty' => self::count('units.calendar_days', $terms->balance_due_days),
            'forma_kaucji' => $terms->deposit_method,
            'progi_rezygnacji' => $pricing->cancellationTiers(),
            'zwrot_po_rezygnacji' => $pricing->cancellationRefund(),
            'zmiana_terminu' => (string) __('pricing.cancellation.change'),
            'nasza_rezygnacja' => (string) __('pricing.cancellation.by_us'),
            'udzial_wlasny' => $terms->damage_excess_grosze ? Price::format($terms->damage_excess_grosze) : null,
            'oplata_serwisowa' => match ($terms->service_fee_grosze) {
                null => null,
                0 => (string) __('pricing.service_fee.free'),
                default => Price::format($terms->service_fee_grosze),
            },
            'oplaty_dodatkowe' => self::pairs(Arr::map($pricing->extraCharges(), fn (array $amounts, string $name): array => [$name, implode(' / ', $amounts)])),
            // Jedna opłata po nazwie z panelu, np. „{opłata: Spóźnienie}”.
            ...Arr::mapWithKeys($pricing->extraCharges(), fn (array $amounts, string $name): array => ["opłata: {$name}" => implode(' / ', $amounts)]),
            'limit_km' => $terms->mileage_limit,
            'zwierzeta' => $pricing->pets() === null ? null : Str::lcfirst($pricing->pets()),
            'kraje_wylaczone' => implode(', ', $terms->excluded_countries) ?: null,
            'ceny_sezonow' => self::pairs($pricing->seasons->map(fn (Season $season): array => [$season->name, Price::format($season->price_per_day_grosze)])),
            'minimalny_najem' => self::pairs($pricing->seasons->map(fn (Season $season): array => [$season->name, $season->minimum()])),
            'ceny_dodatkow' => self::pairs($pricing->addons->whereNotNull('price_grosze')->map(fn (Addon $addon): array => [$addon->name, $pricing->addonPrice($addon)])),
            'adres_odbioru' => $company->pickup_address,
            'parking' => $company->customer_parking,
            'liczba_aut' => self::count('units.vehicles', (int) $campers->sum()),
            'liczba_modeli' => self::count('units.models', $campers->count()),
        ]);
    }

    /** @return list<string> zmienne z tekstu, których nie znamy, np. z literówką */
    public function unknown(string $text): array
    {
        return array_values(array_filter($this->namesIn($text), fn (string $name): bool => ! array_key_exists($name, $this->values)));
    }

    /** Czy po wyjęciu zmiennych zostaje nawias, np. niedomknięty. */
    public function hasLooseBrace(string $text): bool
    {
        return strpbrk((string) preg_replace(self::PATTERN, '', $text), '{}') !== false;
    }

    /** Zwykły tekst, jedno zdanie w wierszu. Numer telefonu staje się linkiem. */
    public function text(?string $text): HtmlString
    {
        $lines = array_filter(
            array_map(trim(...), preg_split('/\R/u', (string) $text) ?: []),
            fn (string $line): bool => $line !== '' && $this->isComplete($line),
        );

        return new HtmlString(Str::ucfirst(implode(' ', array_map(fn (string $line): string => $this->fill(e($line)), $lines))));
    }

    /**
     * Kroki albo zasady z panelu. Pozycja, w której nie zostało żadne zdanie, znika, a pozycja bez opisu pokazuje sam tytuł.
     *
     * @param  list<array{title: string, text: ?string}>  $boxes
     * @return list<array{title: string, text: HtmlString}>
     */
    public function boxes(array $boxes): array
    {
        $filled = [];

        foreach ($boxes as ['title' => $title, 'text' => $text]) {
            $sentences = $this->text($text);

            if (blank($text) || $sentences->isNotEmpty()) {
                $filled[] = ['title' => $title, 'text' => $sentences];
            }
        }

        return $filled;
    }

    /**
     * Tekst z edytora, oczyszczony i gotowy dla <x-rich-text>. Brak wartości usuwa cały akapit,
     * także wklejony nagłówek, blok kodu albo komórkę tabeli.
     */
    public function html(?string $html): ?HtmlString
    {
        $html = (string) preg_replace_callback('~<(p|h[1-6]|pre|td|th|summary)\b[^>]*>.*?</\1>~su', fn (array $match): string => $this->isComplete($match[0]) ? $match[0] : '', (string) $html);

        // Lista w liście: po pustej liście pusty zostaje też punkt nad nią.
        do {
            $html = (string) preg_replace('~<(li|ul|ol)\b[^>]*>\s*</\1>~u', '', $html, count: $removed);
        } while ($removed > 0);

        // Wartości wchodzą po oczyszczaniu, bo ono usunęłoby link z numerem telefonu.
        $filled = $this->fill((string) EditorHtml::clean($html));

        return blank(strip_tags($filled)) ? null : new HtmlString($filled);
    }

    /** @return list<string> */
    private function namesIn(string $text): array
    {
        preg_match_all(self::PATTERN, $text, $matches);

        return $matches[1];
    }

    private function isComplete(string $text): bool
    {
        return array_all($this->namesIn($text), fn (string $name): bool => isset($this->values[$name]));
    }

    private function fill(string $html): string
    {
        return (string) preg_replace_callback(self::PATTERN, fn (array $match): string => $match[1] === 'telefon_awaryjny'
            ? trim(Blade::render('<x-phone-link :phone="$phone" class="whitespace-nowrap underline decoration-line-strong underline-offset-4 hover:decoration-action" />', ['phone' => $this->values[$match[1]]]))
            : e($this->values[$match[1]] ?? ''), $html);
    }

    /**
     * Np. „sezon niski – 400 zł, sezon średni – 550 zł”.
     *
     * @param  iterable<array{string, ?string}>  $pairs
     */
    private static function pairs(iterable $pairs): ?string
    {
        return collect($pairs)->map(fn (array $pair): string => Str::lcfirst($pair[0])."\u{00A0}– {$pair[1]}")->implode(', ') ?: null;
    }

    /** Zero znaczy tu „nie ma czego napisać”: „0 dni przed odbiorem” nic nie mówi klientowi. */
    private static function count(string $unit, ?int $number): ?string
    {
        return $number ? trans_choice($unit, $number) : null;
    }
}
