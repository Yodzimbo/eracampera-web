<?php

declare(strict_types=1);

use App\Enums\InquiryRecipient;
use App\Jobs\SendInquiryMail;
use App\Livewire\InquiryForm;
use App\Models\CompanySettings;
use App\Models\Inquiry;
use App\Models\RentalTerms;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Livewire\Livewire;

it('s04-1, s04-6, s03-16: pokazuje formularz od pola „Kamper”, trzy kroki i telefon', function () {
    publishedCamper(['model_name' => 'Baron 573', 'slug' => 'baron-573']);
    CompanySettings::current()->update(['phone' => '600 700 800', 'response_time' => 'w ciągu 24 godzin']);
    RentalTerms::current()->update(['advance_percent' => 30, 'advance_due_days' => 3]);

    $this->get('/zapytanie')->assertOk()->assertSeeInOrder([
        'Zapytaj o wolny termin', 'odpiszemy w ciągu 24 godzin.',
        'Kamper', 'Bez znaczenia', 'Elnagh Baron 573', 'Data odbioru *', 'Data zwrotu *', 'Imię i nazwisko *',
        'Podaj e-mail albo telefon (jedno wystarczy).', 'Wyślij zapytanie',
        'To zapytanie, a nie rezerwacja. Odpowiemy w ciągu 24 godzin', 'Wolisz zadzwonić?', '600 700 800',
        'Co będzie dalej', 'Odpowiedź w ciągu 24 godzin', 'Zadatek 30% w ciągu 3 dni od potwierdzenia', 'Odbiór w Kamieńcu Wrocławskim',
        'Jeśli termin będzie zajęty, zaproponujemy inny albo drugi kamper.',
    ]);
});

it('bez danych w panelu zdania układają się bez nich', function () {
    $this->get('/zapytanie')->assertOk()
        ->assertSeeText('sprawdzimy dostępność i odpiszemy.')
        ->assertSeeText('Odpowiemy z potwierdzeniem')
        ->assertSeeTextInOrder(['Krok 1', 'Odpowiedź', 'Krok 2', 'Zadatek', 'Krok 3'])
        ->assertDontSeeText('Wolisz zadzwonić?')
        ->assertDontSee('tel:', escape: false);
});

it('pokazuje oczyszczoną klauzulę z panelu', function () {
    CompanySettings::current()->update(['inquiry_privacy_notice' => '<p>Administratorem jest <strong>firma</strong>.</p><script>alert(1)</script>']);

    $this->get('/zapytanie')->assertSee('<strong>firma</strong>', escape: false)->assertDontSee('alert(1)', escape: false);
});

it('s05-1, s05-2, s05-5, s05-8: potwierdzenie ma trzy kroki i podsumowanie, bez numeru zgłoszenia', function () {
    $inquiry = Inquiry::factory()->create(['camper_name' => 'Elnagh Baron 573', 'phone' => '600 100 200', 'people' => 4, 'flexible_days' => 1]);
    CompanySettings::current()->update(['response_time' => 'w ciągu 24 godzin']);

    $response = $this->withSession([InquiryForm::SENT_INQUIRY => $inquiry->id])->get(sentInquiryUrl($inquiry))->assertOk()
        ->assertSeeTextInOrder([
            'Dziękujemy, zapytanie dotarło.', 'Co dalej', 'Odpowiedź w ciągu 24 godzin', 'Zadatek', 'Odbiór w Kamieńcu Wrocławskim',
            'Jeśli termin będzie zajęty, zaproponujemy inny albo drugi kamper.',
            'Twoje zapytanie', 'Elnagh Baron 573', '10.07.2027 – 17.07.2027 · 7 dób · termin elastyczny ±1 dzień', '4',
            'Anna Przykładowa', 'anna@example.com', '600 100 200',
        ])
        ->assertDontSee($inquiry->external_ref)
        ->assertSee('<meta name="robots" content="noindex">', escape: false);

    expect($response->headers->get('Cache-Control'))->toContain('no-store');
});

