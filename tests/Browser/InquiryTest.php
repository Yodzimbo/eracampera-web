<?php

declare(strict_types=1);

use App\Enums\InquirySource;
use App\Enums\InquiryStatus;
use App\Integrations\Vanyard\EnquiryPayload;
use App\Models\Camper;
use App\Models\CompanySettings;
use App\Models\Inquiry;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->pickup = now()->addMonths(2)->startOfMonth()->toDateString();
    $this->return = now()->addMonths(2)->startOfMonth()->addDays(10)->toDateString();
});

/** Wypełnia pola po tym, jak formularz zacznie działać. */
function fillInquiry(mixed $page, string $pickup, string $return): mixed
{
    return $page->fill('#pole-pickup_date', $pickup)->fill('#pole-return_date', $return)
        ->fill('#pole-name', 'Anna Przykładowa')->fill('#pole-email', 'anna@example.com')
        ->check('#pole-consent');
}

it('s00-1: formularz, błędy i potwierdzenie nie przewijają się w bok', function (int $width) {
    $page = visit('/zapytanie')->resize($width, 900)->assertSee('Co będzie dalej')->assertNoSmoke();
    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width);

    $page->click('button[type=submit]')->assertSee('Popraw zaznaczone pola (5).');
    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width);

    fillInquiry($page, $this->pickup, $this->return)->fill('#pole-email', str_repeat('anna', 12).'@example.com')
        ->click('button[type=submit]')->assertSee('Dziękujemy, zapytanie dotarło.')->assertPathIs('/zapytanie/wyslano')->assertNoSmoke();
    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width);
})->with([320, 360, 390, 1440]);

it('s00-4: zapytanie o kampera z karty da się wysłać samą klawiaturą', function () {
    $page = visit('/kampery/baron-573');
    $page->keys('main a.btn >> nth=0', 'Enter')->assertFragmentIs('zapytanie')->assertPathIs('/kampery/baron-573');

    // Po przejściu do formularza Tab prowadzi do „zmień”, a potem do pól.
    $page->keys('#zapytanie', 'Tab');
    expect($page->script('document.activeElement.id'))->toBe('zmien-kamper');
    $page->keys('#zmien-kamper', 'Tab');
    // Daty też z klawiatury. Kolejność dnia i miesiąca zależy od języka przeglądarki, a oba są tu równe „10”.
    expect($page->script('document.activeElement.id'))->toBe('pole-pickup_date');
    $year = now()->addYear()->year;
    $page->typeSlowly('#pole-pickup_date', "1010{$year}")->typeSlowly('#pole-return_date', "1111{$year}")
        ->assertValue('#pole-pickup_date', "{$year}-10-10")->assertValue('#pole-return_date', "{$year}-11-11");
    $page->keys('#pole-name', ['A', 'n', 'n', 'a', 'Tab']);
    expect($page->script('document.activeElement.id'))->toBe('pole-email');
    $page->keys('#pole-email', ['a', '@', 'e', 'x', '.', 'p', 'l', 'Tab'])->keys('#pole-phone', 'Tab')->keys('#pole-message', 'Tab');
    expect($page->script('document.activeElement.id'))->toBe('pole-consent')
        ->and($page->script('getComputedStyle(document.activeElement).outlineStyle'))->toBe('solid');
    $page->keys('#pole-consent', ['Space', 'Tab'])->keys('button[type=submit]', 'Enter')->assertSee('Dziękujemy, zapytanie dotarło.')->assertSee('Elnagh Baron 573');

    expect(Inquiry::query()->sole())->name->toBe('Anna')->source->toBe(InquirySource::CamperPage);
});

it('s03-4: błąd pojawia się po wyjściu z pola i znika po poprawce', function () {
    $page = visit('/zapytanie')->assertDontSee('Podaj imię i nazwisko.');

    $page->click('#pole-name')->keys('#pole-name', 'Tab')->assertSee('Podaj imię i nazwisko.')->assertAttribute('#pole-name', 'aria-invalid', 'true');
    $page->type('#pole-name', 'Anna Przykładowa')->assertDontSee('Podaj imię i nazwisko.')->assertAttribute('#pole-name', 'aria-invalid', 'false');

    $page->fill('#pole-email', 'anna@example')->keys('#pole-email', 'Tab')->assertSee('Sprawdź adres e-mail.')->assertDontSee('Popraw zaznaczone pola');
});

