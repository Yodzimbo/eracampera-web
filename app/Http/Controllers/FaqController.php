<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\FaqGroup;
use App\Models\FaqItem;
use App\View\ContentVariables;
use Illuminate\Contracts\View\View;

class FaqController extends Controller
{
    /** Pytanie, w którego odpowiedzi nic nie zostało, i grupa bez pytań się nie pokazują. */
    public function __invoke(): View
    {
        $variables = ContentVariables::current();
        $questions = FaqItem::query()->published()->ordered()->get()
            ->map(fn (FaqItem $item): array => ['item' => $item, 'answer' => $variables->html($item->answer)])
            ->whereNotNull('answer')
            ->groupBy(fn (array $question): string => $question['item']->group->value);

        return view('pages.faq', [
            'questions' => $questions,
            'groups' => array_filter(FaqGroup::cases(), fn (FaqGroup $group): bool => $questions->has($group->value)),
        ]);
    }
}
