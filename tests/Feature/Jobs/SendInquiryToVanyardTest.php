<?php

declare(strict_types=1);

use App\Actions\SubmitInquiry;
use App\Data\InquiryData;
use App\Enums\InquirySource;
use App\Enums\InquiryStatus;
use App\Integrations\Vanyard\EnquiryPayload;
use App\Jobs\SendInquiryToVanyard;
use App\Models\Inquiry;
use GuzzleHttp\Psr7\Response as Psr7Response;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

const VANYARD = 'https://vanyard.example.com/zapytania';

beforeEach(function () {
    $this->travelTo('2027-02-03 12:00:00');
    config(['services.vanyard.endpoint' => VANYARD, 'services.vanyard.secret' => 'whsec_'.base64_encode('zmyslony-klucz')]);
});

/** Jedna próba wysyłki, jak w kolejce. */
function attempt(Inquiry $inquiry, int $number = 1): SendInquiryToVanyard
{
    $job = (new SendInquiryToVanyard($inquiry))->withFakeQueueInteractions();
    $job->job->attempts = $number;
    app()->call($job->handle(...));
    $inquiry->refresh();

    return $job;
}

/** @return array<string, mixed> */
function sentBody(): array
{
    return Http::recorded()->last()[0]->data();
}

it('wysyła podpisane zgłoszenie z wszystkimi danymi i zapisuje, co poszło', function () {
    Http::fake([VANYARD => Http::response(['id' => 'enq_1', 'status' => 'new'], 201)]);
    $inquiry = Inquiry::factory()->create([
        'source' => InquirySource::CamperPage, 'phone' => '600 100 200', 'people' => 4, 'message' => 'Czy można zabrać psa?',
        'utm' => ['source' => 'google'], 'landing_page' => '/kampery',
    ]);

    attempt($inquiry)->assertNotReleased();

    expect(sentBody())->toBe([
        'external_ref' => $inquiry->external_ref,
        'test' => true,
        'received_at' => '2027-02-03T12:00:00Z',
        'contact' => ['name' => 'Anna Przykładowa', 'email' => 'anna@example.com', 'phone' => '600 100 200'],
        'dates' => ['start' => '2027-07-10', 'end' => '2027-07-17', 'flexible' => false],
        'criterion' => ['type' => 'any'],
        'party_size' => 4,
        'message' => 'Czy można zabrać psa?',
        'utm' => ['source' => 'google'],
        'extra' => ['form_id' => 'karta-kampera', 'landing_page' => '/kampery'],
    ])->and($inquiry)->vanyard_status->toBe(InquiryStatus::Sent)->vanyard_id->toBe('enq_1')->vanyard_code->toBe(201)
        ->vanyard_attempts->toBe(1)->is_test->toBeTrue()->vanyard_attempted_at->toDateTimeString()->toBe('2027-02-03 12:00:00');

    Http::assertSent(function (Request $request) use ($inquiry): bool {
        $signed = "{$request->header('webhook-id')[0]}.{$request->header('webhook-timestamp')[0]}.{$request->body()}";

        return $request->body() === $inquiry->vanyard_payload
            && $request->hasHeader('Content-Type', 'application/json')
            && $request->hasHeader('Vanyard-Version', '1')
            && $request->header('webhook-timestamp')[0] === (string) now()->getTimestamp()
            && $request->header('webhook-signature')[0] === 'v1,'.base64_encode(hash_hmac('sha256', $signed, 'zmyslony-klucz', true));
    });
});

it('treść jest zapisana przed wysłaniem, a poprawka w trakcie połączenia to osobne zapytanie', function () {
    $inquiry = Inquiry::factory()->create();
    $transactions = DB::transactionLevel();
    Http::fake(function (Request $request) use ($inquiry, $transactions) {
        expect($inquiry->fresh()->vanyard_payload)->toBe($request->body())->and(DB::transactionLevel())->toBe($transactions);

        app(SubmitInquiry::class)->handle(new InquiryData(
            $inquiry->external_ref, $inquiry->source, null, '2027-07-10', '2027-07-17', 0, 2, $inquiry->name, $inquiry->email, '700 800 900', null,
        ));

        return Http::response(['id' => 'enq_1'], 201);
    });

    attempt($inquiry);

    expect($inquiry)->phone->toBeNull()->vanyard_status->toBe(InquiryStatus::Sent)
        ->and(Inquiry::query()->latest('id')->first())->phone->toBe('700 800 900')->corrected_ref->toBe($inquiry->external_ref)->vanyard_status->toBe(InquiryStatus::Pending);
});