it('s03-5: podsumowanie błędów dostaje fokus i prowadzi do pola', function () {
    $page = visit('/zapytanie')->click('button[type=submit]')->assertSee('Popraw zaznaczone pola (5).');
    expect($page->script('document.activeElement.getAttribute("role")'))->toBe('alert');

    $page->click('a[href="#pole-email"]');
    expect($page->script('document.activeElement.id'))->toBe('pole-email');

    $page->fill('#pole-email', 'anna@example.com')->assertSee('Popraw zaznaczone pola (4).');
});

it('s04-2: po szybkim formularzu kursor stoi na pustym polu, a wyjście z niego nie pokazuje błędu', function () {
    $page = visit("/zapytanie?od={$this->pickup}&do={$this->return}&osoby=4")->assertValue('#pole-pickup_date', $this->pickup)->assertValue('#pole-people', '4');
    expect($page->script('document.activeElement.id'))->toBe('pole-name');

    $page->keys('#pole-name', 'Tab')->wait(1)->assertDontSee('Podaj imię i nazwisko.');
});

// Scenariusz: .ai/qa/zapytanie/zapytanie-006-dwa-klikniecia-jedno-zapytanie.md
it('s03-11, s05-4, s05-6: dwa szybkie kliknięcia i odświeżenie to jedno zapytanie, a „wstecz” pokazuje pusty formularz', function () {
    $page = fillInquiry(visit('/zapytanie'), $this->pickup, $this->return);
    $page->script('const button = document.querySelector("button[type=submit]"); button.click(); button.click();');
    $page->assertSee('Dziękujemy, zapytanie dotarło.');

    $page->refresh()->assertSee('Dziękujemy, zapytanie dotarło.')->assertSee('powinny przyjść też na adres anna@example.com. Jeśli mail nie dotrze');
    expect(Inquiry::query()->count())->toBe(1);

    $page->back()->assertPathIs('/zapytanie')->wait(1)->assertValue('#pole-name', '')->assertValue('#pole-email', '');
});

it('„wstecz” bez wysłania przywraca wpisane dane i można je wysłać', function () {
    $page = fillInquiry(visit('/zapytanie?kamper=baron-573'), $this->pickup, $this->return);
    $page->select('#pole-people', '5')->assertSee('Baron 573 ma 4 miejsca')->click('a:text("Zobacz Baron 65")')->assertPathIs('/kampery/baron-65');

    $page->back()->assertPathIs('/zapytanie')->assertSee('Baron 573 ma 4 miejsca')
        ->assertValue('#pole-name', 'Anna Przykładowa')->assertValue('#pole-people', '5')->assertChecked('#pole-consent')
        ->click('button[type=submit]')->assertSee('Dziękujemy, zapytanie dotarło.');
    expect(Inquiry::query()->sole()->people)->toBe(5);
});

it('s05-6: „wstecz” po wysłaniu czyści formularz także pod adresem z „#”', function () {
    $page = visitAnchor('/zapytanie#tresc')->assertFragmentIs('tresc')->assertSee('Co będzie dalej');
    fillInquiry($page, $this->pickup, $this->return)->click('button[type=submit]')->assertSee('Dziękujemy, zapytanie dotarło.');

    $page->back()->assertPathIs('/zapytanie')->wait(1)->assertValue('#pole-name', '')->assertNotChecked('#pole-consent');
});

it('s03-11: odświeżenie po utraconej odpowiedzi i ponowne wysłanie to jedno zapytanie', function () {
    $page = fillInquiry(visit('/zapytanie'), $this->pickup, $this->return)->wait(1);
    // Serwer zapisuje, ale odpowiedź nie dociera.
    $page->script('const realFetch = window.fetch; window.fetch = (...request) => realFetch(...request).then(() => Promise.reject(new TypeError("Failed to fetch"))); null;');
    $page->click('button[type=submit]')->assertSee('Brak sieci. Zadzwoń:');
    expect(Inquiry::query()->count())->toBe(1);

    $page->refresh()->assertSee('Co będzie dalej')->assertValue('#pole-name', 'Anna Przykładowa')->fill('#pole-name', 'Anna Poprawiona')
        ->click('button[type=submit]')->assertSee('Dziękujemy, zapytanie dotarło.')->assertSee('Anna Poprawiona');
    expect(Inquiry::query()->sole()->name)->toBe('Anna Poprawiona');
});

