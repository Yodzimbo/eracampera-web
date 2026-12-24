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
            const formButton = document.querySelector(%BUTTON%);
            sheet.disabled = true;
            const before = getComputedStyle(formButton).backgroundColor;
            buttons.forEach((b) => getComputedStyle(b).backgroundColor);
            sheet.disabled = false;
            const probe = document.createElement('div');
            probe.style.cssText = 'transition: none; background-color: var(--color-action)';
            document.body.append(probe);
            const action = getComputedStyle(probe).backgroundColor;
            probe.remove();
            return {
                before,
                after: getComputedStyle(formButton).backgroundColor,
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

it('s00-5: przy najechaniu przycisk formularza płynnie przechodzi w kolor najechania, a po zjechaniu wraca od razu (#110)', function (string $path, string $button) {
    $page = visit($path)->resize(1440, 900)->assertVisible($button);

    $colors = <<<'JS'
        const color = (token) => {
            const probe = document.createElement('div');
            probe.style.cssText = `transition: none; background-color: var(${token})`;
            document.body.append(probe);
            const value = getComputedStyle(probe).backgroundColor;
            probe.remove();
            return value;
        };
        JS;

    // Nasłuch przed najechaniem: zdarzenie transitionrun dowodzi, że kolor zmienia się przejściem, a nie od razu.
    $page->script(strtr(<<<'JS'
        (() => {
            window.buttonTransitions = [];
            document.querySelector(%BUTTON%).addEventListener('transitionrun', (event) => window.buttonTransitions.push(event.propertyName));
        })()
        JS, ['%BUTTON%' => json_encode($button)]));

    $hovered = $page->hover($button)->script(strtr(<<<'JS'
        new Promise((done) => {
            %COLORS%
            const button = document.querySelector(%BUTTON%);
            const target = color('--color-action-hover');
            const check = () => getComputedStyle(button).backgroundColor === target
                ? done({ hover: button.matches(':hover'), runs: window.buttonTransitions, duration: getComputedStyle(button).transitionDuration })
                : requestAnimationFrame(check);
            check();
        })
        JS, ['%BUTTON%' => json_encode($button), '%COLORS%' => $colors]));

    expect($hovered)->toBe(['hover' => true, 'runs' => ['background-color'], 'duration' => '0.2s']);

    $left = $page->hover('body > footer')->script(strtr(<<<'JS'
        (() => {
            %COLORS%
            const button = document.querySelector(%BUTTON%);
            return {
                hover: button.matches(':hover'),
                color: getComputedStyle(button).backgroundColor === color('--color-action'),
                transitions: button.getAnimations().filter((a) => a instanceof CSSTransition).length,
            };
        })()
        JS, ['%BUTTON%' => json_encode($button), '%COLORS%' => $colors]));

    expect($left)->toBe(['hover' => false, 'color' => true, 'transitions' => 0]);
})->with('form buttons');
