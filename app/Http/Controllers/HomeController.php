<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\PageKey;
use App\Models\Camper;
use App\Models\CompanySettings;
use App\Models\Page;
use App\Models\Season;
use App\View\ContentVariables;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $seasons = Season::query()->ordered()->get();
        $company = CompanySettings::current();

        return view('pages.home', [
            'page' => Page::for(PageKey::Home),
            'variables' => ContentVariables::current(),
            'campers' => Camper::query()->published()->ordered()->get(),
            'seasons' => $seasons,
            'priceFrom' => $seasons->min('price_per_day_grosze'),
            'responseTime' => $company->response_time,
            'instagramUrl' => $company->instagram_url,
            'instagramProfile' => $company->instagramProfile(),
        ]);
    }
}
