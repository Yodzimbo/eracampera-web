<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\LegalDocumentKey;
use App\View\LegalLinks;
use App\View\RentalRulesPage;
use Illuminate\Contracts\View\View;

class RentalRulesController extends Controller
{
    public function __invoke(): View
    {
        $page = RentalRulesPage::current();
        $documents = LegalLinks::current();

        return view('pages.rental-rules', [
            'pricing' => $page->pricing,
            'sections' => $page->sections(),
            'documents' => array_filter([
                (string) __('pricing.rules.terms_link') => $documents->url(LegalDocumentKey::RentalTerms),
                (string) __('pricing.rules.agreement_link') => $documents->url(LegalDocumentKey::RentalAgreement),
            ]),
        ]);
    }
}
