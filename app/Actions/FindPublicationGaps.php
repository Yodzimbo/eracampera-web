<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\LegalDocumentKey;
use App\Models\Camper;
use App\Models\CompanySettings;
use App\Models\LegalDocument;
use App\Models\RentalTerms;
use App\Models\Season;
use App\View\SitemapPages;
use Dom\HTMLDocument;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

/**
 * Braki, przez które strona nie może jeszcze trafić do klientów: ustawienia serwera, dokumenty prawne,
 * puste dane w panelu i tekst roboczy na stronach (s00-7). Tego, czego nie widać z aplikacji, tu nie ma: docs/publikacja.md.
 */
class FindPublicationGaps
{
    /** Hasło do lokalnej bazy z .env.example i compose.yaml. */
    private const string LOCAL_DATABASE_PASSWORD = 'eracampera';

    /** Ślady tekstu roboczego z makiet i materiałów (K30). */
    private const array DRAFT_TEXT = [
        '/__[\p{Lu}0-9_]+__/u',
        '/do potwierdzenia/iu',
        '/do decyzji/iu',
        '/\bszkic\w*/iu',
    ];

    /** Dane firmy, które musi wpisać obsługa: etykiety jak w panelu. */
    private const array COMPANY_FIELDS = [
        'legal_name' => 'nazwa firmy',
        'registered_address' => 'adres siedziby',
        'nip' => 'NIP',
        'phone' => 'telefon',
        'email' => 'e-mail',
        'pickup_address' => 'adres odbioru i zwrotu',
        'emergency_phone' => 'telefon awaryjny',
        'response_time' => 'czas odpowiedzi na zapytanie',
        'inquiry_privacy_notice' => 'klauzula o danych osobowych',
    ];

    /** Warunki najmu, które czekają na decyzję właściciela (kryteria § 7): etykiety jak w panelu. */
    private const array RENTAL_TERMS_FIELDS = [
        'min_driver_age' => 'minimalny wiek kierowcy',
        'min_license_years' => 'prawo jazdy od co najmniej',
        'deposit_grosze' => 'kaucja',
        'deposit_method' => 'forma wpłaty kaucji',
        'damage_excess_grosze' => 'udział własny w szkodzie',
        'advance_percent' => 'zadatek',
        'advance_due_days' => 'termin wpłaty zadatku',
        'balance_due_days' => 'termin dopłaty',
        'service_fee_grosze' => 'opłata serwisowa',
        'custom_quote_after_days' => 'wycena indywidualna od',
        'mileage_limit' => 'limit kilometrów',
        'pet_policy' => 'zwierzęta',
        'cancellation_tiers' => 'progi rezygnacji',
    ];

    public function __construct(private Kernel $http) {}

    /**
     * @return array<string, list<string>> braki pogrupowane według miejsca, w którym się je poprawia; pusta tablica to brak braków
     */
    public function handle(): array
    {
        return array_filter([
            'Ustawienia serwera (.env)' => $this->settings(),
            'Dokumenty prawne' => $this->legalDocuments(),
            'Dane w panelu' => $this->panelData(),
            'Tekst roboczy na stronach' => $this->draftText(),
        ]);
    }

    /** @return list<string> */
    private function settings(): array
    {
        $database = config('database.connections.'.config('database.default'));

        return array_keys(array_filter([
            'APP_DEBUG jest włączone: klient zobaczyłby szczegóły błędu.' => config('app.debug'),
            'APP_URL nie zaczyna się od https://.' => ! str_starts_with((string) config('app.url'), 'https://'),
            'Maile nie wychodzą (MAIL_MAILER to „'.config('mail.default').'”).' => in_array(config('mail.default'), ['log', 'array'], true),
            'Adres nadawcy maili (MAIL_FROM_ADDRESS) jest przykładowy.' => str_ends_with((string) config('mail.from.address'), '@example.com'),
            'Kolejka działa w trakcie zapytania (QUEUE_CONNECTION=sync).' => config('queue.default') === 'sync',
            'Zapytania idą do Vanyard jako test (VANYARD_TEST).' => (bool) config('services.vanyard.test'),
            'Brak adresu albo klucza Vanyard (VANYARD_ENDPOINT, VANYARD_SECRET).' => blank(config('services.vanyard.endpoint')) || blank(config('services.vanyard.secret')),
            'Wyszukiwarka nie może pokazać strony (SEARCH_INDEXING).' => ! config('seo.indexing'),
            'Działanie bez sieci jest wyłączone (SERVICE_WORKER), a Księga Pokładowa je obiecuje.' => ! config('pwa.service_worker'),
            'Ciasteczko sesji nie ma flagi secure (SESSION_SECURE_COOKIE).' => ! config('session.secure'),
            'Baza ma hasło z .env.example.' => ($database['password'] ?? null) === self::LOCAL_DATABASE_PASSWORD,
        ]));
    }

