<?php

declare(strict_types=1);

use App\Actions\SubmitInquiry;
use App\Data\InquiryData;
use App\Enums\InquirySource;
use App\Enums\InquiryStatus;
use App\Integrations\Vanyard\EnquiryPayload;
use App\Jobs\SendInquiryToVanyard;
use App\Livewire\InquiryForm;
use App\Models\Camper;
use App\Models\CompanySettings;
use App\Models\Inquiry;
use App\Models\Season;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Log\Events\MessageLogged;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->travelTo('2027-02-03 12:00:00');
    publishedCamper(['model_name' => 'Baron 573', 'slug' => 'baron-573', 'class_key' => 'baron-573', 'seats' => 4, 'position' => 1]);
    publishedCamper(['model_name' => 'Baron 65', 'slug' => 'baron-65', 'class_key' => 'baron-65', 'seats' => 5, 'position' => 2]);
});

/** @param array<string, mixed> $changes */
function filledForm(array $changes = []): Testable
{
    $fields = [
        'pickup_date' => '2027-07-10', 'return_date' => '2027-07-17', 'name' => ' Anna Przykładowa ',
        'email' => 'anna@example.com', 'phone' => '600 100 200', 'consent' => true, ...$changes,
    ];

    return livewire(InquiryForm::class)->set(collect($fields)->mapWithKeys(fn (mixed $value, string $field): array => ["fields.{$field}" => $value])->all());
}

it('srv-2: zapisuje zapytanie ze wszystkimi polami i prowadzi do potwierdzenia', function () {
    filledForm(['camper' => 'baron-573', 'flexible_days' => '3', 'people' => '4', 'message' => "Pierwszy raz.\nJedziemy w góry."])
        ->call('submit')
        ->assertHasNoErrors()
        ->assertReturned(true)
        ->assertRedirectContains('/zapytanie/wyslano?expires='.now()->addMinutes(10)->timestamp.'&');

    $inquiry = Inquiry::query()->sole();

    expect($inquiry->source)->toBe(InquirySource::InquiryPage)
        ->and($inquiry->camper_name)->toBe('Elnagh Baron 573')
        ->and($inquiry->camper_class)->toBe('baron-573')
        ->and($inquiry->term())->toBe('10.07.2027 – 17.07.2027 · 7 dób · termin elastyczny ±3 dni')
        ->and($inquiry->people)->toBe(4)
        ->and($inquiry->name)->toBe('Anna Przykładowa')
        ->and($inquiry->email)->toBe('anna@example.com')
        ->and($inquiry->phone)->toBe('600 100 200')
        ->and($inquiry->message)->toBe("Pierwszy raz.\nJedziemy w góry.")
        ->and($inquiry->consented_at->toDateTimeString())->toBe('2027-02-03 12:00:00')
        ->and(session(InquiryForm::SENT_INQUIRY))->toBe($inquiry->id);
});

it('s03-3: wystarczy e-mail albo telefon, a reszta pól jest nieobowiązkowa', function (array $contact) {
    filledForm(['email' => '', 'phone' => '', ...$contact])->call('submit')->assertHasNoErrors();

    $inquiry = Inquiry::query()->sole();
    expect($inquiry->only(['email', 'phone']))->toBe(['email' => null, 'phone' => null, ...$contact])
        ->and($inquiry->camper_name)->toBeNull()
        ->and($inquiry->camperLabel())->toBe('Bez znaczenia')
        ->and($inquiry->message)->toBeNull();
})->with([
    'e-mail' => [['email' => 'anna@example.com']],
    'telefon' => [['phone' => '600100200']],
]);

it('s03-3, s03-5: pusty formularz pokazuje wszystkie błędy z linkami do pól i nic nie zapisuje', function () {
    $form = livewire(InquiryForm::class)->call('submit')
        ->assertReturned(false)
        ->assertSet('blocked', false)
        ->assertDontSee('Spróbuj ponownie za kilka minut.')
        ->assertSeeHtmlInOrder([
            'Popraw zaznaczone pola (5).', 'Podaj datę odbioru.', 'Podaj datę zwrotu.', 'Podaj imię i nazwisko.',
            'Podaj e-mail albo telefon.', 'Zaznacz zgodę, żebyśmy mogli odpowiedzieć.',
        ])
        ->assertSeeHtml('href="#pole-email"');

    $form->set('fields.name', 'Anna Przykładowa')->assertSee('Popraw zaznaczone pola (4).')->assertDontSee('Podaj imię i nazwisko.');
    $form->set('fields.phone', '600100200')->assertSee('Popraw zaznaczone pola (3).');

    $this->assertDatabaseEmpty('inquiries');
});

