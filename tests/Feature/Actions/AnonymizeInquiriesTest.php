<?php

declare(strict_types=1);

use App\Actions\ResendInquiry;
use App\Actions\SubmitInquiry;
use App\Data\InquiryData;
use App\Enums\InquirySource;
use App\Enums\InquiryStatus;
use App\Filament\Resources\Inquiries\InquiryResource;
use App\Integrations\Vanyard\VanyardClient;
use App\Integrations\Vanyard\VanyardResult;
use App\Jobs\SendInquiryToVanyard;
use App\Models\Inquiry;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    $this->travelTo('2027-05-04 12:00:00');
});

it('srv-10: po 90 dniach z zapytania znikają dane osobowe, a statystyki zostają', function () {
    $inquiry = Inquiry::factory()->create([
        'camper_name' => 'Elnagh Baron 573', 'camper_class' => 'baron-573', 'phone' => '600 100 200', 'message' => 'Dzwońcie do Anny Przykładowej',
        'landing_page' => '/kampery', 'utm' => ['source' => 'google'], 'vanyard_status' => InquiryStatus::Sent, 'vanyard_id' => 'enq_1',
        'vanyard_payload' => '{"contact":{"name":"Anna Przykładowa"}}', 'vanyard_message' => 'anna@example.com odrzucony',
        'created_at' => now()->subDays(90),
    ]);

    $this->artisan('inquiries:anonymize')->expectsOutputToContain('Usunięto dane osobowe z zapytań: 1.')->assertSuccessful();

    $inquiry->refresh();
    expect(json_encode($inquiry->getAttributes()))->not->toContain('Przyk')->not->toContain('anna')->not->toContain('600 100 200')->not->toContain('Anny')
        ->and($inquiry->only(['name', 'email', 'phone', 'message', 'vanyard_payload', 'vanyard_message']))->each->toBeNull()
        ->and($inquiry->anonymized_at?->toDateTimeString())->toBe('2027-05-04 12:00:00')
        ->and($inquiry)->camper_name->toBe('Elnagh Baron 573')->camper_class->toBe('baron-573')->people->toBe(2)
        ->landing_page->toBe('/kampery')->utm->toBe(['source' => 'google'])->vanyard_status->toBe(InquiryStatus::Sent)->vanyard_id->toBe('enq_1')
        ->and($inquiry->term())->toBe('10.07.2027 – 17.07.2027 · 7 dób');
});

it('srv-10: młodszych zapytań nie rusza, a usuniętych nie usuwa drugi raz', function () {
    $recent = Inquiry::factory()->create(['created_at' => now()->subDays(90)->addSecond()]);
    $anonymized = Inquiry::factory()->anonymized()->create(['created_at' => now()->subYear(), 'anonymized_at' => '2026-08-01 03:00:00']);

    $this->artisan('inquiries:anonymize')->expectsOutputToContain('zapytań: 0.')->assertSuccessful();

    expect($recent->refresh())->name->toBe('Anna Przykładowa')->anonymized_at->toBeNull()
        ->and($anonymized->refresh()->anonymized_at?->toDateTimeString())->toBe('2026-08-01 03:00:00');
});

it('srv-10: polecenie rusza codziennie o trzeciej w nocy', function () {
    Artisan::all();
    $events = collect(app(Schedule::class)->events())->filter(fn ($event): bool => str_contains((string) $event->command, 'inquiries:anonymize'));

    expect($events)->toHaveCount(1)
        ->and($events->first()->expression)->toBe('0 3 * * *')
        ->and($events->first()->timezone)->toBe('Europe/Warsaw');
});

it('zapytania bez danych nie da się wysłać i nie czeka ono na obsługę', function () {
    Queue::fake();
    $inquiry = Inquiry::factory()->anonymized()->create(['vanyard_status' => InquiryStatus::Failed]);
    $this->mock(VanyardClient::class)->shouldNotReceive('send');

    expect($inquiry->needsResend())->toBeFalse()
        ->and(InquiryResource::getNavigationBadge())->toBeNull()
        ->and(app(ResendInquiry::class)->handle($inquiry))->toBeFalse();

    (new SendInquiryToVanyard($inquiry))->handle(app(VanyardClient::class));
    expect($inquiry->refresh()->vanyard_payload)->toBeNull();
});

it('srv-10: odpowiedź Vanyard, która przyszła w trakcie usuwania danych, nie zapisuje ich z powrotem', function () {
    $inquiry = Inquiry::factory()->create(['created_at' => now()->subDays(91)]);
    $this->mock(VanyardClient::class)->shouldReceive('send')->once()->andReturnUsing(function (): VanyardResult {
        $this->artisan('inquiries:anonymize');

        return new VanyardResult(InquiryStatus::Failed, 422, 'contact.email anna@example.com odrzucony');
    });

    (new SendInquiryToVanyard($inquiry))->handle(app(VanyardClient::class));

    expect($inquiry->refresh())->anonymized_at->not->toBeNull()->vanyard_message->toBeNull()->vanyard_payload->toBeNull()
        ->vanyard_status->toBe(InquiryStatus::Failed)->vanyard_code->toBe(422);
});

it('spóźniona wysyłka z formularza nie przywraca usuniętych danych', function () {
    $old = Inquiry::factory()->anonymized()->create();

    $new = app(SubmitInquiry::class)->handle(new InquiryData(
        externalRef: $old->external_ref, source: InquirySource::InquiryPage, camper: null, pickupDate: '2027-07-10', returnDate: '2027-07-17',
        flexibleDays: 0, people: 2, name: 'Anna Przykładowa', email: 'anna@example.com', phone: null, message: null,
    ));

    expect($new->is($old))->toBeFalse()->and($new->name)->toBe('Anna Przykładowa')->and($old->refresh()->name)->toBeNull();
});
