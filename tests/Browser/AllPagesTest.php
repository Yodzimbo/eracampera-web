<?php

declare(strict_types=1);

/**
 * Elementy, które wychodzą poza szerokość okna i nie leżą w kontenerze z własnym przewijaniem albo przycięciem
 * (np. karuzela zdjęć). Taki element albo rozpycha stronę w bok, albo jest ucięty.
 */
const OUTSIDE_VIEWPORT = <<<'JS'
    (() => {
        const width = document.documentElement.clientWidth;
        const insideClippingBox = (element) => {
            for (let parent = element.parentElement; parent && parent !== document.body; parent = parent.parentElement) {
                if (getComputedStyle(parent).overflowX !== 'visible') {
                    return true;
                }
            }
            return false;
        };

        return [...document.body.querySelectorAll('*')]
            .filter((element) => element.checkVisibility({ visibilityProperty: true }) && ! insideClippingBox(element))
            .filter((element) => {
                const box = element.getBoundingClientRect();
                return box.width > 0 && (box.right > width + 1 || box.left < -1);
            })
            .map((element) => `${element.tagName.toLowerCase()}${element.id ? '#' + element.id : ''}.${[...element.classList].slice(0, 3).join('.')}`)
            .slice(0, 5);
    })()
    JS;

it('s00-1: żadna strona nie przewija się w bok i nie ucina treści', function (int $width) {
    $paths = everyPublicPath();

    $page = visit('/')->resize($width, 900);

    foreach ($paths as $path) {
        $page->navigate($path)->assertNoJavaScriptErrors();

        expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width, "{$path}: przewija się w bok")
            ->and($page->script(OUTSIDE_VIEWPORT))->toBe([], "{$path}: element poza oknem");
    }
})->with([320, 360, 390, 1440]);