    /** @return list<string> */
    private function legalDocuments(): array
    {
        return LegalDocument::query()->get()
            ->reject(fn (LegalDocument $document): bool => $document->isApproved())
            ->sortBy(fn (LegalDocument $document): int|false => array_search($document->key, LegalDocumentKey::cases(), true))
            ->map(fn (LegalDocument $document): string => $document->key === LegalDocumentKey::PrivacyPolicy
                ? "{$document->key->getLabel()}: bez zatwierdzenia prawnika, a bez niej strona nie startuje (D74)."
                : "{$document->key->getLabel()}: bez zatwierdzenia prawnika.")
            ->values()->all();
    }

    /** @return list<string> */
    private function panelData(): array
    {
        $gaps = [];
        $company = CompanySettings::current();
        $terms = RentalTerms::current();

        foreach (self::COMPANY_FIELDS as $field => $label) {
            if (blank($company->{$field})) {
                $gaps[] = "Dane firmy: puste pole „{$label}”.";
            } elseif ($this->isExample((string) $company->{$field})) {
                $gaps[] = "Dane firmy: pole „{$label}” ma wartość przykładową z seedera.";
            }
        }

        foreach (self::RENTAL_TERMS_FIELDS as $field => $label) {
            if (blank($terms->{$field})) {
                $gaps[] = "Warunki najmu: puste pole „{$label}”.";
            }
        }

        if (Season::query()->doesntExist()) {
            $gaps[] = 'Cennik: nie ma żadnego sezonu.';
        }

        if (Camper::query()->published()->doesntExist()) {
            $gaps[] = 'Kampery: żaden nie jest opublikowany.';
        }

        return $gaps;
    }

    /** Wartości jak w CompanySettingsSeeder: „Przykładowa”, adres w example.com, numer z samych zer. */
    private function isExample(string $value): bool
    {
        return preg_match('/przykładow/iu', $value) === 1
            || str_ends_with($value, '@example.com')
            || str_contains((string) preg_replace('/\D/', '', $value), '000000');
    }

    /**
     * Strony z mapy witryny składane tak, jak zobaczy je klient: widoczny tekst, tytuł i opis.
     *
     * @return list<string>
     */
    private function draftText(): array
    {
        $gaps = [];

        foreach (SitemapPages::urls() as $url) {
            $request = Request::create($url);
            $response = $this->http->handle($request);
            $this->http->terminate($request, $response);

            $found = $this->draftPhrases((string) $response->getContent());

            if ($found !== []) {
                $gaps[] = parse_url($url, PHP_URL_PATH).': '.implode(', ', $found).'.';
            }
        }

        return $gaps;
    }

    /** @return list<string> */
    private function draftPhrases(string $html): array
    {
        $page = HTMLDocument::createFromString($html, LIBXML_NOERROR);

        foreach ($page->querySelectorAll('script, style, template') as $hidden) {
            $hidden->remove();
        }

        $text = implode("\n", [
            $page->title,
            $page->querySelector('meta[name="description"]')?->getAttribute('content') ?? '',
            $page->body->textContent,
        ]);

        $found = [];

        foreach (self::DRAFT_TEXT as $pattern) {
            preg_match_all($pattern, $text, $matches);
            array_push($found, ...array_map(fn (string $match): string => "„{$match}”", $matches[0]));
        }

        return array_values(array_unique($found));
    }
}
