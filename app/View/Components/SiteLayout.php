<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SiteLayout extends Component
{
    public function __construct(
        public string $title = 'SELI – Software House Indonesia',
        public string $description = 'Software house Yogyakarta untuk website profesional, aplikasi custom, dan sistem informasi bisnis.',
        public string $image = '',
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.site-layout');
    }
}
