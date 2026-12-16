<?php

declare(strict_types=1);

use App\Http\Controllers\CamperController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PricingController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/kampery', [CamperController::class, 'index'])->name('campers.index');
Route::get('/kampery/{slug}', [CamperController::class, 'show'])->name('campers.show');
Route::get('/cennik', PricingController::class)->name('pricing');
