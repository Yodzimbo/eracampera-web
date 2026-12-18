<?php

declare(strict_types=1);

use App\Enums\LegalDocumentKey;
use App\Enums\LegalDocumentStatus;
use App\Enums\PetPolicy;
use App\Models\Camper;
use App\Models\CompanySettings;
use App\Models\LegalDocument;
use App\Models\Page;
use App\Models\RentalTerms;
use App\Models\Season;
use Database\Seeders\DatabaseSeeder;

/** Strona gotowa do publikacji: ustawienia produkcji, zatwierdzone dokumenty, uzupełnione dane i strony bez tekstu roboczego. */
function readyForPublication(): void
{
    config([
        'app.debug' => false,
        'app.url' => 'https://eracampera.example.com',
        'mail.default' => 'smtp',
        'mail.from.address' => 'kontakt@eracampera.example.com',
        'queue.default' => 'database',
        'services.vanyard' => ['endpoint' => 'https://vanyard.example.com/enquiries', 'secret' => 'sekret-testowy', 'test' => false],
        'seo.indexing' => true,
        'pwa.service_worker' => true,
        'session.secure' => true,
        'database.connections.pgsql.password' => 'inne-haslo',
    ]);

    test()->seed(DatabaseSeeder::class);

    foreach (LegalDocumentKey::cases() as $key) {
        approvedDocument($key);
    }

    CompanySettings::current()->update([
        'legal_name' => 'EraCampera sp. z o.o.', 'registered_address' => 'ul. Kempingowa 7, 55-002 Kamieniec Wrocławski', 'nip' => '897-123-45-67',
        'phone' => '+48 601 234 567', 'email' => 'kontakt@eracampera.example.com', 'pickup_address' => 'ul. Kempingowa 7, Kamieniec Wrocławski',
        'emergency_phone' => '+48 602 345 678', 'response_time' => 'w ciągu 24 godzin', 'inquiry_privacy_notice' => '<p>Administratorem danych jest EraCampera.</p>',
    ]);
    RentalTerms::current()->update([
        'deposit_method' => 'przelew', 'balance_due_days' => 7, 'service_fee_grosze' => 0, 'custom_quote_after_days' => 21,
        'mileage_limit' => 'bez limitu', 'pet_policy' => PetPolicy::NotAllowed,
    ]);
    Camper::query()->update(['specs_note' => null]);
}

it('przepuszcza stronę, w której aplikacja nie widzi braków', function () {
    readyForPublication();

    $this->artisan('site:check')
        ->expectsOutputToContain('Aplikacja nie widzi braków.')
        ->doesntExpectOutputToContain('Strona nie jest gotowa')
        ->assertSuccessful();
});

it('zgłasza każde ustawienie, którego nie wolno zostawić na serwerze', function (array $settings, string $gap) {
    readyForPublication();
    config($settings);

    $this->artisan('site:check')
        ->expectsOutputToContain('Ustawienia serwera (.env)')
        ->expectsOutputToContain($gap)
        ->expectsOutputToContain('Strona nie jest gotowa do publikacji.')
        ->assertFailed();
})->with([
    'tryb błędów' => [['app.debug' => true], 'APP_DEBUG jest włączone'],
    'adres bez HTTPS' => [['app.url' => 'http://eracampera.example.com'], 'APP_URL nie zaczyna się od https://.'],
    'maile do logu' => [['mail.default' => 'log'], 'Maile nie wychodzą (MAIL_MAILER to „log”).'],
    'maile w pamięci' => [['mail.default' => 'array'], 'Maile nie wychodzą (MAIL_MAILER to „array”).'],
    'nadawca z przykładu' => [['mail.from.address' => 'hello@example.com'], 'Adres nadawcy maili (MAIL_FROM_ADDRESS) jest przykładowy.'],
    'kolejka bez pracownika' => [['queue.default' => 'sync'], 'QUEUE_CONNECTION=sync'],
    'Vanyard w trybie testu' => [['services.vanyard.test' => true], 'Zapytania idą do Vanyard jako test'],
    'bez adresu Vanyard' => [['services.vanyard.endpoint' => null], 'Brak adresu albo klucza Vanyard'],
    'bez klucza Vanyard' => [['services.vanyard.secret' => ''], 'Brak adresu albo klucza Vanyard'],
    'zamknięta wyszukiwarka' => [['seo.indexing' => false], 'Wyszukiwarka nie może pokazać strony (SEARCH_INDEXING).'],
    'bez działania offline' => [['pwa.service_worker' => false], 'Działanie bez sieci jest wyłączone'],
    'ciasteczko bez secure' => [['session.secure' => null], 'Ciasteczko sesji nie ma flagi secure'],
    'hasło lokalnej bazy' => [['database.connections.pgsql.password' => 'eracampera'], 'Baza ma hasło z .env.example.'],
]);

