<?php

declare(strict_types=1);

namespace App\View\Components;

use App\View\Navigation;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SiteFooter extends Component
{
    public function __construct(private readonly Navigation $navigation) {}

    public function render(): View
    {
        return view('components.site-footer', [
            'columns' => $this->navigation->footer(),
        ]);
    }
}