it('srv-1, srv-9: serwer odrzuca złe wartości, także wysłane z pominięciem przeglądarki', function (array $fields, string $key, string $message) {
    filledForm($fields)->call('submit')->assertHasErrors([$key])->assertSee($message);

    $this->assertDatabaseEmpty('inquiries');
})->with([
    's03-7: odbiór wczoraj' => [['pickup_date' => '2027-02-02'], 'pickup_date', 'Data odbioru nie może być w przeszłości.'],
    'data, której nie ma' => [['pickup_date' => '2027-02-30'], 'pickup_date', 'Podaj datę odbioru.'],
    's03-8: zwrot w dniu odbioru' => [['return_date' => '2027-07-10'], 'return_date', 'Data zwrotu musi być późniejsza niż data odbioru.'],
    's03-8: zwrot przed odbiorem' => [['return_date' => '2027-07-01'], 'return_date', 'Data zwrotu musi być późniejsza niż data odbioru.'],
    'imię z jednej litery' => [['name' => ' A. '], 'name', 'Podaj imię i nazwisko.'],
    'za długie imię' => [['name' => str_repeat('a', 201)], 'name', 'najwyżej 200 znaków'],
    'e-mail bez domeny' => [['email' => 'anna@example'], 'email', 'Sprawdź adres e-mail.'],
    'dwie kropki z rzędu w adresie' => [['email' => 'anna..nowak@example.com'], 'email', 'Sprawdź adres e-mail.'],
    'za długi e-mail' => [['email' => str_repeat('a', 244).'@example.com'], 'email', 'najwyżej 255 znaków'],
    'reklama w nawiasie w adresie' => [['email' => 'anna@(reklama.example)example.com'], 'email', 'Sprawdź adres e-mail.'],
    'reklama w cudzysłowie w adresie' => [['email' => '"reklama.example"@example.com'], 'email', 'Sprawdź adres e-mail.'],
    'za długi telefon' => [['phone' => str_repeat('1', 41)], 'phone', 'najwyżej 40 znaków'],
    'za długa wiadomość' => [['message' => str_repeat('a', 5001)], 'message', 'najwyżej 5000 znaków'],
    'nieznany kamper' => [['camper' => 'baron-999'], 'camper', 'Tego kampera nie ma już na stronie.'],
    'dni spoza listy' => [['flexible_days' => '30'], 'flexible_days', 'Wybierz z listy'],
    'pusta liczba osób' => [['people' => ' '], 'people', 'Wybierz liczbę osób z listy.'],
    'puste dni' => [['flexible_days' => ''], 'flexible_days', 'Wybierz z listy'],
    'za dużo osób' => [['people' => '6'], 'people', 'Wybierz liczbę osób z listy.'],
    'zero osób' => [['people' => '0'], 'people', 'Wybierz liczbę osób z listy.'],
    'bez zgody' => [['consent' => false], 'consent', 'Zaznacz zgodę'],
]);

it('s03-6: rozpoznaje numery telefonów', function (string $phone, bool $valid) {
    $form = filledForm(['phone' => $phone])->call('submit');

    $valid ? $form->assertHasNoErrors() : $form->assertHasErrors(['phone'])->assertSee('Sprawdź numer telefonu. Powinien mieć 9 cyfr.');
})->with([
    ['600100200', true],
    ['+48 600-100-200', true],
    ['0048 600 100 200', true],
    ['48600100200', true],
    ['+49 (30) 1234567', true],
    ['0049301234567', true],
    'twarde spacje' => ["600\u{00A0}100\u{00A0}200", true],
    'półpauzy' => ['600–100–200', true],
    'znaki kierunku' => ["\u{202D}600100200\u{202C}", true],
    ['60010020', false],
    ['+48 600 100 20', false],
    ['+48 600 100 2000', false],
    ['zadzwoń', false],
]);

it('czyści niewidoczne znaki, zanim zapisze dane', function () {
    filledForm(['name' => "Anna\0 Przykładowa\u{00A0}", 'email' => "anna\u{200B}@example.com\u{00A0}", 'phone' => "600\u{00A0}100–200", 'message' => "Góry\nalbo\0 morze", 'camper' => "baron-573\u{00A0}\x01"])
        ->call('submit')->assertHasNoErrors();

    expect(Inquiry::query()->sole())
        ->name->toBe('Anna Przykładowa')
        ->email->toBe('anna@example.com')
        ->phone->toBe('600 100-200')
        ->message->toBe("Góry\nalbo morze")
        ->camper_class->toBe('baron-573');
});

it('s03-7: „dziś” liczy się w czasie polskim', function () {
    $this->travelTo('2027-07-09 22:30:00');

    filledForm(['pickup_date' => '2027-07-09'])->call('submit')->assertHasErrors(['pickup_date']);
    filledForm(['pickup_date' => '2027-07-10'])->call('submit')->assertHasNoErrors();
});