it('s05-4: zdanie o mailu jest tylko wtedy, gdy klient podał e-mail', function () {
    $sentence = 'Podsumowanie zapytania i te kroki powinny przyjść też na adres';
    $fallback = 'Jeśli mail nie dotrze, nic straconego: zapytanie mamy i odpiszemy.';
    $withEmail = Inquiry::factory()->create();
    $withoutEmail = Inquiry::factory()->create(['email' => null, 'phone' => '600 100 200']);

    $this->withSession([InquiryForm::SENT_INQUIRY => $withEmail->id])->get(sentInquiryUrl($withEmail))->assertSeeText("{$sentence} anna@example.com. {$fallback}");
    $this->withSession([InquiryForm::SENT_INQUIRY => $withoutEmail->id])->get(sentInquiryUrl($withoutEmail))->assertOk()
        ->assertDontSeeText($sentence)->assertDontSeeText($fallback);
});

it('s05-4, #101: ponad limit potwierdzeń strona ma ten sam akapit o mailu, a do klienta nic nie wychodzi', function () {
    $inquiries = Inquiry::factory()->count(SendInquiryMail::CONFIRMATIONS_PER_HOUR + 1)->create(['email' => 'anna@example.com']);
    $mailParagraph = fn (Inquiry $inquiry): string => Str::of(
        $this->withSession([InquiryForm::SENT_INQUIRY => $inquiry->id])->get(sentInquiryUrl($inquiry))->assertOk()->getContent()
    )->match('/<p[^>]*>\s*Podsumowanie zapytania.*?<\/p>/s')->toString();
    $confirm = fn (Inquiry $inquiry) => (new SendInquiryMail($inquiry, InquiryRecipient::Customer))->handle();

    $first = $mailParagraph($inquiries->first());
    $inquiries->take(SendInquiryMail::CONFIRMATIONS_PER_HOUR)->each($confirm);
    $overLimit = $mailParagraph($inquiries->last());
    $confirm($inquiries->last());

    $transport = Mail::mailer()->getSymfonyTransport();
    assert($transport instanceof ArrayTransport);
    expect($overLimit)->toBe($first)->toContain('Jeśli mail nie dotrze, nic straconego: zapytanie mamy i odpiszemy.')
        ->and($transport->messages())->toHaveCount(SendInquiryMail::CONFIRMATIONS_PER_HOUR);
});

it('s05-6: potwierdzenie bez wysłanego zapytania prowadzi do formularza', function () {
    Inquiry::factory()->create();

    $this->get('/zapytanie/wyslano')->assertRedirect('/zapytanie');
    $this->withSession([InquiryForm::SENT_INQUIRY => 0])->get('/zapytanie/wyslano')->assertRedirect('/zapytanie');
});

it('#89: zamyka zapytanie z sesji, a nie to z adresu, gdy wskazują różne zapytania', function () {
    $sent = Inquiry::factory()->create(['name' => 'Anna Przykładowa']);
    $other = Inquiry::factory()->create(['name' => 'Jan Przykładowy']);

    $this->withSession([InquiryForm::SENT_INQUIRY => $sent->id])->get(sentInquiryUrl($other))
        ->assertOk()->assertSeeText('Anna Przykładowa')->assertDontSeeText('Jan Przykładowy');

    expect($sent->refresh()->confirmed_at)->not->toBeNull()
        ->and($other->refresh()->confirmed_at)->toBeNull();
});

it('bez sesji podpisany adres dziękuje, ale nie pokazuje danych klienta', function () {
    $inquiry = Inquiry::factory()->create();
    $url = URL::temporarySignedRoute('inquiries.sent', now()->addMinutes(10), ['zgloszenie' => Crypt::encryptString($inquiry->external_ref)], absolute: false);

    $this->get($url)->assertOk()->assertSeeText('Dziękujemy, zapytanie dotarło.')->assertDontSeeText('Twoje zapytanie')->assertDontSeeText('Anna');
    expect($inquiry->refresh()->confirmed_at)->not->toBeNull();
    $this->get($url.'x')->assertRedirect('/zapytanie');
    $this->travel(11)->minutes();
    $this->get($url)->assertRedirect('/zapytanie');
});

