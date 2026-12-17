<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Models\CompanySettings;
use App\Models\RentalTerms;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Trzy kroki po wysłaniu zapytania: obok formularza i na potwierdzeniu te same.
 */
class NextSteps extends Component
{
    public function render(): View
    {
        return view('components.next-steps', ['steps' => [
            $this->title('response', ['time' => CompanySettings::current()->response_time]) => __('inquiry.steps.response.text'),
            $this->advanceTitle() => __('inquiry.steps.advance.text'),
            (string) __('inquiry.steps.pickup.title') => __('inquiry.steps.pickup.text'),
        ]]);
    }

    private function advanceTitle(): string
    {
        $terms = RentalTerms::current();

        return $this->title('advance', [
            'percent' => $terms->advance_percent,
            'days' => $terms->advance_due_days === null ? null : trans_choice('units.within_days', $terms->advance_due_days),
        ]);
    }

    /**
     * Bez kompletu liczb z panelu zostaje krótki tytuł.
     *
     * @param  array<string, int|string|null>  $values
     */
    private function title(string $step, array $values): string
    {
        return (string) (in_array(null, $values, true)
            ? __("inquiry.steps.{$step}.short_title")
            : __("inquiry.steps.{$step}.title", $values));
    }
}
