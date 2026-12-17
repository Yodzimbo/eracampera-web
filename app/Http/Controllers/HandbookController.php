<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\CompanySettings;
use App\Models\HandbookChapter;
use App\View\ContentVariables;
use Illuminate\Contracts\View\View;

class HandbookController extends Controller
{
    /** Rozdział, w którym nic nie zostało, znika także ze spisu. */
    public function __invoke(): View
    {
        $variables = ContentVariables::current();

        return view('pages.handbook', [
            'chapters' => HandbookChapter::query()->published()->ordered()->get()
                ->map(fn (HandbookChapter $chapter): array => [
                    'anchor' => $chapter->anchor,
                    'title' => $chapter->title,
                    'short_title' => $chapter->short_title,
                    'blocks' => $chapter->filledBlocks($variables),
                    'checklist' => $chapter->filledChecklist($variables),
                ])
                ->filter(fn (array $chapter): bool => $chapter['blocks'] !== [] || $chapter['checklist'] !== [])
                ->values(),
            'company' => CompanySettings::current(),
        ]);
    }
}
