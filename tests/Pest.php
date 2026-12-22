<?php

declare(strict_types=1);

use App\Enums\BodyType;
use App\Enums\LegalDocumentKey;
use App\Enums\LegalDocumentStatus;
use App\Models\Camper;
use App\Models\Inquiry;
use App\Models\LegalDocument;
use App\View\SitemapPages;
use Database\Seeders\DatabaseSeeder;
use Dom\Element;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Pest\Browser\Api\AwaitableWebpage;
use Tests\TestCase;

// Testy funkcji nie wymagają zbudowanych stylów.
pest()->extend(TestCase::class)->use(RefreshDatabase::class)
    ->beforeEach(function () {
        $this->withoutVite();
        Http::preventStrayRequests();
    })
    ->in('Feature');

// Testy w przeglądarce sprawdzają prawdziwy wygląd, więc wymagają `npm run build`.
pest()->extend(TestCase::class)->use(RefreshDatabase::class)->in('Browser');

// Wysłanie i zmniejszenie zdjęcia w panelu trwa dłużej niż domyślne 5 sekund.
pest()->browser()->timeout(15_000);

/**
 * Linki z podanej części strony.
 *
 * @return list<array{string, string}> [tekst, adres]
 */
function linksIn(string $html, string $selector): array
{
    $links = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll("{$selector} a");

    return array_map(
        fn (Element $link): array => [trim((string) $link->textContent), (string) $link->getAttribute('href')],
        iterator_to_array($links, preserve_keys: false),
    );
}

/**
 * Pole wysyłki pliku w panelu, do `attach()`. Celuje w pole FilePond, nie w pierwotny `input[type=file]`.
 * FilePond podmienia pierwotne pole, gdy serwer odda listę plików. Playwright najpierw znajduje pole, a potem
 * ustawia w nim plik, więc gdy podmiana wypadnie pomiędzy, plik trafia do usuniętego pola i ginie, a test czeka
 * na „Przesłano” do limitu (#75). Pole FilePond powstaje dopiero po starcie FilePond, więc `attach()` na nie czeka.
 */
function panelFileInput(string $field): string
{
    return "[wire\\:key*=\"{$field}\"] input.filepond--browser";
}

/** Wejście pod adres z „#”. Sam `visit()` gubi tę część, gdy adres jest względny, a pełny adres zostawia bez zmian. */
function visitAnchor(string $path, int $width = 390, int $height = 844): AwaitableWebpage
{
    $page = visit('/')->resize($width, $height);

    return $page->navigate(rtrim($page->url(), '/').$path);
}

/**
 * Wejście pod adres do pomiaru axe. Przeglądarka prosi o ograniczenie ruchu, więc `resources/css/app.css` wyłącza przejścia
 * i animacje, a axe mierzy kolory końcowe. Bez tego trafiał w przejście koloru przycisku i liczył kontrast 4,22 (#65).
 */
function visitForAudit(string $path, int $width = 390, int $height = 900): AwaitableWebpage
{
    return visit($path, ['reducedMotion' => 'reduce'])->resize($width, $height);
}

/** @param array<string, mixed> $attributes */
function publishedCamper(array $attributes = []): Camper
{
    return Camper::factory()->published()->create(['brand' => 'Elnagh', 'body_type' => BodyType::SemiIntegrated, ...$attributes]);
}

/** @param array<string, mixed> $attributes */
function approvedDocument(LegalDocumentKey $key, array $attributes = []): LegalDocument
{
    $document = LegalDocument::for($key);
    $document->update([
        'content' => "Wstęp do dokumentu.\n\n## § 1. Definicje\n\n1. **Kamper** – pojazd z umowy.\n\n## § 2. Zwrot\n\nTreść drugiego paragrafu.",
        'status' => LegalDocumentStatus::Approved, 'effective_from' => '2027-02-01', 'reviewed_at' => '2026-11-20', ...$attributes,
    ]);

    return $document;
}

/** Adres potwierdzenia, jaki dostaje klient po wysłaniu: z podpisem ważnym 10 minut. */
function sentInquiryUrl(Inquiry $inquiry): string
{
    return URL::temporarySignedRoute('inquiries.sent', now()->addMinutes(10), ['zgloszenie' => Crypt::encryptString($inquiry->external_ref)], absolute: false);
}

/**
 * Dane z seedera i adresy wszystkich stron dla klienta: z mapy witryny i te, których w niej nie ma
 * (porównanie, potwierdzenie zapytania, strona bez sieci, 404).
 *
 * @return list<string>
 */
function everyPublicPath(): array
{
    test()->seed(DatabaseSeeder::class);
    foreach (LegalDocumentKey::cases() as $key) {
        approvedDocument($key);
    }
    $inquiry = Inquiry::factory()->create();

    return [
        ...array_map(fn (string $url): string => (string) parse_url($url, PHP_URL_PATH) ?: '/', SitemapPages::urls()),
        '/kampery/porownaj?modele=baron-573,baron-65',
        sentInquiryUrl($inquiry),
        '/offline',
        '/strona-ktorej-nie-ma',
    ];
}
