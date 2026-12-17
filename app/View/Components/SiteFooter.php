<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Enums\LegalDocumentKey;
use App\Models\CompanySettings;
use App\View\LegalLinks;
use App\View\Navigation;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SiteFooter extends Component
{
    public function __construct(private readonly Navigation $navigation) {}

    public function render(): View
    {
        $company = CompanySettings::current();
        $documents = LegalLinks::current();

        return view('components.site-footer', [
            'columns' => $this->navigation->footer(),
            'documents' => $documents->all(),
            'privacyUrl' => $documents->url(LegalDocumentKey::PrivacyPolicy),
            'company' => $company,
            'hasContact' => $company->hasContact(),
            'registration' => $this->registration($company),
        ]);
    }

    /** @return list<string> nazwa, NIP i REGON, tylko wypełnione */
    private function registration(CompanySettings $company): array
    {
        return array_values(array_filter([
            $company->legal_name,
            $company->nip === null ? null : "NIP\u{00A0}{$company->nip}",
            $company->regon === null ? null : "REGON\u{00A0}{$company->regon}",
        ]));
    }
}