it('s03-11: nieudane żądanie po odświeżeniu nie zmienia numeru zgłoszenia', function () {
    $page = fillInquiry(visit('/zapytanie'), $this->pickup, $this->return)->wait(1);
    $page->script('const realFetch = window.fetch; window.fetch = (...request) => realFetch(...request).then(() => Promise.reject(new TypeError("Failed to fetch"))); null;');
    $page->click('button[type=submit]')->assertSee('Brak sieci. Zadzwoń:');

    // Pisanie zaraz po odświeżeniu i drugie odświeżenie.
    $page->refresh()->fill('#pole-message', 'Dopisek')->refresh()->assertValue('#pole-message', 'Dopisek');
    $page->script('const realFetch = window.fetch; let failed = false; window.fetch = (...request) => failed ? realFetch(...request) : ((failed = true), Promise.reject(new TypeError("Failed to fetch"))); null;');
    $page->fill('#pole-name', '')->keys('#pole-name', 'Tab')->wait(1)->fill('#pole-name', 'Anna Przykładowa')
        ->click('button[type=submit]')->assertSee('Dziękujemy, zapytanie dotarło.');

    expect(Inquiry::query()->sole()->message)->toBe('Dopisek');
});

it('odświeżenie pod innym adresem nie podmienia kampera na ten z dawnego formularza', function () {
    $page = fillInquiry(visit('/zapytanie?kamper=baron-573'), $this->pickup, $this->return);

    $page->navigate('/zapytanie?kamper=baron-65')->assertValue('#pole-camper', 'baron-65')
        ->refresh()->assertSee('Co będzie dalej')->assertValue('#pole-camper', 'baron-65')->assertValue('#pole-name', '');
});

it('po wysłaniu dane nie wracają także w starszych wpisach historii', function () {
    $page = fillInquiry(visit('/zapytanie?kamper=baron-573'), $this->pickup, $this->return)->click('footer a:text("Nasza flota")')->assertPathIs('/kampery');
    $page->click('header a.btn')->assertPathIs('/zapytanie')->assertValue('#pole-name', '');
    fillInquiry($page, $this->pickup, $this->return)->click('button[type=submit]')->assertSee('Dziękujemy, zapytanie dotarło.');

    $page->script('history.go(-3); null;');
    $page->assertQueryStringHas('kamper', 'baron-573')->wait(1)->assertValue('#pole-name', '')->assertNotChecked('#pole-consent');
});

it('odświeżenie zostawia wiadomość, także bez wyjścia z pola', function () {
    visit('/zapytanie')->assertSee('Co będzie dalej')->typeSlowly('#pole-message', 'Jedziemy w góry', 5)
        ->refresh()->assertSee('Co będzie dalej')->assertValue('#pole-message', 'Jedziemy w góry');
});

it('gdy skrypt formularza się nie wczyta, klient widzi dlaczego i numer telefonu', function () {
    $page = visit('/cennik');
    $page->script('fetch("/zapytanie").then((response) => response.text()).then((html) => { document.querySelector("main").innerHTML = new DOMParser().parseFromString(html, "text/html").querySelector("main").innerHTML; }); null;');

    $page->assertPresent('[inert]')->assertMissing('[data-form-fallback]');
    $page->wait(8)->assertVisible('[data-form-fallback] a[href^="tel:"]');
});

it('wygasła sesja odświeża formularz, zostawia dane i pozwala wysłać', function () {
    $page = fillInquiry(visit('/zapytanie'), $this->pickup, $this->return)->wait(1);
    $page->script('window.fetch = () => Promise.resolve(new Response("", { status: 419 })); null;');

    $page->click('button[type=submit]')->assertSee('Formularz był otwarty zbyt długo')->assertValue('#pole-name', 'Anna Przykładowa')
        ->click('button[type=submit]')->assertSee('Dziękujemy, zapytanie dotarło.');
    expect(Inquiry::query()->count())->toBe(1);
});