it('s05-5, s05-6, #89: dane klienta na potwierdzeniu widzi tylko sesja, która wysłała zapytanie, i tylko przez 10 minut', function () {
    $this->travelTo('2027-02-03 12:00:00');
    $url = Livewire::test(InquiryForm::class)->set([
        'fields.pickup_date' => '2027-07-10', 'fields.return_date' => '2027-07-17', 'fields.name' => 'Anna Przykładowa',
        'fields.email' => 'anna@example.com', 'fields.consent' => true,
    ])->call('submit')->assertReturned(true)->effects['redirect'];
    $sessionA = session()->all();

    // Sesja A zaraz po wysłaniu widzi swoje dane, także po odświeżeniu.
    $this->get($url)->assertOk()->assertSeeText('Twoje zapytanie')->assertSeeText('Anna Przykładowa');
    $this->travel(1)->minute();
    $this->get($url)->assertOk()->assertSeeText('Anna Przykładowa')->assertSeeText('anna@example.com');
    $inquiry = Inquiry::query()->sole();
    expect($inquiry->confirmed_at->toDateTimeString())->toBe('2027-02-03 12:00:00');

    // Inna sesja z tym samym adresem dostaje samo podziękowanie.
    $this->flushSession();
    $this->get($url)->assertOk()->assertSeeText('Dziękujemy, zapytanie dotarło.')
        ->assertDontSeeText('Twoje zapytanie')->assertDontSeeText('Anna')->assertDontSeeText('anna@example.com');

    // Ta sama sesja po 10 minutach nie widzi danych ani pod adresem z historii, ani bez podpisu.
    $this->withSession($sessionA);
    $this->travel(10)->minutes();
    $this->get($url)->assertDontSeeText('Anna Przykładowa')->assertRedirect('/zapytanie');
    $this->get('/zapytanie/wyslano')->assertDontSeeText('Anna Przykładowa')->assertRedirect('/zapytanie');

    expect(Inquiry::query()->sole()->getAttributes())->toBe($inquiry->getAttributes());
});

it('s00-8: strona zapytania ma jeden H1, własny tytuł i opis, a wyszukiwarka może ją pokazać', function () {
    $html = (string) $this->get('/zapytanie')->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)
        ->and($html)->toContain('<title>Zapytaj o wolny termin – ', '<meta name="description" content="Wyślij zapytanie')
        ->not->toContain('noindex');
});

it('s00-3: przyciski do zapytania są w nagłówku, stopce, na liście, karcie i w cenniku', function () {
    publishedCamper(['slug' => 'baron-573']);

    expect(linksIn((string) $this->get('/')->getContent(), 'header'))->toContain(['Sprawdź wolny termin', url('/zapytanie')])
        ->and(linksIn((string) $this->get('/')->getContent(), 'footer'))->toContain(['Sprawdź wolny termin', url('/zapytanie')])
        ->and(linksIn((string) $this->get('/kampery')->getContent(), 'main'))->toContain(['Sprawdź termin', url('/zapytanie?kamper=baron-573')])
        ->and(linksIn((string) $this->get('/kampery/baron-573')->getContent(), 'main'))->toContain(['Zapytaj o ten kamper', '#zapytanie'])
        ->and(linksIn((string) $this->get('/cennik')->getContent(), '#warunki'))->toContain(['Sprawdź wolny termin', url('/zapytanie')]);
});

it('strona bez formularza nie ładuje Livewire', function () {
    Livewire::flushState();

    $this->get('/cennik')->assertDontSee('livewire', escape: false);
    $this->get('/zapytanie')->assertSee('livewire', escape: false);
});