it('s03-4: przed wysłaniem pokazuje tylko błędy pól, z których klient już wyszedł', function () {
    $form = livewire(InquiryForm::class)->assertDontSee('Popraw zaznaczone pola')->assertDontSee('Spróbuj ponownie za kilka minut.')
        ->assertSet('attempted', false)->assertSet('blocked', false)->assertSet('announcement', '')->assertSet('website', '');

    $form->call('leave', 'name')->assertSee('Podaj imię i nazwisko.')->assertDontSee('Podaj datę odbioru.')->assertDontSee('Popraw zaznaczone pola');
    expect($form->get('announcement'))->toBe('Podaj imię i nazwisko.');
    $form->call('leave', 'name')->assertSet('left', ['name']);
    $form->set('fields.consent', true)->assertSet('announcement', '');
    $form->call('leave', 'email')->assertSet('announcement', '')->assertDontSee('Podaj e-mail albo telefon.');
    $form->call('leave', 'phone')->assertSee('Podaj e-mail albo telefon.')->assertSet('announcement', 'Podaj e-mail albo telefon.');
    $form->set('fields.email', 'anna@example.com')->assertDontSee('Podaj e-mail albo telefon.');
    $form->call('leave', 'email')->assertSet('announcement', '');
    $form->set('fields.name', 'Anna Przykładowa')->assertDontSee('Podaj imię i nazwisko.');
    $form->call('leave', 'name')->assertSet('announcement', '');

    // Błąd kontaktu widać dopiero po wyjściu z obu pól, w dowolnej kolejności.
    livewire(InquiryForm::class)->call('leave', 'phone')->assertSet('announcement', '')->assertDontSee('Podaj e-mail albo telefon.')
        ->call('leave', 'email')->assertSet('announcement', 'Podaj e-mail albo telefon.');

    // Pusty zwrot nie ma błędu, gdy klient wyszedł tylko z daty odbioru.
    livewire(InquiryForm::class)->set('fields.pickup_date', '2027-07-10')->call('leave', 'pickup_date')->assertDontSee('Podaj datę zwrotu.');

    // Zwrot jest już wpisany, więc zmiana odbioru od razu pokazuje konflikt.
    $form->set('fields.return_date', '2027-07-01')->set('fields.pickup_date', '2027-07-10')->assertDontSee('musi być późniejsza')
        ->call('leave', 'pickup_date')->assertSee('Data zwrotu musi być późniejsza niż data odbioru.');
});

it('s03-10: krótszy termin niż minimum sezonu tylko podpowiada', function () {
    Season::factory()->create(['name' => 'Sezon wysoki', 'min_days' => 7, 'periods' => [['from' => '07-01', 'to' => '08-31']]]);

    filledForm(['return_date' => '2027-07-12'])
        ->assertSee('Sezon wysoki: minimalny najem to 7 dób, a Twój termin ma 2 doby. Zapytanie i tak możesz wysłać.')
        ->set('fields.return_date', '2027-07-17')->assertDontSee('minimalny najem')
        ->set(['fields.pickup_date' => '2027-06-10', 'fields.return_date' => '2027-06-11'])->assertDontSee('minimalny najem')
        ->set(['fields.pickup_date' => '2027-07-10', 'fields.return_date' => '2027-07-10'])->assertDontSee('minimalny najem')
        ->set(['fields.pickup_date' => '2027-07-10', 'fields.return_date' => '2027-07-12'])
        ->call('submit')->assertHasNoErrors();
});

it('s03-10: w majówkę podpowiada własne minimum okresu', function () {
    $year = now()->addYear()->year;
    Season::factory()->create(['name' => 'Sezon wysoki', 'min_days' => 7, 'periods' => [['from' => '06-15', 'to' => '08-31'], ['from' => '04-29', 'to' => '05-05', 'name' => 'majówka', 'min_days' => 4]]]);

    filledForm(['pickup_date' => "{$year}-04-30", 'return_date' => "{$year}-05-03"])
        ->assertSee('minimalny najem to 4 doby, a Twój termin ma 3 doby.')
        ->set('fields.return_date', "{$year}-05-04")->assertDontSee('minimalny najem');
});