it('s03-13: awaria zapisu pokazuje telefon, zostawia dane i pozwala wysłać ponownie', function () {
    DB::statement('ALTER TABLE inquiries ADD CONSTRAINT awaria CHECK (people = 0)');
    $page = fillInquiry(visit('/zapytanie'), $this->pickup, $this->return)->click('button[type=submit]')
        ->assertSee('Nie udało się wysłać zapytania. Zadzwoń:')->assertVisible('.msg a[href^="tel:"]')
        ->assertValue('#pole-name', 'Anna Przykładowa')->assertButtonEnabled('Wyślij zapytanie');

    DB::statement('ALTER TABLE inquiries DROP CONSTRAINT awaria');
    $page->click('button[type=submit]')->assertSee('Dziękujemy, zapytanie dotarło.');
});

it('s03-14: bez sieci pokazuje telefon i niczego nie wysyła samo', function () {
    $page = fillInquiry(visit('/zapytanie'), $this->pickup, $this->return)->wait(1);
    $page->script('window.realFetch = window.fetch; window.fetch = () => Promise.reject(new TypeError("Failed to fetch")); null;');
    $page->click('button[type=submit]')->assertSee('Brak sieci. Zadzwoń:')->assertVisible('.msg a[href^="tel:"]')->assertValue('#pole-email', 'anna@example.com');

    $page->script('window.fetch = window.realFetch; null;');
    $page->wait(1);
    expect(Inquiry::query()->count())->toBe(0);

    $page->click('button[type=submit]')->assertSee('Dziękujemy, zapytanie dotarło.')->assertDontSee('Brak sieci');
});

it('obsługa czyta wysłane zapytanie w panelu', function () {
    fillInquiry(visit('/zapytanie?kamper=baron-65'), $this->pickup, $this->return)->fill('#pole-message', 'Jedziemy w góry.')->click('button[type=submit]')->assertSee('Dziękujemy');

    $this->actingAs(User::factory()->staff()->create());
    visit('/admin/inquiries')->assertSee('Anna Przykładowa')->assertSee('Elnagh Baron 65');
    visit('/admin/inquiries/'.Inquiry::query()->sole()->id)->assertSee('Jedziemy w góry.')->assertSee('anna@example.com')->assertNoJavaScriptErrors();
});

it('srv-4: obsługa widzi błąd wysyłki i wysyła zapytanie ponownie', function (int $width) {
    $this->actingAs(User::factory()->staff()->create());
    $inquiry = Inquiry::factory()->create([
        'vanyard_status' => InquiryStatus::Failed, 'vanyard_code' => 401, 'vanyard_attempts' => 1, 'vanyard_message' => 'integration_unauthorized',
        'message' => 'Czy można zabrać psa?',
    ]);
    $inquiry->update(['vanyard_payload' => EnquiryPayload::json($inquiry, true)]);

    $page = visit("/admin/inquiries/{$inquiry->id}")->resize($width, 900)->assertSee('Błąd do sprawdzenia');
    expect($page->script('document.documentElement.scrollWidth <= window.innerWidth'))->toBeTrue();

    $page->press('Wyślij ponownie')->assertSee('Zapytanie czeka na wysłanie.')->assertSee('Oczekuje')->assertDontSee('Błąd do sprawdzenia')->assertNoJavaScriptErrors();
    visit('/admin/inquiries')->resize($width, 900)->assertSee('Oczekuje')->assertDontSee('Wyślij ponownie');
})->with([390, 1440]);

it('s00-1, s03-1: formularz na karcie mieści się w oknie, a cena stoi z lewej albo nad nim', function (int $width, string $slug) {
    $page = visit("/kampery/{$slug}")->resize($width, 900)->assertSee('Cena za dobę')->assertNoSmoke();
    $page->click('#zapytanie button[type=submit]')->assertSee('Popraw zaznaczone pola (5).');

    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width);

    [$price, $form] = $page->script('[document.querySelector("#zapytanie").previousElementSibling, document.querySelector("#zapytanie")].map((box) => { const { left, top, right, bottom } = box.getBoundingClientRect(); return { left, top, right, bottom }; })');
    $width >= 1024
        ? expect($price['top'])->toEqual($form['top'])->and($price['right'])->toBeLessThanOrEqual($form['left'])
        : expect($price['bottom'])->toBeLessThan($form['top'])->and($price['left'])->toEqual($form['left']);
})->with([320, 360, 390, 1440])->with(['baron-573', 'baron-65']);

