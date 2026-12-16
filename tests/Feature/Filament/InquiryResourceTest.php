<?php

declare(strict_types=1);

use App\Filament\Resources\Inquiries\Pages\ListInquiries;
use App\Models\Inquiry;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

it('nie wpuszcza nikogo spoza obsługi', function () {
    $inquiry = Inquiry::factory()->create();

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
    foreach (['view', 'update', 'delete'] as $ability) {
        expect($user->can($ability, $inquiry))->toBeFalse();
    }
});

it('obsługa tylko czyta zapytania', function () {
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
