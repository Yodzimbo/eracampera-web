<?php

declare(strict_types=1);

use App\Http\Controllers\CamperController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HandbookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\LegalDocumentController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\RentalRulesController;
use App\Http\Controllers\SearchEngineController;
use App\Http\Controllers\WebAppController;
use App\Http\Middleware\RememberCampaign;
use Illuminate\Support\Facades\Route;

// Telefon pobiera je w tle, więc nie liczą się jako wejście klienta na stronę.
Route::get('/offline', [WebAppController::class, 'offline'])->name('offline');
Route::get('/sw.js', [WebAppController::class, 'serviceWorker'])->withoutMiddleware('web')->name('service-worker');
Route::get('/sitemap.xml', [SearchEngineController::class, 'sitemap'])->withoutMiddleware('web')->name('sitemap');
Route::get('/robots.txt', [SearchEngineController::class, 'robots'])->withoutMiddleware('web')->name('robots');
Route::get('/manifest.webmanifest', [WebAppController::class, 'manifest'])->withoutMiddleware('web')->name('manifest');

Route::middleware(RememberCampaign::class)->group(function (): void {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/kampery', [CamperController::class, 'index'])->name('campers.index');
    Route::get('/kampery/porownaj', [CamperController::class, 'compare'])->name('campers.compare');
    Route::get('/kampery/{slug}', [CamperController::class, 'show'])->name('campers.show');
    Route::get('/cennik', PricingController::class)->name('pricing');
    Route::get('/jak-to-dziala', [PageController::class, 'howItWorks'])->name('how-it-works');
    Route::get('/zasady-najmu', RentalRulesController::class)->name('rental-rules');
    Route::get('/faq', FaqController::class)->name('faq');
    Route::get('/ksiega-pokladowa', HandbookController::class)->name('handbook.index');
    Route::get('/o-nas', [PageController::class, 'about'])->name('about');
    Route::get('/kontakt', [PageController::class, 'contact'])->name('contact');
    Route::get('/ogolne-warunki-najmu', [LegalDocumentController::class, 'rentalTerms'])->name('legal.rental-terms');
    Route::get('/wzor-umowy-najmu', [LegalDocumentController::class, 'rentalAgreement'])->name('legal.rental-agreement');
    Route::get('/regulamin', [LegalDocumentController::class, 'siteTerms'])->name('legal.site-terms');
    Route::get('/polityka-prywatnosci', [LegalDocumentController::class, 'privacyPolicy'])->name('legal.privacy-policy');
    Route::get('/polityka-cookies', [LegalDocumentController::class, 'cookiePolicy'])->name('legal.cookie-policy');
    Route::get('/zapytanie', [InquiryController::class, 'create'])->name('inquiries.create');
    Route::get('/zapytanie/wyslano', [InquiryController::class, 'sent'])->name('inquiries.sent');
});