// Scenariusz: .ai/qa/zapytanie/zapytanie-001-termin-na-dwa-sezony.md
it('s03-2, s03-10: termin od sezonu średniego do wysokiego bierze oznaczenie i minimum z sezonu odbioru', function () {
    $year = now()->addYear()->year;
    $medium = Season::factory()->create(['name' => 'Sezon średni', 'min_days' => 5, 'position' => 1, 'periods' => [['from' => '05-04', 'to' => '06-14']]]);
    Season::factory()->create(['name' => 'Sezon wysoki', 'min_days' => 7, 'position' => 2, 'periods' => [['from' => '06-15', 'to' => '08-31']]]);

    camperPageForm('baron-573', ['return_date' => "{$year}-06-16", 'name' => 'Anna Przykładowa', 'email' => 'anna@example.com', 'consent' => true])
        ->set('fields.pickup_date', "{$year}-06-12")->assertDispatched('season-chosen', season: $medium->id)
        ->assertSee('Sezon średni: minimalny najem to 5 dób, a Twój termin ma 4 doby. Zapytanie i tak możesz wysłać.')
        // Pięć dób spełnia minimum sezonu odbioru, choć sezon zwrotu wymaga siedmiu.
        ->set('fields.return_date', "{$year}-06-17")->assertDontSee('minimalny najem')
        ->call('submit')->assertHasNoErrors();

    expect(Inquiry::query()->sole())->pickup_date->toDateString()->toBe("{$year}-06-12")->return_date->toDateString()->toBe("{$year}-06-17");
});

it('s03-9: za mało miejsc podpowiada większy kamper i nie blokuje wysłania', function () {
    $form = filledForm(['camper' => 'baron-573', 'people' => '5'])
        ->assertSee('Baron 573 ma 4 miejsca, Baron 65 ma 5 miejsc.')
        ->assertSeeHtml('href="'.route('campers.show', 'baron-65').'"');

    $form->set('fields.camper', 'baron-65')->assertDontSee('ma 5 miejsc')
        ->set('fields.camper', 'baron-573')->call('submit')->assertHasNoErrors();
});

it('s03-9: bez większego kampera podpowiada samą liczbę miejsc', function () {
    publishedCamper(['model_name' => 'Mały', 'slug' => 'maly', 'seats' => 2]);
    $form = filledForm(['camper' => 'maly', 'people' => '3'])->assertSee('Mały ma 2 miejsca, Baron 573 ma 4 miejsca.');

    Camper::query()->where('slug', '!=', 'maly')->update(['seats' => 2]);

    $form->set('fields.people', '2')->assertDontSee('Mały ma 2')->set('fields.people', '3')->assertSee('Mały ma 2 miejsca.');
});

it('s04-2, s04-3, s04-4: wypełnia pola z adresu, a nieznane wartości pomija bez błędu', function (array $query, array $expected, bool $startsAtName) {
    $form = Livewire::withQueryParams($query)->test(InquiryForm::class)->assertHasNoErrors()->assertSet('startsAtName', $startsAtName);

    foreach (['camper' => '', 'pickup_date' => '', 'return_date' => '', 'people' => '2', ...$expected] as $field => $value) {
        $form->assertSet("fields.{$field}", $value);
    }
})->with([
    'nic' => [[], [], false],
    'szybki formularz' => [['od' => '2027-07-10', 'do' => '2027-07-17', 'elastycznie' => '3', 'osoby' => '4'], ['flexible_days' => '3', 'pickup_date' => '2027-07-10', 'return_date' => '2027-07-17', 'people' => '4'], true],
    'sam kamper' => [['kamper' => 'baron-573'], ['camper' => 'baron-573'], false],
    'śmieci' => [['kamper' => 'baron-999', 'od' => 'jutro', 'do' => '2027-02-30', 'elastycznie' => '2', 'osoby' => '99'], [], false],
    'listy zamiast tekstu' => [['kamper' => ['a'], 'od' => ['b'], 'elastycznie' => ['3'], 'osoby' => ['1']], [], false],
]);

it('s04-2: daty z adresu, które nie przechodzą reguł formularza, pomija bez błędu, a kursor nie przeskakuje dat (#83)', function (array $query, string $pickup, string $return, bool $startsAtName) {
    $this->travelTo('2027-02-03 12:00:00');

    Livewire::withQueryParams($query)->test(InquiryForm::class)
        ->assertHasNoErrors()
        ->assertSet('fields.pickup_date', $pickup)
        ->assertSet('fields.return_date', $return)
        ->assertSet('startsAtName', $startsAtName);
})->with([
    'odbiór w przeszłości' => [['od' => '2025-07-10', 'do' => '2025-07-17'], '', '', false],
    'odbiór wczoraj' => [['od' => '2027-02-02', 'do' => '2027-02-10'], '', '2027-02-10', false],
    'odbiór dziś' => [['od' => '2027-02-03', 'do' => '2027-02-10'], '2027-02-03', '2027-02-10', true],
    'zwrot przed odbiorem' => [['od' => '2027-07-17', 'do' => '2027-07-10'], '2027-07-17', '', false],
    'zwrot w dniu odbioru' => [['od' => '2027-07-17', 'do' => '2027-07-17'], '2027-07-17', '', false],
    'sam zwrot w przeszłości' => [['do' => '2027-02-01'], '', '', false],
    'sam zwrot w przyszłości' => [['do' => '2027-02-10'], '', '2027-02-10', false],
]);

