<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Season;
use Illuminate\Contracts\View\View;

class PricingController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.pricing', [
            'seasons' => Season::query()->ordered()->get(),
        ]);
    }
}
