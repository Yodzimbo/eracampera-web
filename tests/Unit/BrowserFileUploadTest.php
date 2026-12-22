<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;

// #75: plik wysłany do pierwotnego pola przed startem FilePond czasem ginie, a test czeka do limitu.
it('testy przeglądarki wysyłają plik w panelu tylko przez panelFileInput()', function () {
    $files = Finder::create()->files()->in(dirname(__DIR__).'/Browser')->name('*.php');
    $attachCalls = 0;

    foreach ($files as $file) {
        preg_match_all('/->attach\(\s*([^,]+),/', $file->getContents(), $matches);

        foreach ($matches[1] as $selector) {
            $attachCalls++;
            expect(trim($selector))->toStartWith('panelFileInput(', "{$file->getFilename()}: {$selector}");
        }
    }

    expect($attachCalls)->toBeGreaterThan(0);
});
