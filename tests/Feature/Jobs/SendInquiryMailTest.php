<?php

declare(strict_types=1);

use App\Actions\SubmitInquiry;
use App\Data\InquiryData;
use App\Enums\InquiryRecipient;
use App\Enums\InquirySource;
use App\Jobs\SendInquiryMail;
use App\Mail\InquiryConfirmation;
use App\Mail\InquiryCopy;
use App\Models\CompanySettings;
use App\Models\Inquiry;
use App\Models\RentalTerms;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Email;

beforeEach(function () {
    $this->travelTo('2027-02-03 12:00:00');
    CompanySettings::current()->update(['email' => 'firma@example.com', 'phone' => '600 700 800', 'response_time' => 'w ciągu 24 godzin']);
    RentalTerms::current()->update(['advance_percent' => 30, 'advance_due_days' => 3]);
});

/** @param array<string, mixed> $changes */
function inquiryData(array $changes = []): InquiryData
{
    return new InquiryData(...[
        'externalRef' => '7c9e6679-7425-40de-944b-e07fc1f90ae7', 'source' => InquirySource::InquiryPage, 'camper' => null,
        'pickupDate' => '2027-07-10', 'returnDate' => '2027-07-17', 'flexibleDays' => 0, 'people' => 2,
        'name' => 'Anna Przykładowa', 'email' => 'anna@example.com', 'phone' => null, 'message' => null, ...$changes,
    ]);
}

/** Limit pamięci dotyczy całego procesu testów, a ten z pomiarem pokrycia przekracza domyślne 128 MB. */
function workQueue(): void
{
    test()->artisan('queue:work', ['--stop-when-empty' => true, '--sleep' => 0, '--memory' => 1024])->assertSuccessful();
}

/** @return list<Email> maile, które naprawdę przeszły przez wysyłkę */
function sentEmails(): array
{
    $transport = Mail::mailer()->getSymfonyTransport();
    assert($transport instanceof ArrayTransport);

    return $transport->messages()->map(fn ($message): Email => $message->getOriginalMessage())->values()->all();
}

it('srv-5: firma dostaje kopię z wszystkimi danymi, numerem i kampanią, także gdy Vanyard nie działa', function () {
    app(SubmitInquiry::class)->handle(inquiryData([
        'camper' => publishedCamper(['model_name' => 'Baron 573']), 'flexibleDays' => 3, 'people' => 4, 'phone' => '600 100 200',
        'name' => "Anna O'Przykładowa", 'message' => "Góry & morze?\n<b>Pies</b> też jedzie.", 'landingPage' => '/kampery',
        'utm' => ['source' => 'google', 'medium' => 'cpc', 'campaign' => 'lato-2027'],
    ]));
    workQueue();

    $copy = sentEmails()[0];
    $inquiry = Inquiry::query()->sole();

    expect($inquiry->vanyard_status->isDelivered())->toBeFalse()
        ->and($copy->getTo()[0]->getAddress())->toBe('firma@example.com')
        ->and($copy->getReplyTo()[0]->getAddress())->toBe('anna@example.com')
        ->and($copy->getSubject())->toBe('Nowe zapytanie: Elnagh Baron 573, 10.07.2027 – 17.07.2027 · 7 dób · termin elastyczny ±3 dni')
        ->and($copy->getHtmlBody())->toBeNull()
        ->and($copy->getTextBody())->toContain(
            'Osoby: 4', "Imię i nazwisko: Anna O'Przykładowa", 'E-mail: anna@example.com', 'Telefon: 600 100 200',
            "Góry & morze?\n<b>Pies</b> też jedzie.", 'Numer zgłoszenia: 7c9e6679-7425-40de-944b-e07fc1f90ae7',
            'Formularz: Strona zapytania', 'Pierwsza strona: /kampery', 'google / cpc / lato-2027', "/admin/inquiries/{$inquiry->id}",
        )->not->toContain('poprawił');
});

it('s05-4: klient dostaje podsumowanie i trzy kroki, w HTML i zwykłym tekstem', function () {
    app(SubmitInquiry::class)->handle(inquiryData(['camper' => publishedCamper(['model_name' => 'Baron & 573']), 'phone' => '600 100 200']));
    workQueue();

    [, $mail] = sentEmails();

    expect($mail->getTo()[0]->getAddress())->toBe('anna@example.com')
        ->and($mail->getReplyTo()[0]->getAddress())->toBe('firma@example.com')
        ->and($mail->getSubject())->toBe('Twoje zapytanie o kampera: 10.07.2027 – 17.07.2027 · 7 dób');

    $parts = [
        'Dziękujemy, zapytanie dotarło.', 'Elnagh Baron & 573', '10.07.2027 – 17.07.2027 · 7 dób', 'anna@example.com, 600 100 200',
        'Odpowiedź w ciągu 24 godzin', 'Zadatek 30% w ciągu 3 dni od potwierdzenia', 'Odbiór w Kamieńcu Wrocławskim',
        'Jeśli termin będzie zajęty', 'To zapytanie, a nie rezerwacja.', '600 700 800',
    ];
    expect($mail->getTextBody())->toContain(...$parts)
        ->and(html_entity_decode((string) $mail->getHtmlBody()))->toContain(...$parts);
});