it('s04-2, s03-7: „dziś” dla dat z adresu liczy się w czasie polskim (#83)', function () {
    $this->travelTo('2027-07-09 22:30:00');

    Livewire::withQueryParams(['od' => '2027-07-09', 'do' => '2027-07-17'])->test(InquiryForm::class)
        ->assertSet('fields.pickup_date', '')->assertSet('startsAtName', false);
    Livewire::withQueryParams(['od' => '2027-07-10', 'do' => '2027-07-17'])->test(InquiryForm::class)
        ->assertSet('fields.pickup_date', '2027-07-10')->assertSet('startsAtName', true);
});

it('s04-4: „Pomóżcie mi wybrać” zmienia podpowiedź przy wiadomości', function () {
    livewire(InquiryForm::class)->assertSee('Dokąd jedziecie?')->assertDontSee('Podpowiemy, który');
    Livewire::withQueryParams(['pomoc' => '1'])->test(InquiryForm::class)->assertSee('Podpowiemy, który')->assertDontSee('Dokąd jedziecie?');
});

it('s03-11: ten sam formularz wysłany dwa razy tworzy jedno zapytanie', function () {
    filledForm()->call('submit')->call('submit')->assertRedirectContains('/zapytanie/wyslano?expires=');

    $this->assertDatabaseCount('inquiries', 1);
});

it('klient nie zmieni numeru zgłoszenia', function () {
    livewire(InquiryForm::class)->set('externalRef', 'inny');
})->throws(CannotUpdateLockedPropertyException::class);

it('s03-13: błąd zapisu kończy się odpowiedzią 503, a w logu nie ma danych klienta', function () {
    $logged = [];
    Log::listen(function (MessageLogged $event) use (&$logged): void {
        $logged[] = [$event->message, $event->context];
    });
    DB::statement('ALTER TABLE inquiries ADD CONSTRAINT awaria CHECK (people = 0)');

    filledForm()->call('submit')->assertStatus(503);

    // Kod 23514 to naruszenie warunku CHECK w PostgreSQL.
    expect($logged)->toBe([['Nie udało się zapisać zapytania.', ['exception' => QueryException::class, 'code' => '23514']]]);
});

it('srv-6: zapisuje kampanię i stronę pierwszego wejścia', function () {
    $this->get('/kampery?utm_source=google&utm_medium=cpc&utm_campaign=lato-2027&utm_term=pomijane');
    $this->get('/cennik?utm_source=facebook');

    filledForm()->call('submit');

    $inquiry = Inquiry::query()->sole();
    expect($inquiry->utm)->toEqual(['source' => 'google', 'medium' => 'cpc', 'campaign' => 'lato-2027'])
        ->and($inquiry->landing_page)->toBe('/kampery');
});

it('srv-6: zepsute albo za długie wartości kampanii nie zatrzymują zapytania', function () {
    $this->get('/?utm_source=%00goo%FFgle&utm_medium[]=cpc&utm_campaign='.str_repeat('a', 300));

    filledForm()->call('submit')->assertHasNoErrors();

    $utm = Inquiry::query()->sole()->utm;
    expect($utm['source'])->toBe('goo?gle')
        ->and($utm)->not->toHaveKey('medium')
        ->and($utm['campaign'])->toHaveLength(200);
});

it('automat, który wypełnił ukryte pole, dostaje komunikat z telefonem, a nie potwierdzenie', function () {
    CompanySettings::current()->update(['phone' => '600 700 800']);

    filledForm()->set('website', 'https://example.com')->call('submit')
        ->assertReturned(false)
        ->assertSee('Nie udało się wysłać zapytania.')->assertSeeHtml('tel:+48600700800');

    $this->assertDatabaseEmpty('inquiries');
});

it('szóste zapytanie z jednego adresu w 10 minut czeka, a potem przechodzi', function () {
    foreach (range(1, 5) as $_) {
        filledForm()->call('submit');
    }
    $form = filledForm()->call('submit')->assertSee('Spróbuj ponownie za kilka minut.')->assertSet('fields.email', 'anna@example.com');
    $this->assertDatabaseCount('inquiries', 5);

    // Okno ma dokładnie 10 minut od pierwszego zapytania.
    $this->travel(599)->seconds();
    $form->call('submit')->assertReturned(false);
    $this->travel(1)->seconds();
    $form->call('submit')->assertRedirectContains('/zapytanie/wyslano?expires=');
    $this->assertDatabaseCount('inquiries', 6);
});

/** Kolejne żądania formularza przychodzą z tego adresu IP. */
function fromAddress(?string $address): void
{
    app()->rebinding('request', function ($app, Request $request) use ($address): void {
        $address === null ? $request->server->remove('REMOTE_ADDR') : $request->server->set('REMOTE_ADDR', $address);
    });
}

