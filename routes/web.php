<?php

declare(strict_types=1);

use App\Http\Controllers\CamperController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HandbookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PricingController;
use App\Http\Middleware\RememberCampaign;
use Illuminate\Support\Facades\Route;

Route::middleware(RememberCampaign::class)->group(function (): void {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/kampery', [CamperController::class, 'index'])->name('campers.index');
    Route::get('/kampery/{slug}', [CamperController::class, 'show'])->name('campers.show');
    Route::get('/cennik', PricingController::class)->name('pricing');
    Route::get('/jak-to-dziala', [PageController::class, 'howItWorks'])->name('how-it-works');
    Route::get('/faq', FaqController::class)->name('faq');
    Route::get('/ksiega-pokladowa', HandbookController::class)->name('handbook.index');
    Route::get('/o-nas', [PageController::class, 'about'])->name('about');
    Route::get('/kontakt', [PageController::class, 'contact'])->name('contact');
    Route::get('/zapytanie', [InquiryController::class, 'create'])->name('inquiries.create');
    Route::get('/zapytanie/wyslano', [InquiryController::class, 'sent'])->name('inquiries.sent');
});
