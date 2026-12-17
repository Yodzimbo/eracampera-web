<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Models\CompanySettings;
use App\Models\RentalTerms;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Trzy kroki po wysłaniu zapytania: te same obok formularza, na potwierdzeniu i w mailu.
 */
class NextSteps extends Component
{
    public function render(): View
    {
        return view('components.next-steps', ['nextSteps' => self::steps()]);
    }

    /** @return list<array{title: string, text: string}> */
    public static function steps(): array
    {
        return [
            ['title' => self::title('response', ['time' => CompanySettings::current()->response_time]), 'text' => (string) __('inquiry.steps.response.text')],
            ['title' => self::advanceTitle(), 'text' => (string) __('inquiry.steps.advance.text')],
            ['title' => (string) __('inquiry.steps.pickup.title'), 'text' => (string) __('inquiry.steps.pickup.text')],
        ];
    }

    private static function advanceTitle(): string
    {
        $terms = RentalTerms::current();

        return self::title('advance', [
            'percent' => $terms->advance_percent,
            'days' => $terms->advance_due_days === null ? null : trans_choice('units.within_days', $terms->advance_due_days),
        ]);
    }

    /**
     * Bez kompletu liczb z panelu zostaje krótki tytuł.
     *
     * @param  array<string, int|string|null>  $values
     */
    private static function title(string $step, array $values): string
    {
        return (string) (in_array(null, $values, true)
            ? __("inquiry.steps.{$step}.short_title")
            : __("inquiry.steps.{$step}.title", $values));
    }
}
