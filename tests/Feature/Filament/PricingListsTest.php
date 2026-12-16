<?php

declare(strict_types=1);

use App\Enums\PublicationStatus;
use App\Filament\Resources\Addons\Pages\ManageAddons;
use App\Filament\Resources\IncludedItems\Pages\ManageIncludedItems;
use App\Models\Addon;
use App\Models\IncludedItem;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\Testing\TestAction;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

dataset('listy', [
    'w cenie najmu' => [IncludedItem::class, ManageIncludedItems::class, '/admin/included-items'],
    'dodatki' => [Addon::class, ManageAddons::class, '/admin/addons'],
]);

describe('dostęp', function () {
    it('wysyła niezalogowanych do logowania, a konta spoza obsługi nie wpuszcza', function (string $model, string $page, string $url) {
        $this->get($url)->assertRedirect('/admin/login');
        actingAs(User::factory()->create())->get($url)->assertForbidden();
    })->with('listy');

    it('nie pozwala kontu spoza obsługi na żadną operację', function (string $model) {
        $user = User::factory()->create();
        $record = $model::factory()->create();

        foreach (['viewAny', 'create', 'deleteAny', 'reorder'] as $ability) {
            expect($user->can($ability, $model))->toBeFalse();
        }
        foreach (['view', 'update', 'delete'] as $ability) {
            expect($user->can($ability, $record))->toBeFalse();
        }
    })->with('listy');
});

describe('obsługa', function () {
    beforeEach(function () {
        actingAs(User::factory()->staff()->create());
    });

    it('zmienia kolejność i usuwa pozycje', function (string $model, string $page, string $url) {
        [$first, $second] = $model::factory()->count(2)->create();

        $this->get($url)->assertOk();
        $list = livewire($page)->assertCanSeeTableRecords([$first, $second], inOrder: true)
            ->call('reorderTable', [$second->id, $first->id]);
        expect($model::query()->ordered()->pluck('id')->all())->toBe([$second->id, $first->id]);

        $list->callAction(TestAction::make(DeleteAction::class)->table($first));
        $this->assertModelMissing($first);
    })->with('listy');

    it('nie przyjmuje pustej ani powtórzonej nazwy', function (string $model, string $page) {
        $model::factory()->create(['name' => 'Rowery']);

        foreach (['' => 'Uzupełnij pole', 'Rowery' => 'już istnieje'] as $name => $message) {
            $list = livewire($page)->callAction(CreateAction::class, ['name' => $name])->assertHasFormErrors(['name']);

            expect($list->errors()->first())->toContain($message);
        }
        $this->assertDatabaseCount((new $model)->getTable(), 1);
    })->with('listy');

    it('dodaje pozycję „w cenie”, a klient od razu widzi ją w cenniku', function () {
        livewire(ManageIncludedItems::class)->callAction(CreateAction::class, ['name' => ' Bagażnik rowerowy '])->assertHasNoFormErrors();

        expect(IncludedItem::query()->sole()->name)->toBe('Bagażnik rowerowy');
        $this->get('/cennik')->assertSeeTextInOrder(['W cenie najmu', 'Bagażnik rowerowy']);
    });

    it('dodatek wymaga opisu, a cena, jeśli jest, musi być większa od zera', function () {
        livewire(ManageAddons::class)
            ->callAction(CreateAction::class, ['name' => 'Rowery', 'description' => '', 'price_grosze' => '0'])
            ->assertHasFormErrors(['description', 'price_grosze']);
    });

    it('dodatek jest najpierw szkicem, a po publikacji widać go z ceną', function () {
        livewire(ManageAddons::class)
            ->callAction(CreateAction::class, ['name' => 'Rowery', 'description' => 'Dwa rowery.', 'price_grosze' => '49.50', 'unit' => 'za dobę'])
            ->assertHasNoFormErrors();

        $addon = Addon::query()->sole();
        expect($addon->price_grosze)->toBe(49_50)->and($addon->status)->toBe(PublicationStatus::Draft);
        $this->get('/cennik')->assertDontSeeText('Rowery');

        livewire(ManageAddons::class)
            ->assertTableColumnFormattedStateSet('price_grosze', "49,50\u{00A0}zł", $addon)
            ->callAction(TestAction::make(EditAction::class)->table($addon), ['status' => PublicationStatus::Published])
            ->assertHasNoFormErrors();

        $this->get('/cennik')->assertSeeTextInOrder(['Dodatki', 'Rowery', 'Dwa rowery.', "Cena: 49,50\u{00A0}zł za dobę"]);
    });
});