it('s03-2: po wyborze odbioru sezon ma oznaczenie „Twój termin”, także dla czytnika ekranu', function () {
    $year = now()->addYear()->year;
    $marked = '[...document.querySelectorAll("#cena-h2 ~ div dl > [data-active]")].map((row) => row.innerText.replace(/\\s+/g, " ")).join("|")';
    $page = visit('/kampery/baron-573')->assertDontSee('Twój termin');

    $page->fill('#pole-pickup_date', "{$year}-07-10")->assertSee('· Twój termin');
    expect($page->script($marked))->toBe('Sezon wysoki · Twój termin 15 czerwca – 31 sierpnia, majówka 29 kwietnia – 5 maja 695 zł')
        ->and($page->script('document.querySelector("#cena-h2 ~ div p[aria-live]").innerText.replace(/\\s+/g, " ").trim()'))->toBe('Twój termin: Sezon wysoki, 695 zł za dobę.');

    $page->fill('#pole-pickup_date', "{$year}-12-10")->assertSeeIn('[data-active]', 'Sezon niski');
});

it('s03-15: „zmień” przenosi wszystkie dane i numer zgłoszenia, a „wstecz” oddaje je karcie', function () {
    $page = fillInquiry(visit('/kampery/baron-573'), $this->pickup, $this->return)
        ->select('#pole-flexible_days', '3')->select('#pole-people', '4')->fill('#pole-phone', '600 100 200')->fill('#pole-message', 'Jedziemy w góry')->wait(1);
    // Serwer zapisuje, ale odpowiedź nie dociera: po „zmień” to dalej to samo zapytanie.
    $page->script('const realFetch = window.fetch; window.fetch = (...request) => realFetch(...request).then(() => Promise.reject(new TypeError("Failed to fetch"))); null;');
    $page->click('#zapytanie button[type=submit]')->assertSee('Brak sieci. Zadzwoń:');

    $page->click('#zmien-kamper')->assertPathIs('/zapytanie')->assertValue('#pole-camper', 'baron-573')
        ->assertValue('#pole-pickup_date', $this->pickup)->assertValue('#pole-return_date', $this->return)->assertValue('#pole-flexible_days', '3')->assertValue('#pole-people', '4')
        ->assertValue('#pole-name', 'Anna Przykładowa')->assertValue('#pole-email', 'anna@example.com')->assertValue('#pole-phone', '600 100 200')
        ->assertValue('#pole-message', 'Jedziemy w góry')->assertChecked('#pole-consent');

    $page->select('#pole-camper', 'baron-65')->fill('#pole-message', 'Jedziemy nad morze')->wait(1)
        ->back()->assertPathIs('/kampery/baron-573')->assertValue('#pole-message', 'Jedziemy nad morze')->assertSeeIn('#zapytanie', 'Elnagh Baron 573');

    $page->forward()->assertPathIs('/zapytanie')->assertValue('#pole-name', 'Anna Przykładowa')->assertValue('#pole-camper', 'baron-65')
        ->click('main button[type=submit]')->assertSee('Dziękujemy, zapytanie dotarło.');
    expect(Inquiry::query()->sole())->camper_name->toBe('Elnagh Baron 65')->message->toBe('Jedziemy nad morze');

    $page->script('history.go(-2); null;');
    $page->assertPathIs('/kampery/baron-573')->wait(1)->assertValue('#pole-name', '');
});

it('s03-15: nowe wejście na stronę zapytania po „zmień” zaczyna od pustego formularza', function () {
    $page = fillInquiry(visit('/kampery/baron-573'), $this->pickup, $this->return)->click('#zmien-kamper')->assertPathIs('/zapytanie')->assertValue('#pole-name', 'Anna Przykładowa');

    $page->navigate('/kampery/baron-573')->assertSee('Cena za dobę')->wait(1)->assertValue('#pole-name', '')
        ->navigate('/zapytanie?kamper=baron-573')->assertSee('Co będzie dalej')->wait(1)->assertValue('#pole-name', '');
});

