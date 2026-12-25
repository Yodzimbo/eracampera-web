<?php

declare(strict_types=1);

use App\Enums\PetPolicy;
use App\Models\Addon;
use App\Models\CompanySettings;
use App\Models\RentalTerms;
use App\Models\Season;
use App\View\ContentVariables;

it('zabezpiecza tekst i wartości przed HTML', function () {
    CompanySettings::current()->update(['pickup_hours' => '<b>15</b> & 16', 'emergency_phone' => '600 100 200']);
    $variables = ContentVariables::current();

    expect((string) $variables->text("<i>Od</i> {godziny_wydania}.\nDzwoń: {telefon_awaryjny}."))
        ->toContain('&lt;i&gt;Od&lt;/i&gt; &lt;b&gt;15&lt;/b&gt; &amp; 16.', 'href="tel:+48600100200"', '>600 100 200</a>.')
        ->and((string) $variables->html('<p>Od {godziny_wydania}, {telefon_awaryjny}<script>alert(1)</script> <a href="https://example.com">tu</a></p>'))
        ->toStartWith('<p>Od &lt;b&gt;15&lt;/b&gt; &amp; 16, <a href="tel:+48600100200"')->toEndWith('>600 100 200</a> tu</p>');
});

it('pomija zdanie albo akapit bez wartości, a resztę zostawia', function () {
    $variables = ContentVariables::current();

    expect((string) $variables->text("Pierwsze.\r\n\r\nKaucja: {kaucja}.\nTrzecie."))->toBe('Pierwsze. Trzecie.')
        ->and((string) $variables->text('{dokumenty}'))->toBe('')->and((string) $variables->text(null))->toBe('')
        ->and((string) $variables->html('<p>Pierwszy.</p><ul><li><p>{kaucja}</p></li><li><p>Drugi</p></li></ul>'))->toBe('<p>Pierwszy.</p><ul><li><p>Drugi</p></li></ul>')
        ->and((string) $variables->html('<p>Pierwszy.</p><ul><li><p>{kaucja}</p></li></ul>'))->toBe('<p>Pierwszy.</p>')
        ->and((string) $variables->html('<h2>Kaucja wynosi {kaucja}.</h2><pre><code>Kaucja: {kaucja}.</code></pre><p>Drugi.</p>'))->toBe('<p>Drugi.</p>')
        ->and((string) $variables->html('<ul><li><p>Pierwszy</p></li><li><ul><li><p>{kaucja}</p></li></ul></li></ul>'))->toBe('<ul><li><p>Pierwszy</p></li></ul>')
        ->and($variables->html('<p>{kaucja}</p>'))->toBeNull()->and($variables->html(null))->toBeNull();
});

it('zero i całość płatna z góry nie tworzą zdań bez sensu', function () {
    RentalTerms::current()->update(['advance_percent' => 100, 'balance_due_days' => 0, 'deposit_grosze' => 0, 'min_license_years' => 1, 'pickup_documents' => ['prawo jazdy']]);

    expect(ContentVariables::current()->values)->toMatchArray([
        'zadatek' => '100%', 'doplata' => null, 'termin_doplaty' => null, 'kaucja' => null, 'liczba_aut' => null, 'staz_prawa_jazdy' => '1 rok', 'dokumenty' => 'prawo jazdy',
    ]);
});

it('s00-6, s10-3: zmienne cennika mówią to samo co cennik', function () {
    Season::factory()->create(['name' => 'Sezon niski', 'price_per_day_grosze' => 410_00, 'min_days' => 3]);
    Season::factory()->create(['name' => 'Sezon wysoki', 'price_per_day_grosze' => 705_00, 'min_days' => 7]);
    Addon::factory()->create(['name' => 'Rowery', 'price_grosze' => 50_00, 'unit' => 'za dobę']);
    Addon::factory()->create(['name' => 'Pościel']);
    RentalTerms::current()->update([
        'damage_excess_grosze' => 4500_00, 'service_fee_grosze' => 0, 'deposit_method' => 'przelew', 'mileage_limit' => '300 km na dobę', 'excluded_countries' => ['Ukraina', 'Rosja'],
        'pet_policy' => PetPolicy::WithConsent, 'pet_fee_grosze' => 200_00, 'cancellation_tiers' => [['days_before' => 30, 'retained_percent' => 0], ['days_before' => 0, 'retained_percent' => 100]],
        'extra_charges' => [['name' => 'Spóźnienie', 'amount_grosze' => 150_00, 'unit' => 'za godzinę'], ['name' => 'Spóźnienie', 'amount_grosze' => 1000_00, 'unit' => 'powyżej 5 godzin'], ['name' => 'Palenie', 'amount_grosze' => 1500_00, 'unit' => null]],
    ]);

    $values = array_map(fn (?string $value): ?string => $value === null ? null : str_replace("\u{00A0}", ' ', $value), ContentVariables::current()->values);

    expect($values)->toMatchArray([
        'ceny_sezonow' => 'sezon niski – 410 zł, sezon wysoki – 705 zł',
        'minimalny_najem' => 'sezon niski – 3 doby, sezon wysoki – 7 dób',
        'ceny_dodatkow' => 'rowery – 50 zł za dobę',
        'udzial_wlasny' => '4500 zł',
        'oplata_serwisowa' => 'nie doliczamy jej',
        'forma_kaucji' => 'przelew',
        'limit_km' => '300 km na dobę',
        'kraje_wylaczone' => 'Ukraina, Rosja',
        'zwierzeta' => 'po zgłoszeniu w zapytaniu, opłata 200 zł za cały najem',
        'progi_rezygnacji' => '30 dni lub więcej przed wyjazdem – oddajemy wszystko; 29 dni lub mniej przed wyjazdem – nie oddajemy ceny najmu',
        'oplaty_dodatkowe' => 'spóźnienie – 150 zł za godzinę / 1000 zł powyżej 5 godzin, palenie – 1500 zł',
    ]);

    RentalTerms::current()->update(['service_fee_grosze' => 99_00]);
    expect(ContentVariables::current()->values['oplata_serwisowa'])->toBe("99\u{00A0}zł");
});
