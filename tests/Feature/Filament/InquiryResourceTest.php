<?php

declare(strict_types=1);

use App\Actions\ResendInquiry;
use App\Enums\InquiryStatus;
use App\Filament\Resources\Inquiries\InquiryResource;
use App\Filament\Resources\Inquiries\Pages\ListInquiries;
use App\Filament\Resources\Inquiries\Pages\ViewInquiry;
use App\Jobs\SendInquiryToVanyard;
use App\Models\Inquiry;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

it('nie wpuszcza nikogo spoza obsługi', function () {
    $inquiry = Inquiry::factory()->create(['vanyard_status' => InquiryStatus::Failed]);

    foreach (['/admin/inquiries', "/admin/inquiries/{$inquiry->id}"] as $url) {
        $this->get($url)->assertRedirect('/admin/login');
    }

    actingAs($user = User::factory()->create());
    foreach (['/admin/inquiries', "/admin/inquiries/{$inquiry->id}"] as $url) {
        $this->get($url)->assertForbidden();
    }
    foreach (['viewAny', 'create', 'deleteAny', 'reorder'] as $ability) {
        expect($user->can($ability, Inquiry::class))->toBeFalse();
    }
    foreach (['view', 'update', 'delete', 'resend'] as $ability) {
        expect($user->can($ability, $inquiry))->toBeFalse();
    }
});

it('obsługa nie tworzy, nie zmienia i nie usuwa zapytań', function () {
    $inquiry = Inquiry::factory()->create();
    $staff = User::factory()->staff()->create();

    expect($staff->can('viewAny', Inquiry::class))->toBeTrue()->and($staff->can('view', $inquiry))->toBeTrue();
    foreach (['create', 'deleteAny', 'reorder'] as $ability) {
        expect($staff->can($ability, Inquiry::class))->toBeFalse();
    }
    foreach (['update', 'delete'] as $ability) {
        expect($staff->can($ability, $inquiry))->toBeFalse();
    }
});

it('obsługa widzi najnowsze zapytanie na górze i wszystkie jego dane', function () {
    actingAs(User::factory()->staff()->create());
    $older = Inquiry::factory()->create();
    $inquiry = Inquiry::factory()->create([
        'camper_name' => 'Elnagh Baron 573', 'message' => "<b>Góry</b>\nczy morze?", 'utm' => ['source' => 'google', 'medium' => 'cpc'],
        'landing_page' => '/kampery', 'created_at' => '2027-02-03 23:30:00',
    ]);

    livewire(ListInquiries::class)->assertCanSeeTableRecords([$inquiry, $older], inOrder: true)
        ->assertSee('Bez znaczenia')->assertSee('04.02.2027 00:30');

    $this->get("/admin/inquiries/{$inquiry->id}")->assertOk()->assertSeeInOrder([
        'Elnagh Baron 573', '10.07.2027 – 17.07.2027 · 7 dób', '<b>Góry</b>', 'Anna Przykładowa', 'anna@example.com', 'brak',
        '04.02.2027 00:30', 'Strona zapytania', '/kampery', 'google / cpc', $inquiry->external_ref,
    ]);
});

it('obsługa widzi stan wysyłki, powód błędu i dokładną treść', function () {
    actingAs(User::factory()->staff()->create());
    $inquiry = Inquiry::factory()->create([
        'vanyard_status' => InquiryStatus::Failed, 'vanyard_attempts' => 7, 'vanyard_attempted_at' => '2027-02-03 12:00:00', 'vanyard_code' => 401,
        'vanyard_message' => 'integration_unauthorized', 'vanyard_payload' => '{"party_size":2}', 'is_test' => true,
        'corrected_ref' => '7c9e6679-7425-40de-944b-e07fc1f90ae7',
    ]);

    $this->get("/admin/inquiries/{$inquiry->id}")->assertOk()->assertSeeInOrder([
        '7c9e6679-7425-40de-944b-e07fc1f90ae7', 'Błąd do sprawdzenia', 'Test', '7', '03.02.2027 13:00', '401', 'integration_unauthorized', '{"party_size":2}',
    ]);
    $this->get('/admin/inquiries/'.Inquiry::factory()->create()->id)->assertOk()->assertSee('Oczekuje')->assertDontSee(['Poprawia zapytanie', 'Prawdziwe']);
});

it('lista ma filtr po stanie wysyłki, a menu liczbę błędów', function () {
    actingAs(User::factory()->staff()->create());
    $inquiries = array_map(fn (InquiryStatus $status): Inquiry => Inquiry::factory()->create(['vanyard_status' => $status]), InquiryStatus::cases());
    $failed = array_pop($inquiries);

    livewire(ListInquiries::class)
        ->assertSeeInOrder(['Błąd do sprawdzenia', 'Ponawianie', 'Duplikat', 'Wysłane', 'Oczekuje'])
        ->filterTable('vanyard_status', InquiryStatus::Failed->value)
        ->assertCanSeeTableRecords([$failed])->assertCanNotSeeTableRecords($inquiries);

    expect(InquiryResource::getNavigationBadge())->toBe('1');
    $failed->update(['vanyard_status' => InquiryStatus::Sent]);
    expect(InquiryResource::getNavigationBadge())->toBeNull();
});