it('s03-15: kamper zdjęty ze strony po „zmień” staje się „Bez znaczenia”, a dane zostają', function () {
    $page = fillInquiry(visit('/kampery/baron-573'), $this->pickup, $this->return);
    Camper::query()->where('slug', 'baron-573')->update(['status' => 'draft']);

    $page->click('#zapytanie button[type=submit]')->assertSee('Tego kampera nie ma już na stronie.')->click('a[href="#zmien-kamper"]');
    expect($page->script('document.activeElement.id'))->toBe('zmien-kamper');

    $page->keys('#zmien-kamper', 'Enter')->assertPathIs('/zapytanie')->assertValue('#pole-name', 'Anna Przykładowa')->assertValue('#pole-camper', '')
        ->click('main button[type=submit]')->assertSee('Dziękujemy, zapytanie dotarło.');
});

it('s05-6: karta przywrócona z pamięci przeglądarki nie pokazuje danych wysłanych gdzie indziej', function () {
    $page = fillInquiry(visit('/kampery/baron-573'), $this->pickup, $this->return)->wait(1);
    $page->script('sessionStorage.clear(); window.dispatchEvent(new PageTransitionEvent("pageshow", { persisted: true })); null;');

    $page->wait(2)->assertPathIs('/kampery/baron-573')->assertValue('#pole-name', '')->assertNotChecked('#pole-consent');
});

it('s03-13, s03-14: na karcie awaria i brak sieci pokazują telefon, zostawiają dane i pozwalają wysłać ponownie', function (string $response, string $message) {
    $page = fillInquiry(visit('/kampery/baron-65'), $this->pickup, $this->return)->wait(1);
    $page->script("window.realFetch = window.fetch; window.fetch = () => {$response}; null;");
    $page->click('#zapytanie button[type=submit]')->assertSee($message)->assertVisible('#zapytanie .msg a[href^="tel:"]')->assertValue('#pole-name', 'Anna Przykładowa');

    $page->script('window.fetch = window.realFetch; null;');
    $page->wait(1);
    expect(Inquiry::query()->count())->toBe(0);

    $page->click('#zapytanie button[type=submit]')->assertSee('Dziękujemy, zapytanie dotarło.');
    expect(Inquiry::query()->sole()->camper_name)->toBe('Elnagh Baron 65');
})->with([
    'awaria' => ['Promise.resolve(new Response("", { status: 503 }))', 'Nie udało się wysłać zapytania. Zadzwoń:'],
    'brak sieci' => ['Promise.reject(new TypeError("Failed to fetch"))', 'Brak sieci. Zadzwoń:'],
]);

it('formularz na innej karcie nie kasuje danych poprzedniego', function (string $address) {
    $page = fillInquiry(visit($address), $this->pickup, $this->return)->select('#pole-people', '5')->click('#podpowiedz-miejsca a')->assertPathIs('/kampery/baron-65');
    $page->fill('#pole-name', 'Ktoś Inny')->wait(1)->assertValue('#pole-email', '');

    $page->back()->assertPathIs(strtok($address, '?'))->assertValue('#pole-name', 'Anna Przykładowa')->assertValue('#pole-email', 'anna@example.com')->assertValue('#pole-people', '5');
    $page->forward()->assertPathIs('/kampery/baron-65')->assertValue('#pole-name', 'Ktoś Inny')->assertValue('#pole-email', '');
})->with(['/kampery/baron-573', '/zapytanie?kamper=baron-573']);

it('s03-11: po utraconej odpowiedzi i zajrzeniu na inną kartę to dalej jedno zapytanie', function () {
    $page = fillInquiry(visit('/kampery/baron-573'), $this->pickup, $this->return)->select('#pole-people', '5')->wait(1);
    $page->script('const realFetch = window.fetch; window.fetch = (...request) => realFetch(...request).then(() => Promise.reject(new TypeError("Failed to fetch"))); null;');
    $page->click('#zapytanie button[type=submit]')->assertSee('Brak sieci. Zadzwoń:');

    $page->click('#podpowiedz-miejsca a')->assertPathIs('/kampery/baron-65')->fill('#pole-message', 'Dopisek')->wait(1)
        ->back()->assertPathIs('/kampery/baron-573')->assertValue('#pole-name', 'Anna Przykładowa')
        ->click('#zapytanie button[type=submit]')->assertSee('Dziękujemy, zapytanie dotarło.');
    expect(Inquiry::query()->count())->toBe(1);
});

