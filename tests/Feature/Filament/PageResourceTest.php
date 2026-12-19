<?php

declare(strict_types=1);

use App\Enums\PageKey;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Filament\Resources\RentalTerms\Pages\EditRentalTerms;
use App\Models\Page;
use App\Models\RentalTerms;
use App\Models\User;
use Filament\Forms\Components\Repeater;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(fn () => Storage::fake('public'));

it('nie wpuszcza nikogo spoza obsługi', function () {
    $page = Page::for(PageKey::About);
    $urls = ['/admin/pages', "/admin/pages/{$page->id}/edit"];

    foreach ($urls as $url) {
        $this->get($url)->assertRedirect('/admin/login');
    }

    actingAs($user = User::factory()->create());
    foreach ($urls as $url) {
        $this->get($url)->assertForbidden();
    }
    foreach (['viewAny' => Page::class, 'view' => $page, 'update' => $page, 'create' => Page::class, 'delete' => $page, 'deleteAny' => Page::class, 'reorder' => Page::class] as $ability => $subject) {
        expect($user->can($ability, $subject))->toBeFalse();
    }
});

it('obsługa zmienia strony, ale ich nie dodaje i nie usuwa', function () {
    $page = Page::for(PageKey::About);
    $staff = User::factory()->staff()->create();

    foreach (['viewAny' => Page::class, 'view' => $page, 'update' => $page] as $ability => $subject) {
        expect($staff->can($ability, $subject))->toBeTrue();
    }
    foreach (['create' => Page::class, 'delete' => $page, 'deleteAny' => Page::class, 'reorder' => Page::class] as $ability => $subject) {
        expect($staff->can($ability, $subject))->toBeFalse();
    }
});

