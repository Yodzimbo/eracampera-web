<?php

declare(strict_types=1);

use App\Enums\FaqGroup;
use App\Enums\FaqLink;
use App\Enums\PublicationStatus;
use App\Filament\Resources\FaqItems\Pages\ManageFaqItems;
use App\Models\FaqItem;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\Testing\TestAction;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

it('nie wpuszcza nikogo spoza obsługi i nie pozwala mu na żadną operację', function () {
    $this->get('/admin/faq-items')->assertRedirect('/admin/login');
    actingAs($user = User::factory()->create())->get('/admin/faq-items')->assertForbidden();

    $item = FaqItem::factory()->create();
    foreach (['viewAny' => FaqItem::class, 'create' => FaqItem::class, 'deleteAny' => FaqItem::class, 'reorder' => FaqItem::class, 'view' => $item, 'update' => $item, 'delete' => $item] as $ability => $subject) {
        expect($user->can($ability, $subject))->toBeFalse();
    }
});

describe('obsługa', function () {
    beforeEach(fn () => actingAs(User::factory()->staff()->create()));

    it('widzi grupy w zakładkach, zmienia kolejność i usuwa pytania', function () {
        [$first, $second] = FaqItem::factory()->count(2)->create();
        $other = FaqItem::factory()->create(['group' => FaqGroup::Deposit]);

        $this->get('/admin/faq-items')->assertOk()->assertSeeTextInOrder(['Rezerwacja', 'Kierowca', 'Kaucja i ubezpieczenie', 'Wyposażenie', 'W trasie', 'Zwrot']);
        $list = livewire(ManageFaqItems::class)->assertCanSeeTableRecords([$first, $second], inOrder: true)->assertCanNotSeeTableRecords([$other])
            ->call('reorderTable', [$second->id, $first->id]);
        expect(FaqItem::query()->where('group', FaqGroup::Booking)->ordered()->pluck('id')->all())->toBe([$second->id, $first->id]);

        $list->set('activeTab', FaqGroup::Deposit->value)->assertCanSeeTableRecords([$other])->assertCanNotSeeTableRecords([$first, $second])
            ->callAction(TestAction::make(DeleteAction::class)->table($other));
        $this->assertModelMissing($other);
    });

    it('nowe pytanie trafia do otwartej grupy jako szkic, a po publikacji widać je na stronie', function () {
        livewire(ManageFaqItems::class)->set('activeTab', FaqGroup::Returning->value)
            ->callAction(CreateAction::class, ['question' => ' O której oddaję kamper? ', 'answer' => '<p>Rano.</p>', 'link' => FaqLink::Pricing])
            ->assertHasNoFormErrors();

        $item = FaqItem::query()->sole();
        expect($item)->group->toBe(FaqGroup::Returning)->question->toBe('O której oddaję kamper?')->answer->toBe('<p>Rano.</p>')->link->toBe(FaqLink::Pricing)->status->toBe(PublicationStatus::Draft);
        $this->get('/faq')->assertDontSeeText('O której oddaję kamper?');

        livewire(ManageFaqItems::class)->set('activeTab', FaqGroup::Returning->value)
            ->callAction(TestAction::make(EditAction::class)->table($item), ['status' => PublicationStatus::Published, 'link' => null])
            ->assertHasNoFormErrors();
        expect($item->refresh())->link->toBeNull()->answer->toBe('<p>Rano.</p>');
        $this->get('/faq')->assertSeeTextInOrder(['Zwrot kampera', 'O której oddaję kamper?', 'Rano.']);
    });

    it('pytanie przeniesione do innej grupy trafia tam na koniec, a zwykła zmiana nie rusza kolejności', function () {
        $moved = FaqItem::factory()->create();
        $there = FaqItem::factory()->count(2)->create(['group' => FaqGroup::Returning]);

        livewire(ManageFaqItems::class)->callAction(TestAction::make(EditAction::class)->table($moved), ['question' => 'Nowe?'])->assertHasNoFormErrors();
        expect($moved->refresh()->position)->toBe(1);

        livewire(ManageFaqItems::class)->callAction(TestAction::make(EditAction::class)->table($moved), ['group' => FaqGroup::Returning])->assertHasNoFormErrors();
        expect(FaqItem::query()->where('group', FaqGroup::Returning)->ordered()->pluck('id')->all())->toBe([...$there->pluck('id'), $moved->id]);
    });

    it('nie przyjmuje błędnych danych', function (array $data, string $field) {
        livewire(ManageFaqItems::class)
            ->callAction(CreateAction::class, ['question' => 'Pytanie?', 'answer' => '<p>Odpowiedź.</p>', ...$data])
            ->assertHasFormErrors([$field]);

        $this->assertDatabaseCount('faq_items', 0);
    })->with([
        'brak pytania' => [['question' => ' '], 'question'],
        'zmienna w pytaniu' => [['question' => 'Czy {kaucja}?'], 'question'],
        'za długie pytanie' => [['question' => str_repeat('a', 161)], 'question'],
        'brak odpowiedzi' => [['answer' => null], 'answer'],
        'pusty akapit' => [['answer' => '<p></p>'], 'answer'],
        'same spacje' => [['answer' => '<p>   </p>'], 'answer'],
        'literówka w zmiennej' => [['answer' => '<p>{kaucjaa}</p>'], 'answer'],
        'grupa spoza listy' => [['group' => 'inna'], 'group'],
        'link spoza listy' => [['link' => 'https://example.com'], 'link'],
    ]);
});
