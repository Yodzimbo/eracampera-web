<?php

declare(strict_types=1);

use App\Models\CompanySettings;
use App\Models\RentalTerms;
use App\View\ContentVariables;

it('zabezpiecza tekst i wartości przed HTML', function () {
    CompanySettings::current()->update(['pickup_hours' => '<b>15</b> & 16', 'emergency_phone' => '600 100 200']);
    $variables = ContentVariables::current();

    expect((string) $variables->text("<i>Od</i> {godziny_wydania}.\nDzwoń: {telefon_awaryjny}."))
        ->toContain('&lt;i&gt;Od&lt;/i&gt; &lt;b&gt;15&lt;/b&gt; &amp; 16.', 'href="tel:+48600100200"', '>600 100 200</a>.')
        ->and($variables->html('<p>Od {godziny_wydania}, {telefon_awaryjny}</p>'))->toBe('<p>Od &lt;b&gt;15&lt;/b&gt; &amp; 16, 600 100 200</p>');
});

it('pomija zdanie albo akapit bez wartości, a resztę zostawia', function () {
    $variables = ContentVariables::current();

    expect((string) $variables->text("Pierwsze.\r\n\r\nKaucja: {kaucja}.\nTrzecie."))->toBe('Pierwsze. Trzecie.')
        ->and((string) $variables->text('{dokumenty}'))->toBe('')->and((string) $variables->text(null))->toBe('')
        ->and($variables->html('<p>Pierwszy.</p><ul><li><p>{kaucja}</p></li><li><p>Drugi</p></li></ul>'))->toBe('<p>Pierwszy.</p><ul><li><p>Drugi</p></li></ul>')
        ->and($variables->html('<p>Pierwszy.</p><ul><li><p>{kaucja}</p></li></ul>'))->toBe('<p>Pierwszy.</p>')
        ->and($variables->html('<h2>Kaucja wynosi {kaucja}.</h2><p>Drugi.</p>'))->toBe('<p>Drugi.</p>')
        ->and($variables->html('<p>{kaucja}</p>'))->toBeNull()->and($variables->html(null))->toBeNull();
});

it('zero i całość płatna z góry nie tworzą zdań bez sensu', function () {
    RentalTerms::current()->update(['advance_percent' => 100, 'balance_due_days' => 0, 'deposit_grosze' => 0, 'min_license_years' => 1, 'pickup_documents' => ['prawo jazdy']]);

    expect(ContentVariables::current()->values)->toMatchArray([
        'zadatek' => '100%', 'doplata' => null, 'termin_doplaty' => null, 'kaucja' => null, 'liczba_aut' => null, 'staz_prawa_jazdy' => '1 rok', 'dokumenty' => 'prawo jazdy',
    ]);
});