it('spóźniony błąd nie zmienia zapytania, które dostarczyło inne zadanie', function () {
    Log::spy();
    $inquiry = Inquiry::factory()->create();
    Http::fake(function () use ($inquiry) {
        $inquiry->update(['vanyard_status' => InquiryStatus::Sent, 'vanyard_id' => 'enq_1']);

        return Http::response(status: 503);
    });

    attempt($inquiry)->assertNotReleased();
    expect($inquiry)->vanyard_status->toBe(InquiryStatus::Sent)->vanyard_id->toBe('enq_1');
    Log::shouldNotHaveReceived('error');
});

// Scenariusz: .ai/qa/zapytanie/zapytanie-005-granice-odpowiedzi-vanyard.md (granica 500/499, #97)
it('odpowiedź urwana w połowie liczy się według kodu', function (int $code, InquiryStatus $status) {
    Http::fake(fn () => throw new RequestException(new Response(new Psr7Response($code))));
    $inquiry = Inquiry::factory()->create();

    attempt($inquiry);

    expect($inquiry)->vanyard_status->toBe($status)->vanyard_code->toBe($code);
})->with([[503, InquiryStatus::Retrying], [500, InquiryStatus::Retrying], [499, InquiryStatus::Failed], [401, InquiryStatus::Failed]]);

it('wiadomość bez dopisków mieści się cała, aż do limitu', function () {
    $message = str_repeat('ą', 5000);

    expect(json_decode(EnquiryPayload::json(Inquiry::factory()->create(['message' => $message]), true), true)['message'])->toBe($message);
});

it('srv-7: wybrany model idzie jako klasa, a „Bez znaczenia” jako dowolny', function (?string $class, array $criterion) {
    Http::fake([VANYARD => Http::response(['id' => 'enq_1'], 201)]);

    attempt(Inquiry::factory()->create(['camper_class' => $class]));

    expect(sentBody()['criterion'])->toBe($criterion);
})->with([
    [null, ['type' => 'any']],
    ['baron-573', ['type' => 'class', 'class_key' => 'baron-573']],
]);

it('srv-8: termin elastyczny idzie z liczbą dni na końcu wiadomości', function (?string $message, string $expected) {
    Http::fake([VANYARD => Http::response(['id' => 'enq_1'], 201)]);

    attempt(Inquiry::factory()->create(['flexible_days' => 3, 'message' => $message]));

    expect(sentBody())->message->toBe($expected)->dates->flexible->toBeTrue();
})->with([
    [null, 'Termin elastyczny: ±3 dni.'],
    ['Jedziemy w góry.', "Jedziemy w góry.\n\nTermin elastyczny: ±3 dni."],
]);

it('srv-8: najdłuższa wiadomość nie wypycha liczby dni poza limit', function (string $character) {
    Http::fake([VANYARD => Http::response(['id' => 'enq_1'], 201)]);

    attempt(Inquiry::factory()->create(['flexible_days' => 7, 'message' => str_repeat($character, 5000)]));

    $message = sentBody()['message'];
    expect(strlen(mb_convert_encoding($message, 'UTF-16LE', 'UTF-8')) / 2)->toBeLessThanOrEqual(5000)->toBeGreaterThanOrEqual(4999)
        ->and($message)->toEndWith("{$character}…\n\nTermin elastyczny: ±7 dni.");
})->with(['ą', '🚐']);

it('srv-3: chwilowa awaria ponawia wysyłkę z tym samym numerem, w coraz większych odstępach', function () {
    Http::fake([VANYARD => Http::sequence()
        ->push(['error' => ['code' => 'service_unavailable', 'message' => 'Przerwa.']], 503)
        ->pushFailedConnection('Brak połączenia')
        ->push('<h1>Bad gateway</h1>', 502)
        ->push(['id' => 'enq_1', 'duplicate' => true], 200)]);
    $inquiry = Inquiry::factory()->create();

    attempt($inquiry, 1)->assertReleased(60);
    expect($inquiry)->vanyard_status->toBe(InquiryStatus::Retrying)->vanyard_code->toBe(503)->vanyard_message->toBe('service_unavailable: Przerwa.');

    attempt($inquiry, 2)->assertReleased(300);
    expect($inquiry)->vanyard_code->toBeNull()->vanyard_message->toBe('Brak połączenia');

    attempt($inquiry, 3)->assertReleased(1800);
    expect($inquiry)->vanyard_code->toBe(502)->vanyard_message->toBeNull();

    attempt($inquiry, 4)->assertNotReleased();
    expect($inquiry)->vanyard_status->toBe(InquiryStatus::Duplicate)->vanyard_id->toBe('enq_1')->vanyard_attempts->toBe(4);

    $requests = Http::recorded()->map(fn (array $pair): Request => $pair[0]);
    expect($requests->map(fn (Request $request): string => $request->data()['external_ref'])->unique()->all())->toBe([$inquiry->external_ref])
        ->and($requests->map(fn (Request $request): string => $request->header('webhook-id')[0])->unique())->toHaveCount(4);
});

