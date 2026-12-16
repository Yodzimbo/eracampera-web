<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Addon;
use App\Models\IncludedItem;
use App\Models\RentalTerms;
use App\Models\Season;
use App\View\PricingPage;
use Illuminate\Contracts\View\View;

class PricingController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.pricing', [
            'page' => new PricingPage(
                Season::query()->ordered()->get(),
                IncludedItem::query()->ordered()->get(),
                Addon::query()->published()->ordered()->get(),
                RentalTerms::current(),
            ),
        ]);
    }
}