it('zgłasza każdy dokument prawny bez zatwierdzenia, a politykę prywatności jako warunek startu', function () {
    readyForPublication();
    LegalDocument::for(LegalDocumentKey::PrivacyPolicy)->update(['status' => LegalDocumentStatus::Draft]);
    LegalDocument::for(LegalDocumentKey::RentalAgreement)->update(['status' => LegalDocumentStatus::Draft]);

    $this->artisan('site:check')
        ->expectsOutputToContain('Dokumenty prawne')
        ->expectsOutputToContain('Wzór umowy najmu: bez zatwierdzenia prawnika.')
        ->expectsOutputToContain('Polityka prywatności: bez zatwierdzenia prawnika, a bez niej strona nie startuje (D74).')
        ->doesntExpectOutputToContain('Regulamin serwisu: bez zatwierdzenia')
        ->assertFailed();
});

it('zgłasza puste i przykładowe dane firmy, puste warunki najmu oraz brak sezonów i kamperów', function () {
    readyForPublication();
    CompanySettings::current()->update(['nip' => null, 'legal_name' => 'Firma Przykładowa', 'email' => 'kontakt@example.com', 'phone' => '+48 000 000 000']);
    RentalTerms::current()->update(['mileage_limit' => ' ', 'pet_policy' => null, 'cancellation_tiers' => []]);
    Season::query()->delete();
    Camper::query()->update(['status' => 'draft']);

    $this->artisan('site:check')
        ->expectsOutputToContain('Dane w panelu')
        ->expectsOutputToContain('Dane firmy: puste pole „NIP”.')
        ->expectsOutputToContain('Dane firmy: pole „nazwa firmy” ma wartość przykładową z seedera.')
        ->expectsOutputToContain('Dane firmy: pole „e-mail” ma wartość przykładową z seedera.')
        ->expectsOutputToContain('Dane firmy: pole „telefon” ma wartość przykładową z seedera.')
        ->expectsOutputToContain('Warunki najmu: puste pole „limit kilometrów”.')
        ->expectsOutputToContain('Warunki najmu: puste pole „zwierzęta”.')
        ->expectsOutputToContain('Warunki najmu: puste pole „progi rezygnacji”.')
        ->expectsOutputToContain('Cennik: nie ma żadnego sezonu.')
        ->expectsOutputToContain('Kampery: żaden nie jest opublikowany.')
        ->assertFailed();
});

it('s00-7: zgłasza tekst roboczy w treści, tytule i opisie strony', function () {
    readyForPublication();
    Camper::query()->where('slug', 'baron-573')->update(['specs_note' => 'Parametry do potwierdzenia.']);
    Page::query()->first()->update(['seo_title' => 'Kontakt __FIRMA_TELEFON__', 'seo_description' => 'Szkic opisu do decyzji.']);

    $this->artisan('site:check')
        ->expectsOutputToContain('Tekst roboczy na stronach')
        ->expectsOutputToContain('/kampery/baron-573: „do potwierdzenia”.')
        ->expectsOutputToContain('„__FIRMA_TELEFON__”, „do decyzji”, „Szkic”.')
        ->assertFailed();
});

it('s00-7: wersja szkicu kampera nie trafia na stronę, więc jej tekst nie jest brakiem', function () {
    readyForPublication();
    publishedCamper(['slug' => 'roboczy', 'status' => 'draft', 'specs_note' => 'do potwierdzenia']);

    $this->artisan('site:check')->expectsOutputToContain('Aplikacja nie widzi braków.')->assertSuccessful();
});