it('srv-4: „Wyślij ponownie” działa tylko po błędzie i dodaje jedną wysyłkę', function (string $page) {
    Queue::fake();
    actingAs(User::factory()->staff()->create());
    $inquiry = Inquiry::factory()->create(['vanyard_status' => InquiryStatus::Failed]);

    $component = $page === ListInquiries::class ? livewire($page) : livewire($page, ['record' => $inquiry->id]);
    $action = $page === ListInquiries::class ? TestAction::make('resend')->table($inquiry) : 'resend';

    $component->assertActionVisible($action)->callAction($action)->assertNotified()->assertActionHidden($action);

    expect($inquiry->refresh()->vanyard_status)->toBe(InquiryStatus::Pending)
        ->and(app(ResendInquiry::class)->handle($inquiry))->toBeFalse();
    Queue::assertPushed(SendInquiryToVanyard::class, 1);
})->with([ListInquiries::class, ViewInquiry::class]);

it('wysyłkę, która utknęła na ponad dwie doby, widać w menu i można ją ponowić', function (InquiryStatus $status, bool $stuck) {
    Queue::fake();
    $inquiry = Inquiry::factory()->create(['vanyard_status' => $status]);
    $staff = User::factory()->staff()->create();

    expect($staff->can('resend', $inquiry))->toBeFalse()->and(InquiryResource::getNavigationBadge())->toBeNull();

    // Vanyard może poprosić o dobę przerwy, więc po niej zadanie jeszcze czeka w kolejce.
    $this->travel(25)->hours();
    expect($staff->can('resend', $inquiry))->toBeFalse()->and(InquiryResource::getNavigationBadge())->toBeNull();

    $this->travel(24)->hours();

    expect($staff->can('resend', $inquiry))->toBe($stuck)->and(InquiryResource::getNavigationBadge())->toBe($stuck ? '1' : null)
        ->and(app(ResendInquiry::class)->handle($inquiry))->toBe($stuck)
        ->and($staff->can('resend', $inquiry->refresh()))->toBeFalse();
})->with([[InquiryStatus::Pending, true], [InquiryStatus::Retrying, true], [InquiryStatus::Sent, false], [InquiryStatus::Duplicate, false]]);

it('filtr „Do wysłania ponownie” pokazuje to samo, co liczy menu', function () {
    actingAs(User::factory()->staff()->create());
    $stuck = Inquiry::factory()->create(['updated_at' => now()->subDays(3)]);
    $failed = Inquiry::factory()->create(['vanyard_status' => InquiryStatus::Failed]);
    $waiting = Inquiry::factory()->create();

    livewire(ListInquiries::class)->filterTable('undelivered')
        ->assertCanSeeTableRecords([$stuck, $failed])->assertCanNotSeeTableRecords([$waiting]);
    expect(InquiryResource::getNavigationBadge())->toBe('2');
});

it('zapytanie zapisane bez dodania do kolejki czeka na obsługę', function () {
    DB::table('inquiries')->insert(collect(Inquiry::factory()->raw())->except(['vanyard_status', 'utm'])->all());

    expect(Inquiry::query()->sole()->needsResend())->toBeTrue();
});

it('„Wyślij ponownie” nie obiecuje wysyłki, gdy zapytanie doszło w międzyczasie', function () {
    Queue::fake();
    actingAs(User::factory()->staff()->create());
    $inquiry = Inquiry::factory()->create(['vanyard_status' => InquiryStatus::Failed]);
    $this->mock(ResendInquiry::class)->shouldReceive('handle')->once()->andReturnFalse();

    livewire(ViewInquiry::class, ['record' => $inquiry->id])->callAction('resend')->assertNotified('Stan zapytania właśnie się zmienił. Nie trzeba go wysyłać.');
});

it('srv-10: po usunięciu danych obsługa widzi, kiedy zniknęły, a reszta zapytania zostaje', function () {
    actingAs(User::factory()->staff()->create());
    $inquiry = Inquiry::factory()->anonymized()->create(['camper_name' => 'Elnagh Baron 573', 'anonymized_at' => '2027-05-04 23:00:00']);

    livewire(ListInquiries::class)->assertSee('Dane usunięte')->assertSee('Elnagh Baron 573');
    $this->get("/admin/inquiries/{$inquiry->id}")->assertOk()->assertSee('Usunięte 05.05.2027, 90 dni po przyjęciu zapytania.');
    $this->get('/admin/inquiries/'.Inquiry::factory()->create()->id)->assertOk()->assertDontSee('Dane osobowe');
});
