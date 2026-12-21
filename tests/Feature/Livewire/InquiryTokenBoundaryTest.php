<?php

declare(strict_types=1);

use App\Jobs\SendInquiryMail;
use App\Jobs\SendInquiryToVanyard;
use App\Livewire\InquiryForm;
use App\Models\Inquiry;
use Illuminate\Support\Facades\Queue;
use Livewire\Features\SupportTesting\Testable;

use function Pest\Livewire\livewire;

/*
 * Granica pozioma przy zapisie (faza 16, Z3): numer zgłoszenia klienta A w innej sesji. Do otwarcia potwierdzenia
 * ponowna wysyłka z tym numerem celowo poprawia zapytanie (s05-6, InquiryFormTest). Po potwierdzeniu zapytanie A
 * jest zamknięte: ta sama wartość w sesji B daje nowe zapytanie, a A zostaje bez zmian.
 */

beforeEach(function () {
    $this->travelTo('2027-02-03 12:00:00');
    Queue::fake();
});

/** @param array<string, string|bool> $fields */
function inquiryFormWith(array $fields): Testable
{
    $fields = ['pickup_date' => '2027-07-10', 'return_date' => '2027-07-17', 'consent' => true, ...$fields];

    return livewire(InquiryForm::class)->set(collect($fields)->mapWithKeys(fn (mixed $value, string $field): array => ["fields.{$field}" => $value])->all());
}

const CUSTOMER_A = ['name' => 'Klient Pierwszy', 'email' => 'klient-a@example.com', 'phone' => '600 111 222'];

const CUSTOMER_B = ['name' => 'Klient Drugi', 'email' => 'klient-b@example.com', 'phone' => '700 333 444'];

it('Z3: numer zgłoszenia A w sesji B po potwierdzeniu tworzy nowe zapytanie, a A ponawia własnym numerem przed potwierdzeniem', function (string $source) {
    // Kontrola: klient A po odświeżeniu strony (nowy formularz) poprawia telefon swoim numerem i dalej ma jedno zapytanie.
    $tokenA = inquiryFormWith([...CUSTOMER_A, 'phone' => '600 000 000'])->call('submit')->assertReturned(true)->get('token');
    $formA = inquiryFormWith(CUSTOMER_A)->call('submit', $tokenA)->assertReturned(true);

    $inquiryA = Inquiry::query()->sole();
    expect($inquiryA->phone)->toBe(CUSTOMER_A['phone']);
    Queue::assertPushed(SendInquiryToVanyard::class, 1);

    $redirectA = $formA->effects['redirect'];
    $this->get($redirectA)->assertOk();
    $before = $inquiryA->refresh()->getAttributes();
    expect($inquiryA->confirmed_at)->not->toBeNull();

    // Sesja B: inna przeglądarka z wartością z formularza A albo z adresu jego potwierdzenia.
    parse_str((string) parse_url($redirectA, PHP_URL_QUERY), $query);
    $stolen = $source === 'formularz' ? $tokenA : (string) $query['zgloszenie'];
    $this->flushSession();

    $formB = inquiryFormWith(CUSTOMER_B)->call('submit', $stolen)->assertReturned(true);

    $inquiryB = Inquiry::query()->latest('id')->firstOrFail();
    expect(Inquiry::query()->count())->toBe(2)
        ->and($inquiryA->refresh()->getAttributes())->toBe($before)
        ->and($inquiryB)->name->toBe(CUSTOMER_B['name'])->corrected_ref->toBeNull()
        ->and($inquiryB->external_ref)->not->toBe($inquiryA->external_ref);

    // Wysyłka i maile z próby B dotyczą tylko zapytania B.
    Queue::assertPushed(SendInquiryToVanyard::class, 2);
    Queue::assertPushed(SendInquiryToVanyard::class, fn (SendInquiryToVanyard $job): bool => $job->inquiry->is($inquiryB));
    Queue::assertPushed(SendInquiryMail::class, fn (SendInquiryMail $job): bool => $job->inquiry->is($inquiryA), 2);

    // Odczyt: potwierdzenie w sesji B nie pokazuje danych A.
    $this->get($formB->effects['redirect'])->assertOk()->assertDontSee([CUSTOMER_A['name'], CUSTOMER_A['email'], CUSTOMER_A['phone']]);
})->with(['formularz', 'adres potwierdzenia']);
