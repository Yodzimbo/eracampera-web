<?php

declare(strict_types=1);

use App\Enums\HandbookBlockType;
use App\Enums\PublicationStatus;
use App\Filament\Resources\HandbookChapters\Pages\CreateHandbookChapter;
use App\Filament\Resources\HandbookChapters\Pages\EditHandbookChapter;
use App\Filament\Resources\HandbookChapters\Pages\ListHandbookChapters;
use App\Models\HandbookChapter;
use App\Models\User;
use Database\Seeders\HandbookChapterSeeder;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Repeater;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

it('nie wpuszcza nikogo spoza obsługi i nie pozwala mu na żadną operację', function () {
    $chapter = HandbookChapter::factory()->create();
    $urls = ['/admin/handbook-chapters', '/admin/handbook-chapters/create', "/admin/handbook-chapters/{$chapter->id}/edit"];

    foreach ($urls as $url) {
        $this->get($url)->assertRedirect('/admin/login');
    }

    actingAs($user = User::factory()->create());
    foreach ($urls as $url) {
        $this->get($url)->assertForbidden();
    }
    foreach (['viewAny' => HandbookChapter::class, 'create' => HandbookChapter::class, 'deleteAny' => HandbookChapter::class, 'reorder' => HandbookChapter::class, 'view' => $chapter, 'update' => $chapter, 'delete' => $chapter] as $ability => $subject) {
        expect($user->can($ability, $subject))->toBeFalse();
    }
});

describe('obsługa', function () {
    beforeEach(function () {
        Repeater::fake();
        actingAs(User::factory()->staff()->create());
    });

    it('widzi rozdziały z adresami, zmienia kolejność i usuwa', function () {
        [$first, $second] = HandbookChapter::factory()->count(2)->create();

        $this->get('/admin/handbook-chapters')->assertOk()->assertSeeText("#{$first->anchor}");
        livewire(ListHandbookChapters::class)->assertCanSeeTableRecords([$first, $second], inOrder: true)->call('reorderTable', [$second->id, $first->id]);
        expect(HandbookChapter::query()->ordered()->pluck('id')->all())->toBe([$second->id, $first->id]);

        livewire(EditHandbookChapter::class, ['record' => $first->id])->callAction(DeleteAction::class);
        $this->assertModelMissing($first);
    });

    it('nie usunie rozdziału z telefonem awaryjnym, bo prowadzą do niego zapisane linki, ale może go ukryć', function () {
        $chapter = HandbookChapter::factory()->create(['anchor' => HandbookChapter::EMERGENCY_ANCHOR, 'title' => 'Awaria lub wypadek']);

        livewire(EditHandbookChapter::class, ['record' => $chapter->id])->assertActionHidden(DeleteAction::class)
            ->fillForm(['status' => PublicationStatus::Draft])->call('save')->assertHasNoFormErrors();
        $this->get('/ksiega-pokladowa')->assertDontSeeText('Awaria lub wypadek');
    });

    it('nowy rozdział jest szkicem, a po publikacji widać go na stronie', function () {
        livewire(CreateHandbookChapter::class)
            ->fillForm([
                'title' => ' Rowery na bagażniku ', 'short_title' => 'Rowery', 'checklist' => ['Pasy zapięte.'],
                'blocks' => [['type' => HandbookBlockType::Text, 'title' => 'Mocowanie', 'text' => 'Zapnij pasy.'], ['type' => HandbookBlockType::Warning, 'title' => 'Uwaga', 'text' => 'Sprawdź po 10 km.']],
            ])
            ->call('create')->assertHasNoFormErrors();

        $chapter = HandbookChapter::query()->sole();
        expect($chapter)->title->toBe('Rowery na bagażniku')->anchor->toBe('rowery')->status->toBe(PublicationStatus::Draft)->checklist->toBe(['Pasy zapięte.'])
            ->and($chapter->blocks)->toEqual([
                ['type' => 'text', 'title' => 'Mocowanie', 'text' => 'Zapnij pasy.'],
                ['type' => 'warning', 'title' => 'Uwaga', 'text' => 'Sprawdź po 10 km.'],
            ]);
        $this->get('/ksiega-pokladowa')->assertDontSeeText('Rowery na bagażniku');

        livewire(EditHandbookChapter::class, ['record' => $chapter->id])->fillForm(['status' => PublicationStatus::Published, 'short_title' => 'Bagażnik'])->call('save')->assertHasNoFormErrors();
        expect($chapter->refresh()->anchor)->toBe('rowery');
        $this->get('/ksiega-pokladowa')->assertSeeTextInOrder(['Bagażnik', 'Rowery na bagażniku', 'Mocowanie:', 'Ostrzeżenie.', 'Uwaga:', 'Pasy zapięte.']);
    });

    it('zapis tekstów początkowych bez zmian niczego nie gubi', function () {
        $this->seed(HandbookChapterSeeder::class);

        foreach (HandbookChapter::all() as $chapter) {
            $before = $chapter->only(['anchor', 'title', 'short_title', 'blocks', 'checklist', 'status', 'position']);
            livewire(EditHandbookChapter::class, ['record' => $chapter->id])->call('save')->assertHasNoFormErrors();
            expect($chapter->refresh()->only(array_keys($before)))->toEqual($before);
        }
    });

    it('nie przyjmuje błędnych danych', function (array $data, string $field) {
        livewire(CreateHandbookChapter::class)
            ->fillForm(['title' => 'Markiza', 'short_title' => 'Markiza', 'blocks' => [['type' => HandbookBlockType::Text, 'title' => 'Zwijanie', 'text' => 'Na noc.']], ...$data])
            ->call('create')->assertHasFormErrors([$field]);

        $this->assertDatabaseCount('handbook_chapters', 0);
    })->with([
        'brak tytułu' => [['title' => ' '], 'title'],
        'zmienna w tytule' => [['title' => '{kaucja}'], 'title'],
        'za długa nazwa w spisie' => [['short_title' => str_repeat('a', 41)], 'short_title'],
        'fragment bez tekstu' => [['blocks' => [['title' => 'Zwijanie', 'text' => ' ']]], 'blocks.0.text'],
        'rodzaj spoza listy' => [['blocks' => [['type' => 'inny', 'title' => 'Zwijanie', 'text' => 'Na noc.']]], 'blocks.0.type'],
        'literówka w zmiennej' => [['blocks' => [['title' => 'Zwijanie', 'text' => '{kaucjaa}']]], 'blocks.0.text'],
        'literówka w zmiennej na liście' => [['checklist' => ['{kaucjaa}']], 'checklist.0'],
    ]);
});