it('srv-3: przy 429 czeka tyle, o ile prosi Vanyard, ale nie krócej niż zwykle i nie dłużej niż dobę', function (string $retryAfter, int $delay) {
    Http::fake([VANYARD => Http::response(['error' => ['code' => 'rate_limited']], 429, ['retry-after' => $retryAfter])]);

    attempt(Inquiry::factory()->create())->assertReleased($delay);
})->with([['600', 600], ['5', 60], ['9999999', 86_400], ['Wed, 03 Feb 2027 12:10:00 GMT', 60]]);

// Scenariusz: .ai/qa/zapytanie/zapytanie-005-granice-odpowiedzi-vanyard.md
it('srv-3, #97: od kodu 500 wysyłka wraca do kolejki, a 499 czeka na obsługę', function (int $code, InquiryStatus $status, bool $isRetried) {
    Http::fake([VANYARD => Http::response(status: $code)]);
    $inquiry = Inquiry::factory()->create();

    $job = attempt($inquiry);

    if ($isRetried) {
        $job->assertReleased(60);
    } else {
        $job->assertNotReleased();
    }
    expect($inquiry)->vanyard_status->toBe($status)->vanyard_code->toBe($code)->vanyard_id->toBeNull();
})->with([[500, InquiryStatus::Retrying, true], [499, InquiryStatus::Failed, false]]);

it('srv-3: po siódmej nieudanej próbie czeka na obsługę', function () {
    Log::spy();
    Http::fake([VANYARD => Http::response(status: 503)]);
    $inquiry = Inquiry::factory()->create();

    attempt($inquiry, 6)->assertReleased(43_200);
    Log::shouldNotHaveReceived('error');
    attempt($inquiry, 7)->assertNotReleased();

    expect($inquiry->vanyard_status)->toBe(InquiryStatus::Failed)
        ->and((new SendInquiryToVanyard($inquiry))->backoff())->toBe([60, 300, 1800, 7200, 21600, 43200]);
    Log::shouldHaveReceived('error')->once()->with('Zapytanie nie dotarło do Vanyard.', ['external_ref' => $inquiry->external_ref, 'code' => 503]);
});

// Scenariusz: .ai/qa/zapytanie/zapytanie-005-granice-odpowiedzi-vanyard.md (pusty `id`, #97)
it('srv-4: błąd integracji nie jest ponawiany i czeka na obsługę', function (int $code, mixed $body, ?string $message) {
    Http::fake([VANYARD => Http::response($body, $code, ['Location' => 'https://inny.example.com'])]);
    $inquiry = Inquiry::factory()->create();

    attempt($inquiry)->assertNotReleased();

    expect($inquiry)->vanyard_status->toBe(InquiryStatus::Failed)->vanyard_code->toBe($code)->vanyard_message->toBe($message)->vanyard_id->toBeNull();
    Http::assertSentCount(1);
})->with([
    [400, ['error' => ['code' => 'unsupported_version']], 'unsupported_version'],
    [401, ['error' => ['code' => 'integration_unauthorized', 'message' => "Zły\0podpis"]], 'integration_unauthorized: Zły podpis'],
    [413, ['error' => ['code' => 'payload_too_large']], 'payload_too_large'],
    [422, ['error' => ['code' => ['lista']]], null],
    [404, 'Nie ma takiej strony', null],
    [302, '', null],
    [200, '<h1>Przerwa techniczna</h1>', 'Odpowiedź bez identyfikatora zgłoszenia.'],
    [200, ['id' => ''], 'Odpowiedź bez identyfikatora zgłoszenia.'],
    [201, ['id' => ''], 'Odpowiedź bez identyfikatora zgłoszenia.'],
]);

// Scenariusz: .ai/qa/zapytanie/zapytanie-005-granice-odpowiedzi-vanyard.md (klucz z niedozwolonymi znakami, #97)
it('srv-11: bez adresu albo poprawnego klucza nic nie wysyła', function (string $key, ?string $value) {
    config(["services.vanyard.{$key}" => $value]);
    Http::fake();
    $inquiry = Inquiry::factory()->create();

    attempt($inquiry)->assertNotReleased();

    Http::assertNothingSent();
    expect($inquiry)->vanyard_status->toBe(InquiryStatus::Failed)->vanyard_message->toStartWith('Brak adresu albo poprawnego klucza');
})->with([['endpoint', ''], ['secret', null], ['secret', 'whsec_'], ['secret', 'whsec_!!!'], ['secret', 'whsec_YWJj!!']]);