it('w mailu do klienta nie ma tekstu, którym ktoś mógłby rozsyłać reklamy na cudze adresy', function () {
    app(SubmitInquiry::class)->handle(inquiryData(['name' => 'Wygrana na reklama.example', 'message' => 'Kliknij reklama.example']));
    workQueue();

    [$copy, $mail] = sentEmails();

    expect($copy->getTextBody())->toContain('Wygrana na reklama.example', 'Kliknij reklama.example')
        ->and($mail->getHtmlBody().$mail->getTextBody().$mail->getSubject())->not->toContain('reklama.example');
});

it('s05-4: bez e-maila klienta wychodzi tylko kopia do firmy', function () {
    app(SubmitInquiry::class)->handle(inquiryData(['email' => null, 'phone' => '600 100 200']));
    workQueue();

    $emails = sentEmails();
    expect($emails)->toHaveCount(1)
        ->and($emails[0]->getTo()[0]->getAddress())->toBe('firma@example.com')
        ->and($emails[0]->getReplyTo())->toBe([])
        ->and($emails[0]->getTextBody())->toContain('E-mail: brak', "Wiadomość:\nbrak", 'Kampania (UTM): brak');
    $this->assertDatabaseCount('failed_jobs', 0);
});

it('nietypowy adres klienta nie zatrzymuje kopii do firmy', function (string $email) {
    $mail = new InquiryCopy(Inquiry::factory()->create(['email' => $email]));

    expect($mail->envelope()->replyTo)->toBe([]);
    $mail->assertSeeInText($email);
})->with(['żaneta@example.com', 'anna@ż_a.example.com']);

it('bez telefonu i e-maila firmy mail do klienta obywa się bez nich', function () {
    $company = CompanySettings::current();
    $company->update(['phone' => null, 'email' => null]);
    $mail = new InquiryConfirmation(Inquiry::factory()->create(), $company);

    expect($mail->envelope()->replyTo)->toBe([]);
    $mail->assertDontSeeInHtml('Wolisz zadzwonić?')->assertDontSeeInText('Wolisz zadzwonić?');
});

it('te same dane wysłane drugi raz nie wysyłają maili ponownie', function () {
    app(SubmitInquiry::class)->handle(inquiryData());
    app(SubmitInquiry::class)->handle(inquiryData());
    workQueue();
    app(SubmitInquiry::class)->handle(inquiryData());
    workQueue();

    expect(sentEmails())->toHaveCount(2)->and(Inquiry::query()->count())->toBe(1);
});

it('poprawka przed wysłaniem maili idzie od razu w nich, razem z dopisanym e-mailem', function () {
    app(SubmitInquiry::class)->handle(inquiryData(['email' => null, 'phone' => '600 100 200']));
    app(SubmitInquiry::class)->handle(inquiryData(['email' => 'nowa@example.com']));
    workQueue();

    $emails = sentEmails();
    expect($emails)->toHaveCount(2)
        ->and($emails[0]->getTextBody())->toContain('nowa@example.com')
        ->and($emails[1]->getTo()[0]->getAddress())->toBe('nowa@example.com');
});

it('poprawka po wysłaniu pierwszego maila to nowe zapytanie z własnymi mailami', function () {
    $first = app(SubmitInquiry::class)->handle(inquiryData());
    // Vanyard jeszcze nie ruszył, więc zamyka je sam mail.
    (new SendInquiryMail($first, InquiryRecipient::Company))->handle();
    $startedAt = $first->refresh()->mails_started_at;
    $this->travel(1)->minutes();
    (new SendInquiryMail($first, InquiryRecipient::Customer))->handle();

    $second = app(SubmitInquiry::class)->handle(inquiryData(['email' => 'poprawiona@example.com']));

    expect($first->refresh())->email->toBe('anna@example.com')->vanyard_payload->toBeNull()
        ->and($first->mails_started_at)->toEqual($startedAt)
        ->and($second->corrected_ref)->toBe($first->external_ref);

    (new SendInquiryMail($second, InquiryRecipient::Company))->handle();
    (new SendInquiryMail($second, InquiryRecipient::Customer))->handle();
    [, , $copy, $mail] = sentEmails();

    expect($copy->getSubject())->toStartWith('Poprawione zapytanie: ')
        ->and($copy->getTextBody())->toContain("To zastępuje numer {$first->external_ref}.")
        ->and($mail->getTo()[0]->getAddress())->toBe('poprawiona@example.com')
        ->and($mail->getTextBody())->toContain('To podsumowanie zastępuje poprzednie.')
        ->and($mail->getHtmlBody())->toContain('To podsumowanie zastępuje poprzednie.');
});

