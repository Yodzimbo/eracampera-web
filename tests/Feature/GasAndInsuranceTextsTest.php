<?php

declare(strict_types=1);

use App\Enums\PageKey;
use App\Models\CompanySettings;
use App\Models\FaqItem;
use App\Models\HandbookChapter;
use App\Models\IncludedItem;
use App\Models\Page;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Storage;

function correctGasAndInsuranceTexts(): void
{
    (require database_path('migrations/2026_12_25_120000_correct_gas_and_insurance_texts.php'))->up();
}

it('żadna strona z tekstami startowymi nie obiecuje OC, AC ani assistance', function (string $path) {
    Storage::fake('public');
    $this->seed(DatabaseSeeder::class);

    $this->get($path)->assertOk()->assertSeeText('bezpieczenie')
        ->assertDontSeeText('assistance')->assertDontSeeText('OC, AC')->assertDontSeeText('OC + AC')->assertDontSeeText('z AC');
})->with(['/', '/cennik', '/faq', '/jak-to-dziala']);

it('Księga każe zakręcić gaz przed jazdą i mówi, co robić, gdy go czuć', function () {
    Storage::fake('public');
    $this->seed(DatabaseSeeder::class);
    CompanySettings::current()->update(['emergency_phone' => null]);

    $this->get('/ksiega-pokladowa')->assertSeeTextInOrder(['Czujesz gaz? Zrób to od razu', 'Zakręć zawór gazu', 'dzwoń na 112'])->assertDontSeeText('Zadzwoń do nas:');

    CompanySettings::current()->update(['emergency_phone' => '600 300 400']);

    $this->get('/ksiega-pokladowa')->assertOk()
        ->assertSeeText('Zakręć gaz przed jazdą')
        ->assertSeeTextInOrder(['Czujesz gaz? Zrób to od razu', 'Zakręć zawór gazu', '600 300 400', 'dzwoń na 112'])
        ->assertSeeText('Gaz zakręcony, chyba że przy wydaniu ustaliliśmy inaczej.')
        ->assertDontSeeText('Crash Sensor')->assertDontSeeText('assistance');
});

it('migracja poprawia stare teksty zapisane w bazie i można ją uruchomić ponownie', function () {
    IncludedItem::factory()->create(['name' => 'Ubezpieczenie OC, AC i assistance']);
    $faq = FaqItem::factory()->create(['question' => 'Co obejmuje ubezpieczenie?', 'answer' => '<p>Ubezpieczenie OC, AC i assistance jest w cenie najmu.</p>']);
    $gas = HandbookChapter::factory()->create(['anchor' => 'gaz', 'blocks' => [
        ['type' => 'text', 'title' => 'Butla', 'text' => 'Jest w szafce.'],
        ['type' => 'text', 'title' => 'Crash Sensor', 'text' => 'Reduktor typu Truma MonoControl CS pozwala jechać z otwartym gazem. Jeśli po wjechaniu w dziurę instalacja odetnie gaz, wciśnij zielony przycisk resetu na reduktorze przy butli.'],
    ]]);
    $checklist = HandbookChapter::factory()->create(['anchor' => 'checklista', 'blocks' => [], 'checklist' => ['Stopień wejściowy schowany.']]);
    $page = Page::for(PageKey::HowItWorks);
    $page->update(['content' => [...$page->content, 'intro' => 'OC, AC i assistance są w cenie.']]);

    correctGasAndInsuranceTexts();
    correctGasAndInsuranceTexts();

    expect(IncludedItem::query()->pluck('name')->all())->toBe(['Ubezpieczenie'])
        ->and($faq->refresh()->question)->toBe('Czy kamper jest ubezpieczony?')
        ->and($faq->answer)->toBe('<p>Tak, ubezpieczenie jest w cenie najmu.</p>')
        ->and(array_column($gas->refresh()->blocks, 'title'))->toBe(['Butla', 'Kiedy zakręcić gaz', 'Czujesz gaz? Zrób to od razu'])
        ->and($checklist->refresh()->checklist)->toBe(['Stopień wejściowy schowany.', 'Gaz zakręcony, chyba że przy wydaniu ustaliliśmy inaczej.'])
        ->and(Page::for(PageKey::HowItWorks)->content['intro'])->toBe('Ubezpieczenie jest w cenie.');
});

it('migracja nie rusza tekstów zmienionych w panelu', function () {
    $faq = FaqItem::factory()->create(['question' => 'Co obejmuje ubezpieczenie?', 'answer' => '<p>Własna odpowiedź obsługi.</p>']);
    $chapter = HandbookChapter::factory()->create(['anchor' => 'gaz', 'blocks' => [['type' => 'text', 'title' => 'Crash Sensor', 'text' => 'Własny tekst obsługi.']]]);
    $checklist = HandbookChapter::factory()->create(['anchor' => 'checklista', 'blocks' => [], 'checklist' => ['Zawór gazu zakręcony.']]);

    correctGasAndInsuranceTexts();

    expect($faq->refresh()->question)->toBe('Co obejmuje ubezpieczenie?')
        ->and($faq->answer)->toBe('<p>Własna odpowiedź obsługi.</p>')
        ->and($chapter->refresh()->blocks)->toEqual([['type' => 'text', 'title' => 'Crash Sensor', 'text' => 'Własny tekst obsługi.']])
        ->and($checklist->refresh()->checklist)->toBe(['Zawór gazu zakręcony.']);
});