it('limit liczy się osobno dla każdego adresu IP, a w pamięci podręcznej jest skrót adresu', function () {
    fromAddress('203.0.113.1');
    foreach (range(1, 5) as $_) {
        filledForm()->call('submit')->assertReturned(true);
    }
    filledForm()->call('submit')->assertReturned(false)->assertSee('Spróbuj ponownie za kilka minut.');

    fromAddress('203.0.113.2');
    filledForm()->call('submit')->assertReturned(true);

    fromAddress('203.0.113.1');
    filledForm()->call('submit')->assertReturned(false);

    expect(RateLimiter::attempts('inquiry:'.sha1('203.0.113.1')))->toBe(7)
        ->and(RateLimiter::attempts('inquiry:'.sha1('203.0.113.2')))->toBe(1);
    $this->assertDatabaseCount('inquiries', 6);
});

it('żądanie bez adresu IP kończy się odpowiedzią 503 i nic nie zapisuje', function () {
    fromAddress(null);

    filledForm()->call('submit')->assertStatus(503);

    $this->assertDatabaseEmpty('inquiries');
});

it('ponowna wysyłka po utraconej odpowiedzi zapisuje poprawione dane w tym samym zapytaniu', function () {
    filledForm()->call('submit')
        ->set(['fields.phone' => '700 800 900', 'fields.return_date' => '2027-07-25', 'fields.message' => 'Nowy numer.'])
        ->call('submit')->assertReturned(true);

    expect(Inquiry::query()->sole()->only(['phone', 'message']))->toBe(['phone' => '700 800 900', 'message' => 'Nowy numer.'])
        ->and(Inquiry::query()->sole()->days())->toBe(15);
});

/** Zapytanie zaczęło iść do Vanyard, więc jego treść jest już ustalona. */
function handedOver(): void
{
    Inquiry::query()->update(['vanyard_payload' => '{}']);
}

it('srv-2: zapis dodaje jedną wysyłkę do kolejki, a ponowienie nie dodaje drugiej', function () {
    Queue::fake();
    $form = filledForm()->call('submit');
    $form->call('submit')->assertReturned(true);
    handedOver();
    $form->call('submit')->assertReturned(true);

    $inquiry = Inquiry::query()->sole();
    Queue::assertPushed(SendInquiryToVanyard::class, 1);
    Queue::assertPushed(fn (SendInquiryToVanyard $job): bool => $job->inquiry->is($inquiry));
});

it('zapytanie i wysyłka zapisują się razem albo wcale', function () {
    DB::statement('ALTER TABLE jobs ADD CONSTRAINT awaria CHECK (attempts > 99)');

    filledForm()->call('submit')->assertStatus(503);

    $this->assertDatabaseCount('inquiries', 0);
});

it('poprawka po rozpoczęciu wysyłki to nowe zapytanie ze źródłem i numerem poprzedniego', function () {
    Queue::fake();
    $this->get('/?utm_source=google');
    $form = filledForm()->call('submit');
    $token = $form->get('token');
    handedOver();
    session()->flush();

    $form->set('fields.phone', '700 800 900')->call('submit', $token)->assertReturned(true);
    [$first, $second] = Inquiry::query()->orderBy('id')->get()->all();

    expect($first)->phone->toBe('600 100 200')->corrected_ref->toBeNull()
        ->and($second)->phone->toBe('700 800 900')->corrected_ref->toBe($first->external_ref)->utm->toBe(['source' => 'google'])->landing_page->toBe('/')
        ->and(EnquiryPayload::json($second, true))->toContain("Klient poprawił zapytanie. To zastępuje numer {$first->external_ref}.");
    Queue::assertPushed(SendInquiryToVanyard::class, 2);

    // Odpowiedź znów zginęła: te same dane nic nie zmieniają, a powrót do pierwszej wersji to kolejna poprawka.
    $form->call('submit', $token)->assertReturned(true);
    $this->assertDatabaseCount('inquiries', 2);
    handedOver();
    $form->set('fields.phone', '600 100 200')->call('submit', $token)->assertReturned(true);

    expect(Inquiry::query()->latest('id')->first())->phone->toBe('600 100 200')->corrected_ref->toBe($second->external_ref);
    $this->assertDatabaseCount('inquiries', 3);
});

it('nowe zapytanie po potwierdzeniu nie jest poprawką poprzedniego', function () {
    $form = filledForm()->call('submit');
    $token = $form->get('token');
    $this->get($form->effects['redirect'])->assertOk();

    filledForm(['name' => 'Inny Termin'])->call('submit', $token);

    expect(Inquiry::query()->latest('id')->first())->name->toBe('Inny Termin')->corrected_ref->toBeNull();
});

