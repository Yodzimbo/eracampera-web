<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Models\CompanySettings;
use App\View\Navigation;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SiteHeader extends Component
{
    public function __construct(private readonly Navigation $navigation) {}

    public function render(): View
    {
        return view('components.site-header', [
            'links' => $this->navigation->header(),
            'menuLinks' => $this->navigation->mobileMenu(),
            'phone' => CompanySettings::current()->phone,
        ]);
    }
}