it('T-11: na adres bez https:// nic nie wysyła, także w trybie testowym, a obsługa widzi błąd bez adresu', function (string $endpoint, bool $isTest) {
    config(['services.vanyard.endpoint' => $endpoint, 'services.vanyard.test' => $isTest]);
    Http::fake();
    Log::spy();
    $inquiry = Inquiry::factory()->create();

    attempt($inquiry)->assertNotReleased();

    Http::assertNothingSent();
    expect($inquiry)->vanyard_status->toBe(InquiryStatus::Failed)
        ->vanyard_message->toBe('Adres Vanyard w konfiguracji serwera nie zaczyna się od https://, więc zapytanie nie wyszło.');
    Log::shouldHaveReceived('error')->with('Zapytanie nie dotarło do Vanyard.', ['external_ref' => $inquiry->external_ref, 'code' => null])->once();
})->with([
    'http' => ['http://vanyard.example.com/zapytania', false],
    'http w trybie testowym' => ['http://vanyard.example.com/zapytania', true],
    'bez schematu' => ['vanyard.example.com/zapytania', false],
    'ftp' => ['ftp://vanyard.example.com/zapytania', false],
    'https:// dalej w adresie' => ['http://vanyard.example.com/https://zapytania', false],
]);

it('T-11: schemat HTTPS wielkimi literami jest bezpieczny', function () {
    config(['services.vanyard.endpoint' => 'HTTPS://vanyard.example.com/zapytania']);
    Http::fake(['*' => Http::response(['id' => 'enq_1'], 201)]);
    $inquiry = Inquiry::factory()->create();

    attempt($inquiry);

    Http::assertSentCount(1);
    expect($inquiry->vanyard_status)->toBe(InquiryStatus::Sent);
});

it('T-11: przy adresie http i złym kluczu obsługa widzi najpierw brak klucza', function () {
    config(['services.vanyard.endpoint' => 'http://vanyard.example.com/zapytania', 'services.vanyard.secret' => 'whsec_']);
    Http::fake();
    $inquiry = Inquiry::factory()->create();

    attempt($inquiry);

    Http::assertNothingSent();
    expect($inquiry->vanyard_message)->toStartWith('Brak adresu albo poprawnego klucza');
});

it('oznaczenie testu zależy od konfiguracji', function () {
    config(['services.vanyard.test' => false]);
    Http::fake([VANYARD => Http::response(['id' => 'enq_1'], 201)]);
    $inquiry = Inquiry::factory()->create();

    attempt($inquiry);

    expect(sentBody()['test'])->toBeFalse()->and($inquiry->is_test)->toBeFalse();
});

it('dostarczonego zapytania nie wysyła drugi raz', function (InquiryStatus $status) {
    Http::fake();
    attempt(Inquiry::factory()->create(['vanyard_status' => $status]))->assertNotReleased();

    Http::assertNothingSent();
})->with([InquiryStatus::Sent, InquiryStatus::Duplicate]);

it('błąd bazy nie pokazuje danych klienta', function () {
    $inquiry = Inquiry::factory()->create();
    DB::statement('ALTER TABLE inquiries ADD CONSTRAINT awaria CHECK (vanyard_attempts = 0)');

    expect(fn () => attempt($inquiry))->toThrow(function (RuntimeException $exception) use ($inquiry) {
        expect((string) $exception)->toContain("zapytania {$inquiry->id} (23514)")->not->toContain('anna@example.com');
    });
});

it('zadanie przerwane w trakcie zostawia błąd dla obsługi, ale nie zmienia dostarczonego zapytania', function () {
    Log::spy();
    $waiting = Inquiry::factory()->create();
    $sent = Inquiry::factory()->create(['vanyard_status' => InquiryStatus::Sent]);

    (new SendInquiryToVanyard($waiting))->failed();
    (new SendInquiryToVanyard($sent))->failed();

    expect($waiting->refresh()->vanyard_status)->toBe(InquiryStatus::Failed)->and($sent->refresh()->vanyard_status)->toBe(InquiryStatus::Sent);
    Log::shouldHaveReceived('error')->once();
});

it('kolejka wykonuje zadanie, a w jego zapisie nie ma danych klienta', function () {
    Http::fake([VANYARD => Http::response(['id' => 'enq_1'], 201)]);
    $inquiry = Inquiry::factory()->create();
    SendInquiryToVanyard::dispatch($inquiry);

    expect(DB::table('jobs')->value('payload'))->not->toContain('anna@example.com')->not->toContain('Przykładowa');

    $this->artisan('queue:work', ['--once' => true, '--memory' => 1024])->assertSuccessful();

    expect($inquiry->refresh()->vanyard_status)->toBe(InquiryStatus::Sent);
    $this->assertDatabaseCount('jobs', 0);
});
