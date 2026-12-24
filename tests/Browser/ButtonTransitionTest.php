<?php

declare(strict_types=1);

use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

dataset('form buttons', [
    'szybkie zapytanie na stronie głównej' => ['/', 'form:has(#wstep-od) button[type=submit]'],
    'formularz zapytania' => ['/zapytanie', 'form:has(#pole-email) button[type=submit]'],
]);

// Gdy przeglądarka policzy styl przycisku, zanim dojdzie CSS strony, nadejście CSS jest zmianą stylu
// z szarego tła przeglądarki na kolor przycisku. Test odtwarza to bez zależności od czasu sieci:
// wyłącza arkusz strony, każe policzyć styl przycisków i włącza arkusz z powrotem.
// Scenariusz: .ai/qa/dostepnosc/dostepnosc-003-przycisk-bez-przejscia-przy-wczytaniu.md
it('s00-5: przycisk ma kolor docelowy od pierwszego nałożenia stylu, bez przejścia z szarego (#110)', function (string $path, string $button) {
    $page = visit($path)->resize(390, 900)->assertVisible($button);

    $result = $page->script(strtr(<<<'JS'
        (() => {
            const sheet = [...document.styleSheets].find((s) => s.href && s.href.includes('/build/assets/app-'));
            const buttons = [...document.querySelectorAll('.btn')];
            const form = document.querySelector(%BUTTON%);
            sheet.disabled = true;
            const before = getComputedStyle(form).backgroundColor;
            buttons.forEach((b) => getComputedStyle(b).backgroundColor);
            sheet.disabled = false;
            const probe = document.createElement('div');
            probe.style.cssText = 'transition: none; background-color: var(--color-action)';
            document.body.append(probe);
            const action = getComputedStyle(probe).backgroundColor;
            probe.remove();
            return {
                before,
                after: getComputedStyle(form).backgroundColor,
                action,
                transitions: document.getAnimations()
                    .filter((a) => a instanceof CSSTransition && a.effect.target.matches('.btn'))
                    .map((a) => a.effect.target.tagName + ' ' + a.transitionProperty),
            };
        })()
        JS, ['%BUTTON%' => json_encode($button)]));

    expect($result['before'])->not->toBe($result['action'])
        ->and($result['transitions'])->toBe([])
        ->and($result['after'])->toBe($result['action']);
})->with('form buttons');

it('s00-5: przy najechaniu przycisk formularza płynnie przechodzi w kolor najechania (#110)', function (string $path, string $button) {
    $page = visit($path)->resize(1440, 900)->assertVisible($button)->hover($button);

    $hovered = $page->script(strtr(<<<'JS'
        new Promise((done) => {
            const button = document.querySelector(%BUTTON%);
            const probe = document.createElement('div');
            probe.style.cssText = 'transition: none; background-color: var(--color-action-hover)';
            document.body.append(probe);
            const target = getComputedStyle(probe).backgroundColor;
            probe.remove();
            const style = getComputedStyle(button);
            const check = () => style.backgroundColor === target
                ? done({ hover: button.matches(':hover'), property: style.transitionProperty, duration: style.transitionDuration })
                : requestAnimationFrame(check);
            check();
        })
        JS, ['%BUTTON%' => json_encode($button)]));

    expect($hovered)->toBe(['hover' => true, 'property' => 'background-color', 'duration' => '0.2s']);
})->with('form buttons');