describe('obsługa', function () {
    beforeEach(fn () => actingAs(User::factory()->staff()->create()));

    it('widzi wszystkie strony, a w każdej listę zmiennych z wartościami', function () {
        RentalTerms::current()->update(['deposit_grosze' => 5000_00]);
        livewire(ListPages::class)->assertSeeInOrder(['Jak to działa', 'O nas', 'Kontakt'])->assertSee('tekst początkowy');

        foreach (PageKey::cases() as $key) {
            $this->get('/admin/pages/'.Page::for($key)->id.'/edit')->assertOk()
                ->assertSeeText($key->getLabel())->assertSeeText("{kaucja} – 5000\u{00A0}zł")->assertSeeText('{dokumenty} – brak wartości')
                ->assertSee(route($key->routeName()));
        }
    });

    it('zapis bez zmian niczego nie gubi', function (PageKey $key) {
        $before = Page::for($key)->content;

        livewire(EditPage::class, ['record' => Page::for($key)->id])->call('save')->assertHasNoFormErrors();

        expect(array_filter(Page::for($key)->content))->toEqual($before);
    })->with(PageKey::cases());

    it('zmienia teksty i kroki, a strona pokazuje je od razu', function () {
        $undo = Repeater::fake();

        livewire(EditPage::class, ['record' => Page::for(PageKey::HowItWorks)->id])
            ->fillForm(['content.intro' => 'Nowy wstęp.', 'content.steps' => [['title' => 'Jedyny krok', 'text' => 'Dzwonisz.']], 'content.packing' => ['Latarka']])
            ->call('save')->assertHasNoFormErrors();
        $undo();

        $this->get('/jak-to-dziala')->assertSeeTextInOrder(['Nowy wstęp.', 'Jedyny krok', 'Dzwonisz.', 'Latarka'])->assertDontSeeText('Krok 2');
    });

    it('nie przyjmuje zmiennej z literówką ani tam, gdzie zmienne nie działają', function (PageKey $key, array $data, string $field) {
        $undo = Repeater::fake();

        livewire(EditPage::class, ['record' => Page::for($key)->id])->fillForm($data)->call('save')->assertHasFormErrors([$field]);
        $undo();
    })->with([
        'wstęp' => [PageKey::Contact, ['content.intro' => 'Odpiszemy {czas}.'], 'content.intro'],
        'krok' => [PageKey::HowItWorks, ['content.steps' => [['title' => 'Krok', 'text' => '{kaucjaa}']]], 'content.steps.0.text'],
        'lista' => [PageKey::HowItWorks, ['content.packing' => ['{dokument}']], 'content.packing.0'],
        'niedomknięty nawias' => [PageKey::Contact, ['content.intro' => 'Odpiszemy {czas_odpowiedzi.'], 'content.intro'],
        'zmienna pogrubiona w połowie' => [PageKey::About, ['content.who_text' => '<p>{kau<strong>cja}</strong></p>'], 'content.who_text'],
        'tytuł kroku' => [PageKey::HowItWorks, ['content.steps' => [['title' => 'Kaucja {kaucja}', 'text' => 'Wpłacasz.']]], 'content.steps.0.title'],
        'tytuł w Google' => [PageKey::About, ['seo_title' => 'Kaucja {kaucja}'], 'seo_title'],
        'opis w Google' => [PageKey::About, ['seo_description' => 'Mamy {liczba_aut}'], 'seo_description'],
        'opis zdjęcia' => [PageKey::Contact, ['content.map_photo.path' => UploadedFile::fake()->image('mapa.jpg', 80, 50), 'content.map_photo.alt' => '{liczba_aut}'], 'content.map_photo.alt'],
        'lista na stronie głównej' => [PageKey::Home, ['content.first_items' => ['{kaucja}']], 'content.first_items.0'],
        'hasło na stronie głównej' => [PageKey::Home, ['content.tagline' => '{kaucja}'], 'content.tagline'],
        'edytor' => [PageKey::About, ['content.who_text' => '<p>{Kaucja}</p>'], 'content.who_text'],
    ]);

    it('zapisuje zdjęcie z rozmiarem, a po usunięciu kasuje plik', function () {
        $page = Page::for(PageKey::Contact);

        livewire(EditPage::class, ['record' => $page->id])
            ->fillForm(['content.map_photo.path' => UploadedFile::fake()->image('mapa.jpg', 800, 500), 'content.map_photo.alt' => 'Mapa dojazdu'])
            ->call('save')->assertHasNoFormErrors();

        $photo = $page->refresh()->photo('map_photo');
        expect($photo)->toMatchArray(['alt' => 'Mapa dojazdu', 'width' => 800, 'height' => 500])->and($photo['path'])->toStartWith('pages/');
        Storage::disk('public')->assertExists($photo['path']);

        livewire(EditPage::class, ['record' => $page->id])
            ->fillForm(['content.map_photo.path' => null, 'content.map_photo.alt' => null])
            ->call('save')->assertHasNoFormErrors();

        expect($page->refresh()->photo('map_photo'))->toBeNull();
        Storage::disk('public')->assertMissing($photo['path']);
    });

    it('s11-2, s00-8: „Kto za tym stoi” i pola dla Google z panelu pokazują się na stronie', function () {
        livewire(EditPage::class, ['record' => Page::for(PageKey::About)->id])
            ->fillForm([
                'content.team_text' => '<p>Anna i Jan</p>', 'content.team_photo.path' => UploadedFile::fake()->image('my.jpg', 800, 500), 'content.team_photo.alt' => 'Anna i Jan przy kamperze',
                'seo_title' => ' Własny tytuł ', 'seo_description' => '  ',
            ])
            ->call('save')->assertHasNoFormErrors();

        $this->get('/o-nas')->assertSeeTextInOrder(['Kto za tym stoi', 'Anna i Jan'])->assertSee('alt="Anna i Jan przy kamperze"', escape: false)
            ->assertSee('<title>Własny tytuł – EraCampera</title>', escape: false)->assertSee('content="EraCampera to wypożyczalnia', escape: false);
    });

    it('s00-8: opis dla Google z panelu zapisuje się i pokazuje na stronie', function () {
        livewire(EditPage::class, ['record' => Page::for(PageKey::Contact)->id])->fillForm(['seo_description' => ' Własny opis '])->call('save')->assertHasNoFormErrors();

        expect(Page::for(PageKey::Contact)->seo_description)->toBe('Własny opis');
        $this->get('/kontakt')->assertSee('<meta name="description" content="Własny opis">', escape: false);
    });

    it('strona główna: zmienia teksty i zdjęcie, a tytuły sekcji i opis zdjęcia są wymagane', function () {
        $page = Page::for(PageKey::Home);
        $photo = ['content.hero_photo.path' => UploadedFile::fake()->image('kamper.jpg', 800, 500)];

        livewire(EditPage::class, ['record' => $page->id])
            ->fillForm(['content.tagline' => '', 'content.intro_title' => '', 'content.steps_title' => '', 'content.first_title' => '', 'content.final_title' => '', ...$photo])
            ->call('save')
            ->assertHasFormErrors(['content.tagline', 'content.intro_title', 'content.steps_title', 'content.first_title', 'content.final_title', 'content.hero_photo.alt']);

        livewire(EditPage::class, ['record' => $page->id])
            ->fillForm(['content.tagline' => 'Nowe hasło', 'content.photos_are_illustrative' => false, 'content.hero_photo.alt' => 'Kamper w górach', ...$photo])
            ->call('save')->assertHasNoFormErrors();

        $this->get('/')->assertSeeText('Nowe hasło')->assertSee('alt="Kamper w górach"', escape: false)->assertDontSeeText('zdjęcie poglądowe');
    });

    it('s01-9: strona główna ma niewymagany tytuł i tekst sekcji Instagram', function () {
        $page = Page::for(PageKey::Home);

        livewire(EditPage::class, ['record' => $page->id])
            ->assertSeeText('Sekcja pokaże się, gdy wpiszesz tytuł, a w danych firmy jest adres profilu na Instagramie.')
            ->fillForm(['content.instagram_title' => str_repeat('a', 81), 'content.instagram_text' => 'Odpiszemy {czas}.'])
            ->call('save')->assertHasFormErrors(['content.instagram_title' => 'max', 'content.instagram_text']);

        livewire(EditPage::class, ['record' => $page->id])
            ->fillForm(['content.instagram_title' => 'Kaucja {kaucja}'])
            ->call('save')->assertHasFormErrors(['content.instagram_title' => 'not_regex']);

        livewire(EditPage::class, ['record' => $page->id])
            ->fillForm(['content.instagram_title' => ' Zajrzyj na nasz profil ', 'content.instagram_text' => "Pokazujemy trasy.\nOdpowiadamy {czas_odpowiedzi}."])
            ->call('save')->assertHasNoFormErrors();

        expect($page->refresh()->content)->toMatchArray(['instagram_title' => 'Zajrzyj na nasz profil', 'instagram_text' => "Pokazujemy trasy.\nOdpowiadamy {czas_odpowiedzi}."]);

        livewire(EditPage::class, ['record' => $page->id])
            ->fillForm(['content.instagram_title' => '', 'content.instagram_text' => ''])
            ->call('save')->assertHasNoFormErrors();

        expect($page->refresh()->text('instagram_title'))->toBeNull();
    });

    it('pusty edytor zapisuje brak tekstu', function () {
        livewire(EditPage::class, ['record' => Page::for(PageKey::About)->id])->fillForm(['content.who_text' => '<p></p>'])->call('save')->assertHasNoFormErrors();

        expect(Page::for(PageKey::About)->text('who_text'))->toBeNull();
    });

    it('s08-2: dokumenty na odbiór zmienia się w jednym miejscu', function () {
        livewire(EditRentalTerms::class)->fillForm(['pickup_documents' => ['prawo jazdy', 'paszport']])->call('save')->assertHasNoFormErrors();

        $this->get('/jak-to-dziala')->assertSeeTextInOrder(['Zabierz prawo jazdy i paszport.', 'Spakuj ze sobą', 'Prawo jazdy i paszport']);
    });
});

it('migracje stron da się cofnąć i uruchomić ponownie', function () {
    $migration = require database_path('migrations/2026_12_17_160000_create_pages_table.php');
    $home = require database_path('migrations/2026_12_17_220000_add_home_to_pages_table.php');

    $home->down();
    expect(Page::query()->where('key', PageKey::Home)->exists())->toBeFalse();
    $migration->down();
    expect(Schema::hasTable('pages'))->toBeFalse()->and(Schema::hasColumn('rental_terms', 'pickup_documents'))->toBeFalse();

    $migration->up();
    $home->up();
    expect(Page::query()->count())->toBe(count(PageKey::cases()));
});
