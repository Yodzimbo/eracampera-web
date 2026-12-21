<?php

declare(strict_types=1);

use App\Enums\InquiryStatus;
use App\Enums\LegalDocumentKey;
use App\Filament\Resources\Inquiries\Pages\ListInquiries;
use App\Filament\Resources\Inquiries\Pages\ViewInquiry;
use App\Jobs\SendInquiryToVanyard;
use App\Models\Inquiry;
use App\Models\LegalDocument;
use App\Models\User;
use Filament\Auth\Pages\EditProfile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Testing\TestResponse;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

/*
 * Granica pionowa (faza 16, Z1): konto bez `is_staff` nie czyta zapytań i nie uruchamia akcji panelu, nawet z kodem
 * z aplikacji. Każdy test sprawdza najpierw to samo żądanie jako obsługa, żeby odmowa nie wynikała ze złego adresu.
 */

beforeEach(function () {
    Queue::fake();
    $this->inquiry = Inquiry::factory()->create([
        'name' => 'Klient Pierwszy', 'email' => 'klient-a@example.com', 'phone' => '600 111 222', 'vanyard_status' => InquiryStatus::Failed,
    ]);
    $this->staff = User::factory()->staff()->create();
    // Ten sam kod z aplikacji co obsługa: odmowa ma wynikać z roli, a nie z przekierowania do dodania aplikacji.
    $this->outsider = User::factory()->create(['app_authentication_secret' => 'JBSWY3DPEHPK3PXP']);
});

/**
 * Migawka komponentu Livewire z odpowiedzi, tak jak wysłałaby ją przeglądarka.
 *
 * @param  class-string  $component
 */
function snapshotOf(TestResponse $response, string $component): string
{
    preg_match_all('/wire:snapshot="([^"]+)"/', (string) $response->getContent(), $matches);

    foreach ($matches[1] as $encoded) {
        $snapshot = html_entity_decode($encoded, ENT_QUOTES | ENT_HTML5);

        if (json_decode($snapshot, true)['memo']['name'] === $component) {
            return $snapshot;
        }
    }

    throw new RuntimeException("Brak komponentu {$component} na stronie.");
}

/** Wywołanie metody komponentu przez trasę Livewire, z pełnym łańcuchem middleware panelu. */
function replay(string $snapshot, string $method, string ...$params): TestResponse
{
    return test()->withHeaders(['X-Livewire' => 'true'])->postJson(Livewire::getUpdateUri(), [
        'components' => [['snapshot' => $snapshot, 'updates' => [], 'calls' => [['path' => '', 'method' => $method, 'params' => $params]]]],
    ]);
}

it('Z1: konto bez obsługi z kodem z aplikacji nie czyta zapytań ani projektu dokumentu, obsługa tak', function () {
    $draft = LegalDocument::for(LegalDocumentKey::PrivacyPolicy);
    $pages = ['/admin/inquiries', "/admin/inquiries/{$this->inquiry->id}"];

    actingAs($this->staff);
    foreach ($pages as $url) {
        $this->get($url)->assertOk()->assertSee('Klient Pierwszy');
    }
    $this->get("/admin/inquiries/{$this->inquiry->id}")->assertSee(['klient-a@example.com', '600 111 222']);
    $this->get(route('filament.admin.legal-documents.preview', $draft))->assertOk()->assertSeeText('PROJEKT – nie publikować');
    livewire(ListInquiries::class)->assertCanSeeTableRecords([$this->inquiry]);

    actingAs($this->outsider);
    foreach ([...$pages, route('filament.admin.legal-documents.preview', $draft)] as $url) {
        $this->get($url)->assertForbidden()->assertDontSee(['Klient Pierwszy', 'klient-a@example.com', 'PROJEKT']);
    }
    livewire(ListInquiries::class)->assertForbidden();
    livewire(ViewInquiry::class, ['record' => $this->inquiry->id])->assertForbidden();
});

it('Z1: „Wyślij ponownie” z migawki strony obsługi nie działa na koncie bez obsługi, a na koncie obsługi tak', function () {
    $before = $this->inquiry->refresh()->getAttributes();
    $snapshot = snapshotOf(actingAs($this->staff)->get("/admin/inquiries/{$this->inquiry->id}")->assertOk(), ViewInquiry::class);

    actingAs($this->outsider);
    replay($snapshot, 'mountAction', 'resend')->assertForbidden();
    livewire(ListInquiries::class)->assertForbidden();

    expect($this->inquiry->refresh()->getAttributes())->toBe($before)
        ->and($this->outsider->can('resend', $this->inquiry))->toBeFalse();
    Queue::assertNothingPushed();

    // To samo żądanie jako obsługa dodaje wysyłkę: odmowa wyżej dotyczy konta, a nie migawki.
    actingAs($this->staff);
    replay($snapshot, 'mountAction', 'resend')->assertOk();

    expect($this->inquiry->refresh()->vanyard_status)->toBe(InquiryStatus::Pending);
    Queue::assertPushed(SendInquiryToVanyard::class, 1);
});

it('Z1: konto bez obsługi nie nadaje sobie dostępu przez profil, a obsługa zapisuje swój profil', function () {
    $snapshot = snapshotOf(actingAs($this->staff)->get('/admin/profile')->assertOk(), EditProfile::class);
    $outsiderBefore = $this->outsider->refresh()->getAttributes();
    $staffBefore = $this->staff->refresh()->getAttributes();

    actingAs($this->outsider);
    $this->get('/admin/profile')->assertForbidden();
    $this->withHeaders(['X-Livewire' => 'true'])->postJson(Livewire::getUpdateUri(), [
        'components' => [['snapshot' => $snapshot, 'updates' => ['data.name' => 'Przejęte', 'data.is_staff' => true], 'calls' => [['path' => '', 'method' => 'save', 'params' => []]]]],
    ])->assertForbidden();

    // Stan obu kont zaraz po odrzuconym żądaniu: nic się nie zmieniło.
    expect($this->outsider->refresh()->getAttributes())->toBe($outsiderBefore)
        ->and($this->staff->refresh()->getAttributes())->toBe($staffBefore);

    // Nawet gdyby formularz profilu był dostępny, pole `is_staff` nie trafia do zapisu.
    livewire(EditProfile::class)->set('data.is_staff', true)->set('data.name', 'Nowa Nazwa')->call('save');

    expect($this->outsider->refresh())->name->toBe('Nowa Nazwa')->is_staff->toBeFalse()
        ->and($this->staff->refresh()->name)->not->toBe('Przejęte');

    actingAs($this->staff);
    livewire(EditProfile::class)->set('data.name', 'Obsługa Główna')->call('save')->assertHasNoFormErrors();

    expect($this->staff->refresh())->name->toBe('Obsługa Główna')->is_staff->toBeTrue();
});
