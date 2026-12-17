<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\LegalDocumentKey;
use App\View\LegalLinks;
use App\View\PricingPage;
use Illuminate\Contracts\View\View;

class PricingController extends Controller
{
    public function __invoke(): View
    {
        $documents = LegalLinks::current();

        return view('pages.pricing', [
            'page' => PricingPage::current(),
            'documents' => array_filter([
                (string) __('pricing.rules.terms_link') => $documents->url(LegalDocumentKey::RentalTerms),
                (string) __('pricing.rules.agreement_link') => $documents->url(LegalDocumentKey::RentalAgreement),
            ]),
        ]);
    }
}