it('błąd poczty ponawia mail, a w logu i w kolejce nie ma danych klienta', function () {
    Log::spy();
    $inquiry = Inquiry::factory()->create();
    Mail::shouldReceive('to')->times(7)->andThrow(new TransportException('550 <anna@example.com> Anna Przykładowa', 550));
    SendInquiryMail::dispatch($inquiry, InquiryRecipient::Customer);

    foreach ([0, 60, 300, 1_800, 7_200, 21_600, 43_200] as $delay) {
        $this->travel($delay - 1)->seconds();
        $delay === 0 || workQueue();
        $this->assertDatabaseCount('failed_jobs', 0);
        $this->travel(1)->seconds();
        workQueue();
    }

    $this->assertDatabaseCount('jobs', 0);
    $failed = DB::table('failed_jobs')->sole();
    expect($failed->exception)->toContain("maila o zapytaniu {$inquiry->id}", 'TransportException', '550')->not->toContain('anna@example.com')
        ->and($failed->payload)->not->toContain('anna@example.com');
    Log::shouldHaveReceived('error')->with('Mail o zapytaniu nie wyszedł.', ['external_ref' => $inquiry->external_ref, 'recipient' => 'customer'])->once();
});

it('T-09: serwer poczty odrzuca adres klienta, a adresu nie ma ani w pliku logu, ani w failed_jobs', function () {
    $log = storage_path('logs/t09-'.Str::uuid().'.log');
    config(['logging.default' => 't09', 'logging.channels.t09' => ['driver' => 'single', 'path' => $log]]);
    Mail::extend('odrzuca', fn (): AbstractTransport => new class extends AbstractTransport
    {
        protected function doSend(SentMessage $message): void
        {
            throw new TransportException('550 5.1.1 <anna@example.com>: Anna Przykładowa, mailbox unavailable', 550);
        }

        public function __toString(): string
        {
            return 'odrzuca://';
        }
    });
    config(['mail.default' => 'odrzuca', 'mail.mailers.odrzuca' => ['transport' => 'odrzuca']]);
    $inquiry = Inquiry::factory()->create();
    SendInquiryMail::dispatch($inquiry, InquiryRecipient::Customer);

    try {
        foreach ([0, 60, 300, 1_800, 7_200, 21_600, 43_200] as $delay) {
            $this->travel($delay)->seconds();
            workQueue();
        }

        $written = (string) file_get_contents($log);
    } finally {
        @unlink($log);
    }

    $failed = DB::table('failed_jobs')->sole();
    expect($failed->exception)->toContain("maila o zapytaniu {$inquiry->id}", 'TransportException', '550')->not->toContain('anna@example.com')->not->toContain('Przykładowa')
        ->and($written)->toContain("maila o zapytaniu {$inquiry->id}", 'Mail o zapytaniu nie wyszedł.')->not->toContain('anna@example.com')->not->toContain('Przykładowa');
});

it('bez adresu firmy w panelu kopia kończy się błędem w logu, a klient dostaje swój mail', function () {
    Log::spy();
    CompanySettings::current()->update(['email' => null]);
    $inquiry = app(SubmitInquiry::class)->handle(inquiryData());
    workQueue();

    $emails = sentEmails();
    expect($emails)->toHaveCount(1)->and($emails[0]->getTo()[0]->getAddress())->toBe('anna@example.com')
        ->and(DB::table('failed_jobs')->sole()->exception)->toContain('nie ma adresu e-mail');
    Log::shouldHaveReceived('error')->with('Mail o zapytaniu nie wyszedł.', ['external_ref' => $inquiry->external_ref, 'recipient' => 'company'])->once();
});

it('spóźniony mail o poprawionym już zapytaniu nie idzie do klienta, a firma widzi, że jest nieaktualne', function () {
    $old = Inquiry::factory()->create(['mails_started_at' => now()]);
    $correction = Inquiry::factory()->create(['corrected_ref' => $old->external_ref]);

    (new SendInquiryMail($old, InquiryRecipient::Customer))->handle();
    (new SendInquiryMail($old, InquiryRecipient::Company))->handle();

    $emails = sentEmails();
    expect($emails)->toHaveCount(1)
        ->and($emails[0]->getTo()[0]->getAddress())->toBe('firma@example.com')
        ->and($emails[0]->getSubject())->toStartWith('Nieaktualne zapytanie: ')
        ->and($emails[0]->getTextBody())->toContain("nowe mają numer {$correction->external_ref}.");
});

