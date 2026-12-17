<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Addon;
use App\Models\Camper;
use App\Models\CompanySettings;
use App\Models\RentalTerms;
use App\Models\Season;
use App\View\CamperPage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Relations\Relation;

class CamperController extends Controller
{
    public function index(): View
    {
        $campers = Camper::query()->published()->ordered()->get();

        return view('pages.campers', [
            'campers' => $campers,
            'campersByType' => $campers->groupBy('body_type'),
            'priceFrom' => Season::lowestPrice(),
        ]);
    }

    public function show(string $slug): View
    {
        $camper = Camper::query()
            ->published()
            ->with(['alternative' => fn (Relation $query) => $query->published()])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('pages.camper', [
            'camper' => $camper,
            'phone' => CompanySettings::current()->phone,
            'page' => new CamperPage(
                $camper,
                Season::query()->ordered()->get(),
                RentalTerms::current(),
                Addon::query()->published()->ordered()->get(),
            ),
        ]);
    }
}
