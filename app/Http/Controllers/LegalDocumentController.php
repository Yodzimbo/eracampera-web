<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\LegalDocumentKey;
use App\Models\LegalDocument;
use App\View\LegalLinks;
use App\View\LegalText;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Dokumenty prawne (s14). Projekt pod publicznym adresem to strona 404.
 */
class LegalDocumentController extends Controller
{
    public function rentalTerms(): View
    {
        return $this->published(LegalDocumentKey::RentalTerms);
    }

    public function siteTerms(): View
    {
        return $this->published(LegalDocumentKey::SiteTerms);
    }

    public function privacyPolicy(): View
    {
        return $this->published(LegalDocumentKey::PrivacyPolicy);
    }

    public function cookiePolicy(): View
    {
        return $this->published(LegalDocumentKey::CookiePolicy);
    }

    /** Wzór umowy, dopiero gdy zatwierdzone są też warunki najmu (s14-4). */
    public function rentalAgreement(): StreamedResponse
    {
        abort_unless(LegalLinks::current()->has(LegalDocumentKey::RentalAgreement), 404);

        return $this->file(LegalDocument::for(LegalDocumentKey::RentalAgreement), 'attachment');
    }

    /** Podgląd w panelu, także projektu. Trasa jest w AdminPanelProvider. */
    public function preview(LegalDocument $document): View|StreamedResponse
    {
        Gate::authorize('view', $document);

        return $document->key->isFile() ? $this->file($document, 'inline') : $this->page($document, isPreview: true);
    }

    private function published(LegalDocumentKey $key): View
    {
        $document = LegalDocument::for($key);

        abort_unless($document->isApproved(), 404);

        return $this->page($document);
    }

    private function page(LegalDocument $document, bool $isPreview = false): View
    {
        return view('pages.legal-document', [
            'document' => $document,
            'text' => LegalText::fromMarkdown($document->content),
            'isPreview' => $isPreview,
            'hasAgreement' => $document->key === LegalDocumentKey::RentalTerms && LegalLinks::current()->has(LegalDocumentKey::RentalAgreement),
        ]);
    }

    private function file(LegalDocument $document, string $disposition): StreamedResponse
    {
        abort_if($document->file_path === null, 404);

        $disk = Storage::disk(LegalDocument::FILE_DISK);

        if (! $disk->exists($document->file_path)) {
            Log::error('Brakuje pliku dokumentu prawnego.', ['document' => $document->key->value]);
            abort(404);
        }

        return $disk->response($document->file_path, 'wzor-umowy-najmu.pdf', disposition: $disposition);
    }
}