it('wolny serwer poczty ma czas odpowiedzieć, a kolejka nie oddaje trwającego zadania drugi raz', function () {
    $job = new SendInquiryMail(new Inquiry, InquiryRecipient::Company);

    // Serwer, który zamilkł, kosztuje dwa limity. Przerwanie zadania też może się spóźnić o jeden.
    $smtp = config('mail.mailers.smtp.timeout');
    expect($smtp)->toBeGreaterThanOrEqual(60)
        ->and($job->timeout)->toBeGreaterThan(2 * $smtp)
        ->and(config('queue.connections.database.retry_after'))->toBeGreaterThan($job->timeout + $smtp);
});

it('bez MAIL_MAILER strona nie zapisuje maili z danymi klientów do logu', function () {
    $mailer = $_ENV['MAIL_MAILER'];
    unset($_ENV['MAIL_MAILER'], $_SERVER['MAIL_MAILER']);
    putenv('MAIL_MAILER');

    try {
        expect((require config_path('mail.php'))['default'])->toBe('smtp');
    } finally {
        $_ENV['MAIL_MAILER'] = $_SERVER['MAIL_MAILER'] = $mailer;
        putenv("MAIL_MAILER={$mailer}");
    }
});

it('po usunięciu danych klienta żaden mail nie wychodzi', function () {
    $inquiry = Inquiry::factory()->anonymized()->create();

    foreach (InquiryRecipient::cases() as $recipient) {
        (new SendInquiryMail($inquiry, $recipient))->handle();
    }

    expect(sentEmails())->toBe([])->and($inquiry->refresh()->mails_started_at)->toBeNull();
});

it('T-06: ponad 3 potwierdzenia na godzinę na ten sam adres zapytanie idzie do obsługi, ale bez maila do klienta', function () {
    Log::spy();
    $emails = ['anna@example.com', 'Anna@Example.com', 'ANNA@EXAMPLE.COM', 'anna@EXAMPLE.com'];

    foreach ($emails as $index => $email) {
        app(SubmitInquiry::class)->handle(inquiryData(['externalRef' => "7c9e6679-7425-40de-944b-e07fc1f90ae{$index}", 'email' => $email]));
    }
    workQueue();

    $recipients = collect(sentEmails())->map(fn (Email $mail): string => $mail->getTo()[0]->getAddress());
    $skipped = Inquiry::query()->where('external_ref', '7c9e6679-7425-40de-944b-e07fc1f90ae3')->sole();

    expect(Inquiry::query()->count())->toBe(4)
        ->and($recipients->filter(fn (string $address): bool => $address === 'firma@example.com'))->toHaveCount(4)
        ->and($recipients->reject(fn (string $address): bool => $address === 'firma@example.com')->values()->all())->toBe(array_slice($emails, 0, 3))
        ->and($skipped->mails_started_at)->not->toBeNull();
    $this->assertDatabaseCount('failed_jobs', 0);
    Log::shouldHaveReceived('info')->with('Potwierdzenie zapytania pominięte: limit na adres e-mail.', ['external_ref' => $skipped->external_ref])->once();
});

it('T-06: limit potwierdzeń dotyczy jednego adresu i mija po godzinie', function () {
    $inquiries = Inquiry::factory()->count(SendInquiryMail::CONFIRMATIONS_PER_HOUR + 1)->create(['email' => 'anna@example.com']);
    $other = Inquiry::factory()->create(['email' => 'jan@example.com']);
    $confirm = fn (Inquiry $inquiry) => (new SendInquiryMail($inquiry, InquiryRecipient::Customer))->handle();

    $inquiries->each($confirm);
    $confirm($other);
    $this->travel(59)->minutes();
    $confirm($inquiries->last());
    $this->travel(1)->minutes();
    $confirm($inquiries->last());

    expect(collect(sentEmails())->map(fn (Email $mail): string => $mail->getTo()[0]->getAddress())->all())
        ->toBe(['anna@example.com', 'anna@example.com', 'anna@example.com', 'jan@example.com', 'anna@example.com']);
});

it('T-06: nieudana wysyłka potwierdzenia nie zużywa limitu przed ponowieniem', function () {
    $manager = app('mail.manager');
    $inquiry = Inquiry::factory()->create(['email' => 'anna@example.com']);
    Mail::shouldReceive('to')->times(SendInquiryMail::CONFIRMATIONS_PER_HOUR)->andThrow(new TransportException('421 Try again later', 421));

    foreach (range(1, SendInquiryMail::CONFIRMATIONS_PER_HOUR) as $attempt) {
        expect(fn () => (new SendInquiryMail($inquiry, InquiryRecipient::Customer))->handle())->toThrow(RuntimeException::class);
    }
    Mail::swap($manager);
    (new SendInquiryMail($inquiry, InquiryRecipient::Customer))->handle();

    expect(sentEmails())->toHaveCount(1);
});
