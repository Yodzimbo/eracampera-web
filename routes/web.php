<?php

declare(strict_types=1);

use App\Http\Controllers\PricingController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/cennik', PricingController::class)->name('pricing');
