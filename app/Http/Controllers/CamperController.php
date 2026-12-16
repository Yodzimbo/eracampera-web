<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Camper;
use App\Models\Season;
use Illuminate\Contracts\View\View;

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
}
