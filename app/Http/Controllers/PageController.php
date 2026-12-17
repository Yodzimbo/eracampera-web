<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\PageKey;
use App\Models\Addon;
use App\Models\CompanySettings;
use App\Models\IncludedItem;
use App\Models\Page;
use App\Models\RentalTerms;
use App\View\ContentVariables;
use Illuminate\Contracts\View\View;

/**
 * Strony o stałym układzie, z treścią z panelu.
 */
class PageController extends Controller
{
    public function howItWorks(): View
    {
        $addons = Addon::query()->published()->ordered()->pluck('name');

        return $this->page(PageKey::HowItWorks, [
            'included' => IncludedItem::query()->ordered()->pluck('name')
                ->when($addons->isNotEmpty(), fn ($items) => $items->push(__('pages.how_it_works.on_request', ['addons' => $addons->join(', ')])))
                ->all(),
            'company' => CompanySettings::current(),
            'terms' => RentalTerms::current(),
        ]);
    }

    public function about(): View
    {
        return $this->page(PageKey::About);
    }

    public function contact(): View
    {
        return $this->page(PageKey::Contact, ['company' => CompanySettings::current()]);
    }

    /** @param  array<string, mixed>  $data */
    private function page(PageKey $key, array $data = []): View
    {
        return view("pages.{$key->routeName()}", [...$data, 'page' => Page::for($key), 'variables' => ContentVariables::current()]);
    }
}
