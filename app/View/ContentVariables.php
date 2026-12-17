<?php

declare(strict_types=1);

namespace App\View;

use App\Models\Camper;
use App\Models\CompanySettings;
use App\Models\RentalTerms;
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
        $terms = RentalTerms::current();
        $advance = $terms->advance_percent;
        $campers = Camper::query()->published()->pluck('units_count');

        return new self([
            'czas_odpowiedzi' => $company->response_time,
            'telefon_awaryjny' => $company->emergency_phone,
            'godziny_wydania' => $company->pickup_hours,
            'godziny_zwrotu' => $company->return_hours,
            'wiek_kierowcy' => self::count('units.years', $terms->min_driver_age),
            'staz_prawa_jazdy' => self::count('units.years', $terms->min_license_years),
            'dokumenty' => Arr::join($terms->pickup_documents, ', ', ' i ') ?: null,
            'kaucja' => $terms->deposit_grosze ? Price::format($terms->deposit_grosze) : null,
            'zwrot_kaucji' => self::count('units.within_business_days', $terms->deposit_return_days),
            'rozliczenie_kaucji' => self::count('units.within_business_days', $terms->deposit_settlement_days),
            'zadatek' => $advance === null ? null : "{$advance}%",
            'termin_zadatku' => self::count('units.within_days', $terms->advance_due_days),
            'doplata' => $advance === null || $advance === 100 ? null : (100 - $advance).'%',
            'termin_doplaty' => self::count('units.calendar_days', $terms->balance_due_days),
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

        return new HtmlString(Str::ucfirst(implode(' ', array_map(fn (string $line): string => $this->fill(e($line), linkPhone: true), $lines))));
    }

    /**
     * Kroki albo zasady z panelu. Pozycja, w której nie zostało żadne zdanie, znika.
     *
     * @param  list<array{title: string, text: string}>  $boxes
     * @return list<array{title: string, text: HtmlString}>
     */
    public function boxes(array $boxes): array
    {
        $filled = array_map(fn (array $box): array => ['title' => $box['title'], 'text' => $this->text($box['text'])], $boxes);

        return array_values(array_filter($filled, fn (array $box): bool => $box['text']->isNotEmpty()));
    }

    /** Tekst z edytora. Brak wartości usuwa cały akapit, także wklejony nagłówek albo komórkę tabeli. Wynik pokazuje <x-rich-text>, który go oczyszcza. */
    public function html(?string $html): ?string
    {
        $complete = preg_replace_callback('~<(p|h[1-6]|td|th)\b[^>]*>.*?</\1>~su', fn (array $match): string => $this->isComplete($match[0]) ? $match[0] : '', (string) $html);
        $withoutEmptyItems = preg_replace(['~<li\b[^>]*>\s*</li>~u', '~<(ul|ol)\b[^>]*>\s*</\1>~u'], '', (string) $complete);
        $filled = $this->fill((string) $withoutEmptyItems, linkPhone: false);

        return blank(strip_tags($filled)) ? null : $filled;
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

    private function fill(string $html, bool $linkPhone): string
    {
        return (string) preg_replace_callback(self::PATTERN, fn (array $match): string => $linkPhone && $match[1] === 'telefon_awaryjny'
            ? trim(Blade::render('<x-phone-link :phone="$phone" class="whitespace-nowrap underline decoration-line-strong underline-offset-4 hover:decoration-action" />', ['phone' => $this->values[$match[1]]]))
            : e($this->values[$match[1]] ?? ''), $html);
    }

    /** Zero znaczy tu „nie ma czego napisać”: „0 dni przed odbiorem” nic nie mówi klientowi. */
    private static function count(string $unit, ?int $number): ?string
    {
        return $number ? trans_choice($unit, $number) : null;
    }
}
