<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CardGrid extends Component
{
    /**
     * Create a new component instance.
     */
    public $title;
    public $subtitle;
    public $toolbar;
    public $cardContent;
    public function __construct(
        $title = '',
        $subtitle = '',
        $toolbar = '',
        $cardContent = ''
    )
    {
        $this->title = $title;
        $this->subtitle = $subtitle;
        $this->toolbar = $toolbar;
        $this->cardContent = $cardContent;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.card-grid');
    }
}
