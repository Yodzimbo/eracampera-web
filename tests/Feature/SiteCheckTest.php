<?php

declare(strict_types=1);

use App\Enums\LegalDocumentKey;
use App\Enums\LegalDocumentStatus;
use App\Enums\PetPolicy;
use App\Models\Camper;
use App\Models\CompanySettings;
use App\Models\Inquiry;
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
        'logging.default' => 'stack',
        'logging.channels.stack.channels' => ['daily'],
        'logging.channels.daily.max_files' => 30,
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
    'T-11: Vanyard przez http' => [['services.vanyard.endpoint' => 'http://vanyard.example.com/enquiries'], 'Adres Vanyard (VANYARD_ENDPOINT) nie zaczyna się od https://'],
    'T-11: Vanyard przez ftp' => [['services.vanyard.endpoint' => 'ftp://vanyard.example.com/enquiries'], 'Adres Vanyard (VANYARD_ENDPOINT) nie zaczyna się od https://'],
    'T-11: Vanyard bez schematu' => [['services.vanyard.endpoint' => 'vanyard.example.com/enquiries'], 'Adres Vanyard (VANYARD_ENDPOINT) nie zaczyna się od https://'],
    'T-11: https:// dalej w adresie' => [['services.vanyard.endpoint' => 'http://vanyard.example.com/?next=https://vanyard.example.com'], 'Adres Vanyard (VANYARD_ENDPOINT) nie zaczyna się od https://'],
    'T-09: domyślne logi do jednego pliku' => [['logging.channels.stack.channels' => ['single']], 'Logi idą do kanału „single”, który nie usuwa starych plików co dzień. Ustaw LOG_STACK=daily albo LOG_CHANNEL=daily.'],
    'T-09: stack z single i daily' => [['logging.channels.stack.channels' => ['single', 'daily']], 'kanału „single”'],
    'T-09: kanał monthly' => [['logging.default' => 'monthly'], 'kanału „monthly”'],
    'T-09: kanał bez konfiguracji' => [['logging.channels.stack.channels' => ['dayli']], 'kanału „dayli”'],
    'T-09: stack w stacku' => [['logging.channels.stack.channels' => ['stack']], 'kanału „stack”'],
    'T-09: retencja 91' => [['logging.channels.daily.max_files' => 91], 'Kanał logów „daily” trzyma pliki dzienne bez końca albo więcej niż 90 (liczba plików: „91”). Ustaw LOG_DAILY_DAYS od 1 do 90.'],
    'T-09: retencja 0, czyli bez końca' => [['logging.channels.daily.max_files' => 0], 'liczba plików: „0”'],
    'T-09: retencja ujemna' => [['logging.channels.daily.max_files' => -1], 'liczba plików: „-1”'],
    'T-09: retencja nie jest liczbą' => [['logging.channels.daily.max_files' => '30dni'], 'liczba plików: „30dni”'],
    'T-09: retencja pusta' => [['logging.channels.daily.max_files' => ''], 'liczba plików: „”'],
    'T-09: retencja tylko w days' => [['logging.channels.daily.max_files' => null, 'logging.channels.daily.days' => 120], 'liczba plików: „120”'],
]);

it('T-09: przepuszcza logi z rotacją i retencją do 90 plików', function (array $settings) {
    readyForPublication();
    config($settings);

    $this->artisan('site:check')
        ->doesntExpectOutputToContain('Logi idą do kanału')
        ->doesntExpectOutputToContain('Kanał logów')
        ->expectsOutputToContain('Aplikacja nie widzi braków.')
        ->assertSuccessful();
})->with([
    'daily i stderr' => [['logging.channels.stack.channels' => ['daily', 'stderr']]],
    'nazwa ze spacją jak w LOG_STACK="daily, stderr"' => [['logging.channels.stack.channels' => ['daily', ' stderr']]],
    'syslog' => [['logging.channels.stack.channels' => ['syslog']]],
    'errorlog' => [['logging.channels.stack.channels' => ['errorlog']]],
    'null' => [['logging.channels.stack.channels' => ['null']]],
    'daily bez stacka' => [['logging.default' => 'daily']],
    'nazwa kanału domyślnego ze spacją jak w LOG_CHANNEL=" daily"' => [['logging.default' => ' daily']],
    'retencja 90' => [['logging.channels.daily.max_files' => 90]],
    'retencja jako tekst z .env' => [['logging.channels.daily.max_files' => '30']],
    'retencja z zerem na początku' => [['logging.channels.daily.max_files' => '030']],
    'bez liczby plików Laravel przyjmuje 7' => [['logging.channels.daily.max_files' => null]],
    'max_files ma pierwszeństwo przed days' => [['logging.channels.daily.max_files' => 30, 'logging.channels.daily.days' => 120]],
]);

it('T-11: adres Vanyard bez https:// nie jest osobnym brakiem w trybie testowym i bez adresu, bo zgłasza je inny punkt', function (array $settings, string $otherGap) {
    readyForPublication();
    config($settings);

    $this->artisan('site:check')
        ->doesntExpectOutputToContain('nie zaczyna się od https://: dane klientów')
        ->expectsOutputToContain($otherGap)
        ->assertFailed();
})->with([
    'tryb testowy' => [['services.vanyard.test' => true, 'services.vanyard.endpoint' => 'http://vanyard.example.com/enquiries'], 'Zapytania idą do Vanyard jako test'],
    'pusty adres' => [['services.vanyard.endpoint' => ''], 'Brak adresu albo klucza Vanyard'],
]);

it('T-11: schemat HTTPS wielkimi literami jest bezpieczny', function () {
    readyForPublication();
    config(['services.vanyard.endpoint' => 'HTTPS://vanyard.example.com/enquiries']);

    $this->artisan('site:check')->expectsOutputToContain('Aplikacja nie widzi braków.')->assertSuccessful();
});

it('T-10, srv-10: zgłasza zapytania, z których dane osobowe powinny już zniknąć', function () {
    $this->travelTo('2027-05-04 12:00:00');
    readyForPublication();
    Inquiry::factory()->create(['created_at' => now()->subDays(91)]);
    Inquiry::factory()->create(['created_at' => now()->subDays(91)->addSecond()]);
    Inquiry::factory()->anonymized()->create(['created_at' => now()->subDays(200), 'anonymized_at' => now()->subDays(109)]);

    $this->artisan('site:check')
        ->expectsOutputToContain('Dane osobowe klientów')
        ->expectsOutputToContain('Zapytania starsze niż 90 dni nadal mają dane osobowe: 1. Usuwanie nie ruszyło, sprawdź cron `schedule:run`.')
        ->assertFailed();
});

it('T-10, srv-10: zapytanie bez dnia zapasu na nocny przebieg nie jest jeszcze zaległe', function () {
    $this->travelTo('2027-05-04 12:00:00');
    readyForPublication();
    Inquiry::factory()->create(['created_at' => now()->subDays(90)->subHours(23)]);

    $this->artisan('site:check')->doesntExpectOutputToContain('Dane osobowe klientów')->assertSuccessful();
});

it('T-10, srv-10: po anonimizacji zaległe zapytania znikają z raportu', function () {
    $this->travelTo('2027-05-04 12:00:00');
    readyForPublication();
    Inquiry::factory()->create(['created_at' => now()->subDays(92)]);

    $this->artisan('site:check')->expectsOutputToContain('nadal mają dane osobowe: 1.')->assertFailed();
    $this->artisan('inquiries:anonymize')->assertSuccessful();
    $this->artisan('site:check')->doesntExpectOutputToContain('Dane osobowe klientów')->assertSuccessful();
});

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