it('„zmień” z Ctrl nie wypełnia formularza przy następnym zwykłym wejściu', function () {
    $page = fillInquiry(visit('/kampery/baron-573'), $this->pickup, $this->return)->wait(1);
    $page->script('const link = document.querySelector("#zmien-kamper"); document.addEventListener("click", (event) => event.preventDefault(), { once: true }); link.dispatchEvent(new MouseEvent("click", { ctrlKey: true, bubbles: true, cancelable: true })); null;');

    $page->navigate('/zapytanie?kamper=baron-573')->assertSee('Co będzie dalej')->wait(1)->assertValue('#pole-name', '')
        ->navigate('/kampery/baron-573')->assertSee('Cena za dobę')->wait(1)->assertValue('#pole-name', '');
});

// Scenariusz: .ai/qa/zapytanie/zapytanie-001-termin-na-dwa-sezony.md
it('s03-2, s03-10: na karcie termin od sezonu średniego do wysokiego ma oznaczenie i minimum sezonu odbioru, a zapytanie wychodzi', function () {
    $year = now()->addYear()->year;
    $page = fillInquiry(visit('/kampery/baron-573'), "{$year}-06-12", "{$year}-06-16")
        ->assertSee('Sezon średni: minimalny najem to 5 dób, a Twój termin ma 4 doby.')
        ->assertSeeIn('[data-active]', 'Sezon średni');

    $page->click('#zapytanie button[type=submit]')->assertSee('Dziękujemy, zapytanie dotarło.');
    expect(Inquiry::query()->sole())->pickup_date->toDateString()->toBe("{$year}-06-12")->return_date->toDateString()->toBe("{$year}-06-16");
});

// Scenariusz: .ai/qa/zapytanie/zapytanie-002-formularz-w-dwoch-kartach.md
it('s03-11: formularze otwarte w dwóch kartach i wysłane po kolei to dwa zapytania z osobnymi numerami', function () {
    $first = fillInquiry(visit('/zapytanie'), $this->pickup, $this->return);
    $second = fillInquiry(visit('/zapytanie'), $this->pickup, $this->return)->fill('#pole-name', 'Jan Przykładowy');

    $first->click('button[type=submit]')->assertSee('Dziękujemy, zapytanie dotarło.');
    $second->click('button[type=submit]')->assertSee('Dziękujemy, zapytanie dotarło.');

    $inquiries = Inquiry::query()->orderBy('id')->get();
    expect($inquiries->pluck('name')->all())->toBe(['Anna Przykładowa', 'Jan Przykładowy'])
        ->and($inquiries->pluck('external_ref')->unique())->toHaveCount(2)
        ->and(DB::table('jobs')->where('payload', 'like', '%SendInquiryToVanyard%')->count())->toBe(2);
});

// Scenariusz: .ai/qa/zapytanie/zapytanie-003-klauzula-zmieniona-w-trakcie.md
it('klauzula zmieniona w panelu przy otwartym formularzu nie blokuje wysłania, a zapytanie ma chwilę zgody', function () {
    CompanySettings::current()->update(['inquiry_privacy_notice' => '<p>Stara klauzula informacyjna.</p>']);
    $page = fillInquiry(visit('/zapytanie'), $this->pickup, $this->return)->assertSee('Stara klauzula informacyjna.');

    CompanySettings::current()->update(['inquiry_privacy_notice' => '<p>Nowa klauzula informacyjna.</p>']);
    $page->click('button[type=submit]')->assertSee('Dziękujemy, zapytanie dotarło.');

    // Specyfikacja nie przechowuje wersji klauzuli: zapytanie ma tylko chwilę zgody.
    expect(Inquiry::query()->sole()->consented_at)->not->toBeNull();
});