it('poprawki wysłanego zapytania liczą się do limitu', function () {
    $form = filledForm();
    foreach (range(1, 5) as $number) {
        $form->set('fields.message', "Wersja {$number}")->call('submit')->assertReturned(true);
        handedOver();
    }

    $form->set('fields.message', 'Wersja 6')->call('submit')->assertReturned(false)->assertSee('Spróbuj ponownie za kilka minut.');
    $this->assertDatabaseCount('inquiries', 5);
});

it('s03-12, s05-3: awaria Vanyard nie zmienia tego, co widzi klient', function () {
    config(['queue.default' => 'sync', 'services.vanyard.endpoint' => 'https://vanyard.example.com', 'services.vanyard.secret' => 'whsec_YWJj']);
    Http::fakeSequence('vanyard.example.com*')->push(['id' => 'enq_1'], 201)->push(status: 503)->push(status: 401)->pushFailedConnection();

    $pages = array_map(function (): string {
        $form = filledForm()->call('submit')->assertReturned(true);

        return (string) preg_replace('/(csrf-token" content|_token" value|data-csrf)="[^"]*"/', '', (string) $this->get($form->effects['redirect'])->assertOk()->getContent());
    }, range(1, 4));

    expect(Inquiry::query()->orderBy('id')->pluck('vanyard_status')->all())
        ->toBe([InquiryStatus::Sent, InquiryStatus::Retrying, InquiryStatus::Failed, InquiryStatus::Retrying])
        ->and($pages[0])->toContain('Dziękujemy')
        ->and(array_unique($pages))->toHaveCount(1);
});

it('nieudane próby nie zużywają limitu, a ponowienie zapisanego zapytania zawsze przechodzi', function () {
    DB::statement('ALTER TABLE inquiries ADD CONSTRAINT awaria CHECK (people = 0)');
    foreach (range(1, 5) as $_) {
        filledForm()->call('submit')->assertStatus(503);
    }
    DB::statement('ALTER TABLE inquiries DROP CONSTRAINT awaria');

    $form = filledForm()->call('submit')->assertReturned(true);
    foreach (range(1, 4) as $_) {
        filledForm()->call('submit')->assertReturned(true);
    }

    $form->call('submit')->assertReturned(true);
    filledForm()->call('submit')->assertReturned(false);
    $this->assertDatabaseCount('inquiries', 5);
});

it('po odświeżeniu numer z przeglądarki daje jedno zapytanie, a podrobiony jest pomijany', function () {
    $first = filledForm()->call('submit');
    filledForm(['name' => 'Anna Nowa'])->call('submit', $first->get('token'))->assertReturned(true);

    expect(Inquiry::query()->sole()->name)->toBe('Anna Nowa');

    filledForm()->call('submit', 'podrobiony')->assertReturned(true);
    filledForm()->call('submit', Crypt::encryptString('identyfikator-sesji'))->assertReturned(true);
    $this->assertDatabaseCount('inquiries', 3);
});

it('powielone karty nie nadpisują potwierdzonych zapytań, a ponowiona wysyłka z kopii nie tworzy drugiego', function (bool $hasSession) {
    $confirm = function (Testable $form) use ($hasSession): void {
        $hasSession || session()->forget(InquiryForm::SENT_INQUIRY);
        $this->get($form->effects['redirect'])->assertOk()->assertSeeText('Dziękujemy');
    };

    $first = filledForm(['name' => 'Termin Jeden'])->call('submit');
    $token = $first->get('token');
    $confirm($first);
    $confirm(filledForm(['name' => 'Termin Dwa'])->call('submit', $token));

    // Odpowiedź na pierwszą próbę z trzeciej kopii ginie, klient wysyła jeszcze raz.
    filledForm(['name' => 'Termin Trzy'])->call('submit', $token);
    $confirm(filledForm(['name' => 'Termin Trzy'])->call('submit', $token));

    expect(Inquiry::query()->orderBy('id')->pluck('name')->all())->toBe(['Termin Jeden', 'Termin Dwa', 'Termin Trzy']);
})->with(['z sesją' => true, 'bez sesji' => false]);

it('srv-6: ponowna wysyłka nie kasuje kampanii z pierwszej', function () {
    $this->get('/?utm_source=google');
    $form = filledForm()->call('submit');
    session()->flush();

    $form->set('fields.phone', '700800900')->call('submit');

    expect(Inquiry::query()->sole())->phone->toBe('700800900')->utm->toBe(['source' => 'google'])->landing_page->toBe('/');
});

it('ponowienia jednego zapytania nie zużywają limitu innym', function () {
    $form = filledForm();
    foreach (range(1, 6) as $_) {
        $form->call('submit')->assertReturned(true);
    }

    filledForm()->call('submit')->assertReturned(true);
    $this->assertDatabaseCount('inquiries', 2);
});

it('akcja nie tworzy drugiego zapytania o tym samym numerze zgłoszenia', function () {
    $existing = Inquiry::factory()->create(['external_ref' => '7c9e6679-7425-40de-944b-e07fc1f90ae7']);
    $data = new InquiryData($existing->external_ref, InquirySource::InquiryPage, null, '2027-08-01', '2027-08-08', 0, 2, 'Ktoś Inny', 'inny@example.com', null, null);

    expect(app(SubmitInquiry::class)->handle($data)->name)->toBe('Ktoś Inny');
    $this->assertDatabaseCount('inquiries', 1);
});

/** @param array<string, mixed> $fields */
function camperPageForm(string $slug, array $fields = []): Testable
{
    $form = livewire(InquiryForm::class, ['camper' => Camper::query()->where('slug', $slug)->sole()]);

    return $form->set(collect($fields)->mapWithKeys(fn (mixed $value, string $field): array => ["fields.{$field}" => $value])->all());
}

const CAMPER_PAGE_FIELDS = ['pickup_date' => '2027-07-10', 'return_date' => '2027-07-17', 'name' => 'Anna Przykładowa', 'email' => 'anna@example.com', 'consent' => true];

it('s03-1: zapytanie z karty ma jej model i źródło „Karta kampera”', function () {
    camperPageForm('baron-65', CAMPER_PAGE_FIELDS)->assertSee('Elnagh Baron 65')->assertDontSee('Bez znaczenia')
        ->call('submit')->assertHasNoErrors()->assertRedirectContains('/zapytanie/wyslano?expires=');

    $inquiry = Inquiry::query()->sole();

    expect($inquiry->source)->toBe(InquirySource::CamperPage)->and($inquiry->camper_class)->toBe('baron-65');
});

it('s03-1: adres karty nie zmienia modelu ani pól formularza', function () {
    Livewire::withQueryParams(['kamper' => 'baron-65', 'od' => '2027-07-10', 'do' => '2027-07-17', 'pomoc' => '1'])
        ->test(InquiryForm::class, ['camper' => Camper::query()->where('slug', 'baron-573')->sole()])
        ->assertSet('fields.camper', 'baron-573')->assertSet('fields.pickup_date', '')->assertSet('startsAtName', false)->assertSee('Dokąd jedziecie?');
});

it('s03-2: data odbioru wskazuje sezon na karcie, a pusta, dawna albo spoza sezonów żadnego', function () {
    $season = Season::factory()->create(['periods' => [['from' => '07-01', 'to' => '08-31'], ['from' => '01-01', 'to' => '01-31']]]);

    camperPageForm('baron-573')
        ->set('fields.pickup_date', '2027-07-10')->assertDispatched('season-chosen', season: $season->id)
        ->set('fields.pickup_date', '2027-06-10')->assertDispatched('season-chosen', season: null)
        ->set('fields.pickup_date', '2027-01-10')->assertDispatched('season-chosen', season: null)
        ->set('fields.pickup_date', '')->assertDispatched('season-chosen', season: null);

    livewire(InquiryForm::class)->set('fields.pickup_date', '2027-07-10')->assertNotDispatched('season-chosen');

    // Odbiór dziś to jeszcze termin klienta, a zepsute daty nie dają ani sezonu, ani błędu serwera.
    $this->travelTo('2027-07-10 12:00:00');
    camperPageForm('baron-573')->set('fields.pickup_date', '2027-07-10')->assertDispatched('season-chosen', season: $season->id)
        ->set('fields.pickup_date', 'zzz')->assertDispatched('season-chosen', season: null)->assertOk();
    camperPageForm('baron-573', ['pickup_date' => '2027-07-11'])->set('fields.return_date', 'zzz')->assertOk()->assertDontSee('minimalny najem');
});

it('s03-9, s07-2: przy 5 osobach Baron 573 podpowiada Baron 65, a karta Baron 65 nie podpowiada nic', function () {
    camperPageForm('baron-573', ['people' => '5'])->assertSee('Baron 573 ma 4 miejsca, Baron 65 ma 5 miejsc.');
    camperPageForm('baron-65', ['people' => '5'])->assertDontSee('ma 5 miejsc');
});

it('kamper zdjęty ze strony w trakcie wypełniania: błąd prowadzi do „zmień”, a nic się nie zapisuje', function () {
    $form = camperPageForm('baron-573', CAMPER_PAGE_FIELDS);
    Camper::query()->where('slug', 'baron-573')->update(['status' => 'draft']);

    $form->call('submit')->assertHasErrors('camper')->assertSee('Tego kampera nie ma już na stronie.')->assertSeeHtml('href="#zmien-kamper"');
    $this->assertDatabaseCount('inquiries', 0);
});
